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
        // 1. Resolver el valor nuevo (lado derecho)
        $result = $this->expression->interpret($environment);

        // 2. Actualizar en la tabla de símbolos
        // Nota: Pasamos solo el valor ('value'), el tipo ya lo tiene la tabla.
        $environment->assignVariable($this->id, $result['value']);
    }
}
