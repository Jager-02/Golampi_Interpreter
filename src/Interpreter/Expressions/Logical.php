<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class Logical extends Expression
{
    private Expression $leftExpr;
    private string $operator;
    private ?Expression $rightExpr; // Acepta nulos para el operador unario NOT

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

        // 1. Evaluación Unaria NOT (!)
        if ($this->operator === '!') {
            if ($leftData['type'] !== 'bool') {
                \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("El operador '!' exige un operando booleano", $this->line, $this->column ?? 0);
                return ['value' => false, 'type' => 'bool'];
            }
            return ['value' => !$leftData['value'], 'type' => 'bool'];
        }

        // 2. Validación Binaria
        if ($leftData['type'] !== 'bool') {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("El operando izquierdo no es booleano", $this->line, $this->column ?? 0);
            return ['value' => false, 'type' => 'bool'];
        }

        $leftValue = $leftData['value'];

        // 3. Intercepción de Cortocircuito
        if ($this->operator === '&&' && $leftValue === false) {
            return ['value' => false, 'type' => 'bool'];
        }

        if ($this->operator === '||' && $leftValue === true) {
            return ['value' => true, 'type' => 'bool'];
        }

        // 4. Evaluación del nodo derecho
        $rightData = $this->rightExpr->interpret($environment);

        if ($rightData['type'] !== 'bool') {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("El operando derecho no es booleano", $this->line, $this->column ?? 0);
            return ['value' => false, 'type' => 'bool'];
        }

        $rightValue = $rightData['value'];

        if ($this->operator === '&&') {
            return ['value' => ($leftValue && $rightValue), 'type' => 'bool'];
        } elseif ($this->operator === '||') {
            return ['value' => ($leftValue || $rightValue), 'type' => 'bool'];
        }

        return ['value' => false, 'type' => 'bool'];
    }
}