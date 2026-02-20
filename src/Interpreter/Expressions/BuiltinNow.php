<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class BuiltinNow extends Expression
{
    public function __construct(int $line, int $column)
    {
        parent::__construct($line, $column);
    }

    public function interpret(Environment $environment)
    {
        // Retorna la fecha y hora actual estándar
        return ['value' => date('Y-m-d H:i:s'), 'type' => 'string'];
    }
}