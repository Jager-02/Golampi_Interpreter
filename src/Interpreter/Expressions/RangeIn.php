<?php

namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class RangeIn extends Expression
{
    private Expression $value;
    private Expression $lower;
    private Expression $upper;
    private bool $negated;

    public function __construct(Expression $value, Expression $lowe, Expression $upper, bool $negated, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->value = $value;
        $this->lower = $lowe;
        $this->upper = $upper;
        $this->negated = $negated;
    }

    public function interpret(Environment $environment)
    {
        $val = $this->value->interpret($environment);
        $low = $this->lower->interpret($environment);
        $high = $this->upper->interpret($environment);

        $v = $val['value'];
        $l = $low['value'];
        $u = $high['value'];

        $inRange = ($v >= $l && $v <= $u);

        return ['value' => $this->negated ? !$inRange : $inRange, 'type' => 'boolean'];
    }
}