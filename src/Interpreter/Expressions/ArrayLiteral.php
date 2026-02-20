<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class ArrayLiteral extends Expression
{
    private array $expressions;

    public function __construct(array $expressions, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->expressions = $expressions;
    }

    public function interpret(Environment $environment)
    {
        $elements = [];
        foreach ($this->expressions as $expr) {
            // Evaluamos cada expresión y la guardamos en el arreglo de memoria
            $elements[] = $expr->interpret($environment);
        }

        // Retornamos el bloque de memoria completo con tipo 'array'
        return ['value' => $elements, 'type' => 'array'];
    }
}