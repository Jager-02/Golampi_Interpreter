<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class Logical extends Expression
{
    private Expression $leftExpr;
    private string $operator;
    private Expression $rightExpr;

    public function __construct(Expression $leftExpr, string $operator, Expression $rightExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->leftExpr = $leftExpr;
        $this->operator = $operator;
        $this->rightExpr = $rightExpr;
    }

    public function interpret(Environment $environment)
    {
        // 1. Evaluación ESTRICTA del nodo izquierdo
        $leftData = $this->leftExpr->interpret($environment);

        if ($leftData['type'] !== 'bool') {
            echo "Error Semántico: El operando izquierdo no es booleano en la línea $this->line.\n";
            return ['value' => false, 'type' => 'bool'];
        }

        $leftValue = $leftData['value'];

        // 2. INTERCEPCIÓN DE CORTOCIRCUITO
        // Operador AND (&&): Si el izquierdo es Falso, todo es Falso. No evaluamos el derecho.
        if ($this->operator === '&&' && $leftValue === false) {
            return ['value' => false, 'type' => 'bool'];
        }

        // Operador OR (||): Si el izquierdo es Verdadero, todo es Verdadero. No evaluamos el derecho.
        if ($this->operator === '||' && $leftValue === true) {
            return ['value' => true, 'type' => 'bool'];
        }

        // 3. Evaluación del nodo derecho (Solo ocurre si el cortocircuito no se activó)
        $rightData = $this->rightExpr->interpret($environment);

        if ($rightData['type'] !== 'bool') {
            echo "Error Semántico: El operando derecho no es booleano en la línea $this->line.\n";
            return ['value' => false, 'type' => 'bool'];
        }

        $rightValue = $rightData['value'];

        // 4. Resolución final
        if ($this->operator === '&&') {
            return ['value' => ($leftValue && $rightValue), 'type' => 'bool'];
        } elseif ($this->operator === '||') {
            return ['value' => ($leftValue || $rightValue), 'type' => 'bool'];
        }

        return ['value' => false, 'type' => 'bool'];
    }
}