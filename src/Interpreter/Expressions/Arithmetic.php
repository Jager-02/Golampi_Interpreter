<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class Arithmetic extends Expression
{
    private Expression $leftExpr;
    private string $operator;
    private ?Expression $rightExpr;

    public function __construct(Expression $leftExpr, string $operator, ?Expression $rightExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->leftExpr = $leftExpr;
        $this->operator = $operator;
        $this->rightExpr = $rightExpr;
    }

    public function interpret(Environment $environment)
{
    $leftData = $this->leftExpr->interpret($environment);
    
    // Auto-desreferenciación con el nuevo formato de empaquetado
    if ($leftData['type'] === 'pointer' && is_array($leftData['value'])) {
        $targetId = $leftData['value']['id'];
        $targetEnv = $leftData['value']['env'];
        $realVar = $targetEnv->getVariable($targetId);
        if ($realVar !== null) {
            $leftData = ['value' => $realVar['value'], 'type' => $realVar['type']];
        }
    }

    $leftValue = $leftData['value'];
    if (!is_numeric($leftValue) && !is_bool($leftValue)) {
        return ['value' => 0, 'type' => 'int'];
    }

    if ($this->operator === '-' && $this->rightExpr === null) {
        return ['value' => -$leftValue, 'type' => 'int'];
    }

    $rightData = $this->rightExpr->interpret($environment);

    if ($rightData['type'] === 'pointer' && is_array($rightData['value'])) {
        $targetId = $rightData['value']['id'];
        $targetEnv = $rightData['value']['env'];
        $realVar = $targetEnv->getVariable($targetId);
        if ($realVar !== null) {
            $rightData = ['value' => $realVar['value'], 'type' => $realVar['type']];
        }
    }

    $rightValue = $rightData['value'];
    if (!is_numeric($rightValue) && !is_bool($rightValue)) {
        return ['value' => 0, 'type' => 'int'];
    }

    switch ($this->operator) {
        case '+': return ['value' => $leftValue + $rightValue, 'type' => 'int'];
        case '-': return ['value' => $leftValue - $rightValue, 'type' => 'int'];
        case '*': return ['value' => $leftValue * $rightValue, 'type' => 'int'];
        case '/': 
            if ($rightValue == 0) {
                echo "Error de Ejecución: División por cero en línea {$this->line}.\n";
                return ['value' => 0, 'type' => 'int'];
            }
            // Si ambos operandos son enteros (int32 o rune), forzamos división entera
            if (is_int($leftValue) && is_int($rightValue)) {
                return ['value' => intdiv($leftValue, $rightValue), 'type' => 'int'];
            }
            // De lo contrario, división normal (float)
            return ['value' => $leftValue / $rightValue, 'type' => 'float'];
        case '%': return ['value' => $leftValue % $rightValue, 'type' => 'int'];
    }
    return ['value' => 0, 'type' => 'int'];
}
}