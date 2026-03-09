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
        $evalData = $this->expression->interpret($environment);
        $type = $evalData['type'];

        // Resolución de alias estáticos
        if ($type === 'rune') {
            $type = 'int32';
        }

        return ['value' => $type, 'type' => 'string'];
    }
}