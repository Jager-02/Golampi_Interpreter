<?php

namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class Assignment extends Instruction
{
    private string $id;
    private Expression $expression;

    public function __construct(string $id, Expression $expression, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->expression = $expression;
    }

    public function execute(Environment $environment)
    {
        // 1. Validar Inmutabilidad antes de mutar
        $existingVar = $environment->getVariable($this->id);

        // CORRECCIÓN: Validar directamente el flag 'is_const' en el registro de la variable
        if ($existingVar !== null && isset($existingVar['is_const']) && $existingVar['is_const'] === true) {
            echo "Error Semántico: Intento de reasignación a la constante '{$this->id}' en la línea {$this->line}.\n";
            return;
        }

        // 2. Resolver el valor nuevo y actualizar
        $result = $this->expression->interpret($environment);
        $environment->assignVariable($this->id, $result['value']);
    }
}
