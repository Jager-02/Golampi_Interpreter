<?php
require __DIR__ . '/vendor/autoload.php';

use Antlr\Antlr4\Runtime\InputStream;
use Antlr\Antlr4\Runtime\CommonTokenStream;
use App\Interpreter\CompilerVisitor;
use App\Interpreter\SymbolTable\Environment;

$input = '
    var edad int = 18;
    
    if edad >= 18 {
        fmt.Println("Es mayor de edad");
        edad = 100;
    } else {
        fmt.Println("Es menor de edad");
    }
    
    fmt.Println("Edad final:", edad);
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
