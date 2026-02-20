<?php

// Ocultar advertencias de versión de ANTLR
error_reporting(E_ALL ^ E_DEPRECATED ^ E_WARNING);

require __DIR__ . '/vendor/autoload.php';

use Antlr\Antlr4\Runtime\InputStream;
use Antlr\Antlr4\Runtime\CommonTokenStream;
use App\Interpreter\CompilerVisitor;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Native\Length;

// Vector de prueba estricta para Hoisting y función main
$input = '
    // Variable Global
    var factor int = 5;

    // Función declarada ANTES de main
    func multiplicar(a int) int {
        return a * factor;
    }

    // Punto de entrada (Debe ejecutarse automáticamente)
    func main() {
        fmt.Println("Iniciando motor Golampi...");
        
        // Llamada a función declarada DESPUÉS de main
        saludar();
        
        var resultado int = multiplicar(10);
        fmt.Println("Resultado del cálculo:", resultado);
    }

    // Función declarada DESPUÉS de main (Prueba estricta de Hoisting)
    func saludar() {
        fmt.Println("Hoisting operativo.");
    }
';

try {
    // 1. Análisis Léxico y Sintáctico
    $input_stream = InputStream::fromString($input);
    $lexer = new GolampiLexer($input_stream);
    $tokens = new CommonTokenStream($lexer);
    $parser = new GolampiParser($tokens);
    $tree = $parser->start();

    // 2. Recorrido (CST -> AST)
    $visitor = new CompilerVisitor();
    $instructions = $visitor->visit($tree);

    // 3. Preparación del Entorno Global
    $env = new Environment();
    $env->saveVariable('len', new Length(), 'FUNCTION');

    // =========================================================
    // 4. NUEVA ARQUITECTURA DE EJECUCIÓN (Múltiples Pasadas)
    // =========================================================

    // === PASADA 1: HOISTING DE FUNCIONES ===
    // Registramos todas las funciones en memoria primero.
    foreach ($instructions as $inst) {
        if ($inst instanceof \App\Interpreter\Instructions\FunctionStmt) {
            $inst->execute($env);
        }
    }

    // === PASADA 2: VARIABLES GLOBALES ===
    // Ejecutamos declaraciones en el scope global.
    foreach ($instructions as $inst) {
        if (
            $inst instanceof \App\Interpreter\Instructions\VarDeclaration ||
            $inst instanceof \App\Interpreter\Instructions\ConstDecl ||
            $inst instanceof \App\Interpreter\Instructions\ShortDecl
        ) {
            $inst->execute($env);
        }
    }

    // === PASADA 3: PUNTO DE ENTRADA MAIN() ===
    // Buscamos la función main y la invocamos.
    $mainFunc = $env->getVariable('main');

    if ($mainFunc !== null && $mainFunc['type'] === 'FUNCTION') {
        // Simulamos la llamada a main() desde el exterior
        $callMain = new \App\Interpreter\Expressions\Call('main', [], 0, 0);
        $callMain->interpret($env);
    } else {
        echo "Error de Ejecución: No se encontró el punto de entrada 'func main()'.\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}

echo "\n-----------------------------\n";