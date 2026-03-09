<?php
// Configuración estricta de CORS para permitir peticiones desde cualquier Frontend
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Suprimir advertencias de ANTLR que corrompen el JSON
error_reporting(E_ALL ^ E_DEPRECATED ^ E_WARNING);

require __DIR__ . '/vendor/autoload.php';

use Antlr\Antlr4\Runtime\InputStream;
use Antlr\Antlr4\Runtime\CommonTokenStream;
use App\Interpreter\CompilerVisitor;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Native\Length;
use App\Interpreter\Error\GolampiErrorListener;
use App\Interpreter\Error\SemanticErrorManager;

// Leer payload JSON entrante
$requestPayload = file_get_contents("php://input");
$data = json_decode($requestPayload, true);

$sourceCode = $data['code'] ?? '';

if (empty(trim($sourceCode))) {
    echo json_encode(["status" => "error", "output" => "No se recibió código fuente."]);
    exit;
}

// ---------------------------------------------------------
// INTERCEPCIÓN DE SALIDA (Output Buffering)
// Captura cualquier 'echo' generado por el AST o errores.
// ---------------------------------------------------------
ob_start();

// Clase utilitaria para transformar el CST de ANTLR a formato Graphviz DOT
class ASTGenerator
{
    private int $counter = 0;
    private string $dot = "digraph AST {\n  node [shape=box, style=filled, color=\"#252526\", fontcolor=\"#d4d4d4\", border=\"#333\", fontname=\"monospace\"];\n  edge [color=\"#569cd6\"];\n  bgcolor=\"transparent\";\n";
    private array $ruleNames;

    public function __construct(array $ruleNames)
    {
        $this->ruleNames = $ruleNames;
    }

    public function generate($tree): string
    {
        $this->traverse($tree);
        $this->dot .= "}\n";
        return $this->dot;
    }

    private function traverse($node): string
    {
        $id = "n" . $this->counter++;

        // Es un nodo terminal (Hoja: ID, Números, Signos)
        if ($node instanceof \Antlr\Antlr4\Runtime\Tree\TerminalNode) {
            $rawText = $node->getText();
            if ($rawText === '<EOF>')
                return $id;

            // Sanitización estricta para prevenir corrupción del formato DOT
            $cleanText = str_replace('"', "'", $rawText);
            $cleanText = str_replace(["\n", "\r", "\\"], ['\n', '', '\\\\'], $cleanText);

            $this->dot .= "  $id [label=\"$cleanText\", fontcolor=\"#b5cea8\", color=\"#333\"];\n";
            return $id;
        }

        // Es una regla gramatical (Rama)
        $ruleName = $this->ruleNames[$node->getRuleIndex()];
        $this->dot .= "  $id [label=\"$ruleName\"];\n";

        // Iterar hijos
        for ($i = 0; $i < $node->getChildCount(); $i++) {
            $childNode = $node->getChild($i);
            // Evitamos renderizar EOF para no ensuciar el grafo
            if ($childNode instanceof \Antlr\Antlr4\Runtime\Tree\TerminalNode && $childNode->getText() === '<EOF>') {
                continue;
            }
            $childId = $this->traverse($childNode);
            $this->dot .= "  $id -> $childId;\n";
        }
        return $id;
    }
}

