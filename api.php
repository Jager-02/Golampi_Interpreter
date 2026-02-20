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
            // 1. Convertimos comillas dobles a simples para no romper el atributo label
            // 2. Escapamos saltos de línea físicos para mantener el string en una sola línea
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
    $input_stream = InputStream::fromString($sourceCode);
    $lexer = new GolampiLexer($input_stream);
    $tokens = new CommonTokenStream($lexer);

    // Inyección de un Error Listener personalizado (Recomendado para producción)
    // $lexer->removeErrorListeners(); ...

    $parser = new GolampiParser($tokens);
    $tree = $parser->start();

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
        if (
            $inst instanceof \App\Interpreter\Instructions\VarDeclaration ||
            $inst instanceof \App\Interpreter\Instructions\ConstDecl ||
            $inst instanceof \App\Interpreter\Instructions\ShortDecl
        ) {
            $inst->execute($env);
        }
    }

    // === PASADA 3: MAIN ===
    $mainFunc = $env->getVariable('main');
    if ($mainFunc !== null && $mainFunc['type'] === 'FUNCTION') {
        $callMain = new \App\Interpreter\Expressions\Call('main', [], 0, 0);
        $callMain->interpret($env);
    } else {
        echo "Error de Ejecución: No se encontró el punto de entrada 'func main()'.\n";
    }

} catch (Exception $e) {
    echo "Fallo de Sistema: " . $e->getMessage();
}

// Capturar el flujo y limpiar el búfer
$consoleOutput = ob_get_clean();

// Extraer el mapa de memoria global
$symbolTable = isset($env) ? $env->getSymbolTable() : [];

// Retornar estructura JSON inmutable con la tabla de símbolos acoplada
echo json_encode([
    "status" => "success",
    "output" => $consoleOutput,
    "symbols" => $symbolTable,
    "ast" => $dotString ?? "" // Enviamos el string DOT
]);