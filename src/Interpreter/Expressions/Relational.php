<?php

namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class Relational extends Expression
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
        $leftResult = $this->left->interpret($environment);
        $rightResult = $this->right->interpret($environment);

        // --- AUTO-DESREFERENCIACIÓN PARA OPERACIONES RELACIONALES ---
        foreach (['leftResult', 'rightResult'] as $target) {
            if ($$target['type'] === 'pointer' && is_array($$target['value'])) {
                $ptr = $$target['value'];
                $realVar = $ptr['env']->getVariable($ptr['id']);
                if ($realVar !== null) {
                    $$target = ['value' => $realVar['value'], 'type' => $realVar['type']];
                }
            }
        }

        // Cortafuegos de Nil
        if ($leftResult['type'] === 'nil' && $rightResult['type'] === 'nil') {
            return ['value' => null, 'type' => 'nil'];
        }

        $izq = $leftResult['value'];
        $der = $rightResult['value'];
        $result = false;

        switch ($this->operator) {
            case '==': $result = $izq == $der; break;
            case '!=': $result = $izq != $der; break;
            case '>':  $result = $izq > $der;  break;
            case '<':  $result = $izq < $der;  break;
            case '>=': $result = $izq >= $der; break;
            case '<=': $result = $izq <= $der; break;
            default:
                echo "Error: Operador relacional desconocido '$this->operator'\n";
        }

        return ['value' => $result, 'type' => 'bool'];
    }
}