try {
    SemanticErrorManager::getInstance()->clear();
    $input_stream = InputStream::fromString($sourceCode);
    $lexer = new GolampiLexer($input_stream);

    // --- 1. INSTANCIACIÓN DEL GESTOR DE ERRORES ---
    $errorListener = new GolampiErrorListener();

    // Desacoplar salida estándar nativa del Lexer y acoplar el nuestro
    $lexer->removeErrorListeners();
    $lexer->addErrorListener($errorListener);

    $tokens = new CommonTokenStream($lexer);
    $parser = new GolampiParser($tokens);

    // Desacoplar salida estándar nativa del Parser y acoplar el nuestro
    $parser->removeErrorListeners();
    $parser->addErrorListener($errorListener);

    $tree = $parser->start();

    // --- 2. BARRERA DE EJECUCIÓN LÉXICA Y SINTÁCTICA ---
    if ($errorListener->hasErrors()) {
        $consoleOutput = ob_get_clean();
        echo json_encode([
            "status" => "error",
            "output" => $consoleOutput . "\n>_ Compilación abortada debido a errores léxicos o sintácticos.",
            "symbols" => [],
            "ast" => "",
            "errores" => $errorListener->errors
        ]);
        exit;
    }

    // Generación del Graphviz DOT
    $astGen = new ASTGenerator($parser->getRuleNames());
    $dotString = $astGen->generate($tree);

    $visitor = new CompilerVisitor();
    $instructions = $visitor->visit($tree);

    $env = new Environment(null);
    $env->saveVariable('len', new Length(), 'FUNCTION');

    // === PASADA 1: HOISTING ===
    foreach ($instructions as $inst) {
        if ($inst instanceof \App\Interpreter\Instructions\FunctionStmt) {
            $inst->execute($env);
        }
    }

    // === PASADA 2: VARIABLES GLOBALES ===
    foreach ($instructions as $inst) {
        if (!$inst instanceof \App\Interpreter\Instructions\FunctionStmt) {
            $inst->execute($env);
        }
    }

    // === PASADA 3: PUNTO DE ENTRADA MAIN ===
    $mainFunc = $env->getVariable('main');
    $mainEnv = null; 

    if ($mainFunc !== null && $mainFunc['type'] === 'FUNCTION') {
        $callMain = new \App\Interpreter\Expressions\Call('main', [], 0, 0);
        $callMain->interpret($env);
        
        // Extraemos el marco de pila atrapado en la expresión Call
        $mainEnv = $callMain->lastFrame; 
    }

    $consoleOutput = ob_get_clean();

    // --- RECOLECCIÓN MULTI-ENTORNO (Global + Local de Main) ---
    $safeSymbols = [];

    // Lógica DTO unificada para sanitizar símbolos
    $collectSymbols = function($targetEnv, $scopeName) use (&$safeSymbols) {
        if (!$targetEnv) return;
        $symbols = $targetEnv->getSymbolTable();
        
        foreach ($symbols as $id => $data) {
            // Filtrar ruido: No mostrar funciones ni la función len nativa
            //if (isset($data['type']) && ($data['type'] === 'FUNCTION' || $id === 'main' || $id === 'len')) continue;

            $displayValue = $data['value'] ?? 'nil';
            $type = $data['type'] ?? 'unknown';

            if (is_array($displayValue)) {
                if ($type === 'pointer' && isset($displayValue['id'])) {
                    $displayValue = "&" . $displayValue['id'];
                } else {
                    $displayValue = json_encode($displayValue);
                }
            } elseif (is_bool($displayValue)) {
                $displayValue = $displayValue ? 'true' : 'false';
            }

            $safeSymbols[] = [
                'id' => (string)$id,
                'type' => (string)$type,
                'value' => (string)$displayValue,
                'mutability' => (isset($data['is_const']) && $data['is_const']) ? 'Constante' : 'Variable',
                'scope' => $scopeName
            ];
        }
    };

    // Procesar ambos niveles de memoria
    $collectSymbols($env, 'Global');
    if ($mainEnv) {
        $collectSymbols($mainEnv, 'Local (main)');
    }

    // 9. Respuesta Final Única
    echo json_encode([
        "status" => "success",
        "output" => $consoleOutput,
        "symbols" => $safeSymbols,
        "ast" => $dotString ?? "",
        "errores" => SemanticErrorManager::getInstance()->getErrors()
    ]);
} catch (\Throwable $e) {
    // Captura de pánicos del motor y limpieza del buffer
    $consoleOutput = ob_get_clean();
    echo json_encode([
        "status" => "error", 
        "output" => $consoleOutput . "\n[Pánico del Motor]: " . $e->getMessage() . " en la línea " . $e->getLine(),
        "symbols" => [],
        "ast" => "",
        "errores" => [] // Retorno seguro para evitar que el front truene
    ]);
}