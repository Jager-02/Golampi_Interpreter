<?php

namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class AccessVar extends Expression
{
    private string $id;

    public function __construct(string $id, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
    }

    public function interpret(Environment $environment)
    {
        $sym = $environment->getVariable($this->id);
        return $sym; // Retorna ['value' => ..., 'type' => ...]
    }
}
