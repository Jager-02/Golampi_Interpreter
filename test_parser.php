<?php
require __DIR__ . '/vendor/autoload.php';

use Antlr\Antlr4\Runtime\InputStream;
use Antlr\Antlr4\Runtime\CommonTokenStream;
use App\Interpreter\CompilerVisitor;
use App\Interpreter\SymbolTable\Environment;

$input = '
    var i int = 0;
    
    // Ciclo del 0 al 10
    for i = 0; i < 10; i = i + 1 {
        
        // Si es 1, saltar iteración (no imprime)
        if i == 1 {
            continue; 
        }

        // Si llega a 3, romper ciclo totalmente
        if i == 3 {
            break;
        }
        
        fmt.Println("Numero:", i);
    }
    
    fmt.Println("Ciclo terminado");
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
