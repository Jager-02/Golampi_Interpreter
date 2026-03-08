<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class AddressOf extends Expression
{
    private string $targetId;

    public function __construct(string $targetId, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->targetId = $targetId;
    }

    public function interpret(Environment $environment)
    {
        // Empaquetamos el ID y el Entorno DENTRO del 'value' para evadir la miopía de parámetros
        return [
            'value' => [
                'id' => $this->targetId,
                'env' => $environment
            ],
            'type' => 'pointer'
        ];
    }
}