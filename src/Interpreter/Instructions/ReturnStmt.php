<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Exceptions\ReturnException;

class ReturnStmt extends Instruction
{
    private array $expressions; // Array de objetos Expression

    public function __construct(array $expressions, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->expressions = $expressions;
    }

    public function execute(Environment $environment)
    {
        $values = [];
        $types = [];

        foreach ($this->expressions as $expr) {
            $result = $expr->interpret($environment);
            $values[] = $result['value'];
            $types[] = $result['type'];
        }

        // Si es un return vacío (ej: return;), los arrays irán vacíos, lo cual es válido.
        throw new ReturnException($values, $types);
    }
}