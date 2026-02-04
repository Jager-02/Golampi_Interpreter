<?php
require __DIR__ . '/vendor/autoload.php';

use Antlr\Antlr4\Runtime\InputStream;
use Antlr\Antlr4\Runtime\CommonTokenStream;
use App\Interpreter\CompilerVisitor;
use App\Interpreter\SymbolTable\Environment;

$input = '
    var x int = 10;
    fmt.Println(x); // 10
    
    x = 20;         // Asignación (Actualización)
    fmt.Println(x); // 20
    
    x = x + 5;      // Incremento
    fmt.Println(x); // 25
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

    // 3. Ejecución
    $env = new Environment();

    foreach ($instructions as $inst) {
        if ($inst) {
            $inst->execute($env);
        }
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}

echo "\n-----------------------------\n";
