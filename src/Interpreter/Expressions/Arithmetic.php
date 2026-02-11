<?php

namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class Arithmetic extends Expression
{
    private Expression $left;
    private Expression $right;
    private string $operator;

    public function __construct(Expression $left, string $operator, Expression $right, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->left = $left;
        $this->right = $right;
        $this->operator = $operator;
    }

    public function interpret(Environment $environment)
    {
        // 1. Interpretar los hijos primero (Recursividad)
        $valLeft = $this->left->interpret($environment);
        $valRight = $this->right->interpret($environment);

        // 2. Obtener valores primitivos y tipos
        // Nota: Asumimos que retornan ['value' => ..., 'type' => ...]
        $izq = $valLeft['value'];
        $der = $valRight['value'];
        $tipoIzq = $valLeft['type'];
        $tipoDer = $valRight['type'];

        // 3. Ejecutar operación según el operador
        switch ($this->operator) {
            case '+':
                // TODO: Aquí luego validaremos la matriz de tipos (Int+Int, String+String)
                return ['value' => $izq + $der, 'type' => $tipoIzq];
            case '-':
                return ['value' => $izq - $der, 'type' => $tipoIzq];
            case '*':
                return ['value' => $izq * $der, 'type' => $tipoIzq];
            case '/':
                if ($der == 0) {
                    echo "Error: División por cero en línea {$this->line}\n";
                    return ['value' => null, 'type' => 'nil'];
                }
                return ['value' => $izq / $der, 'type' => $tipoIzq];
            case '%':
                return ['value' => $izq % $der, 'type' => 'int'];
            default:
                return ['value' => null, 'type' => 'nil'];
        }
    }
}
