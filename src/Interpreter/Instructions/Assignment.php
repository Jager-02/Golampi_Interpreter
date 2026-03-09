<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class Assignment extends Instruction
{
    private string $id;
    private Expression $expression;
    private string $operator;

    public function __construct(string $id, Expression $expression, string $operator, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->expression = $expression;
        $this->operator = $operator;
    }

    public function execute(Environment $environment)
    {
        $var = $environment->getVariable($this->id);
        $targetEnv = $environment;
        $targetId = $this->id;

        // Auto-enrutamiento: Si la variable es un puntero, redirigimos al Heap original
        if ($var !== null && $var['type'] === 'pointer' && is_array($var['value'])) {
            $targetEnv = $var['value']['env'];
            $targetId = $var['value']['id'];
            $var = $targetEnv->getVariable($targetId);
        }

        if ($var !== null && isset($var['is_const']) && $var['is_const'] === true) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("Intento de reasignación a la constante", $this->line, $this->column ?? 0);
            return;
        }

        $result = $this->expression->interpret($environment);
        $newVal = $result['value'];
        $currentVal = $var ? $var['value'] : 0;
        $finalVal = null;

        switch ($this->operator) {
            case '=':  $finalVal = $newVal; break;
            case '+=': $finalVal = $currentVal + $newVal; break;
            case '-=': $finalVal = $currentVal - $newVal; break;
            case '*=': $finalVal = $currentVal * $newVal; break;
            case '/=': 
                if ($newVal == 0) {
                    \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("División por cero", $this->line, $this->column ?? 0);
                    return;
                }
                $finalVal = $currentVal / $newVal; break;
        }

        // Ejecución de la mutación en el entorno correcto
        $targetEnv->assignVariable($targetId, $finalVal);
    }
}