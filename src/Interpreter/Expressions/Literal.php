<?php

namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class Literal extends Expression
{
    private $value;
    private string $type; // "int", "string", "bool", etc.

    public function __construct($value, string $type, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->value = $value;
        $this->type = $type;
    }

    public function interpret(Environment $environment)
    {
        // Un literal simplemente se devuelve a sí mismo
        // En el futuro, aquí devolveremos un objeto 'Simbolo' con tipo y valor
        return [
            'value' => $this->value,
            'type'  => $this->type
        ];
    }
}
