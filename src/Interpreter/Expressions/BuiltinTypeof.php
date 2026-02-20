<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class BuiltinTypeof extends Expression
{
    private Expression $expression;

    public function __construct(Expression $expression, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->expression = $expression;
    }

    public function interpret(Environment $environment)
    {
        $data = $this->expression->interpret($environment);
        return ['value' => $data['type'], 'type' => 'string'];
    }
}