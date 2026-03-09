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
        foreach ($this->expressions as $expr) {
            $data = $expr->interpret($environment);
            $val = $data['value'];

            // --- INTERCEPCIÓN DE TIPOS NATIVOS ---
            if (is_bool($val)) {
                echo $val ? "true" : "false";
            } elseif (is_array($val)) {
                // Manejo de arreglos si permites imprimirlos directamente
                echo json_encode($val);
            } elseif ($val === null || $data['type'] === 'nil') {
                echo "<nil>";
            } else {
                echo $val;
            }
            
            echo " "; // Espacio entre variables si aplica
        }
        // Si es Println, agregas el salto de línea al final
        echo "\n"; 
    }
}
