<?php

namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;

class PrintStmt extends Instruction
{
    private array $expressions;
    private bool $isLn; // True si es Println (salto de línea)

    public function __construct(array $expressions, bool $isLn, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->expressions = $expressions;
        $this->isLn = $isLn;
    }

    public function execute(Environment $environment)
    {
        $output = "";

        foreach ($this->expressions as $expr) {
            // 1. Interpretar la expresión (obtener valor)
            $result = $expr->interpret($environment);

            // 2. Concatenar (Golampi separa por espacios si son varios argumentos)
            // Nota: Aquí asumimos que $result devuelve ['value' => ..., 'type' => ...]
            $output .= $result['value'] . " ";
        }

        // 3. Imprimir en la salida estándar (consola de PHP)
        // trim para quitar el último espacio extra
        echo trim($output);

        if ($this->isLn) {
            echo "\n";
        }
    }
}
