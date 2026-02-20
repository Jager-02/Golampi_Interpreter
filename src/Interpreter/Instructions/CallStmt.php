<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Expressions\Call;

class CallStmt extends Instruction
{
    private Call $callExpression;

    public function __construct(Call $callExpression, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->callExpression = $callExpression;
    }

    public function execute(Environment $environment)
    {
        // Ejecutamos la expresión (interpret) y descartamos el resultado.
        // Solo nos interesa el efecto secundario (prints, cambios de variables, etc.)
        $this->callExpression->interpret($environment);
    }
}