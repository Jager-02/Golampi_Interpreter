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
        $dt = new \DateTime("now", new \DateTimeZone('America/Guatemala'));
        $fecha = $dt->format('Y-m-d H:i:s');
        return ['value' => $fecha, 'type' => 'string'];
    }
}