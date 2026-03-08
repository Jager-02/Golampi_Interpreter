<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class Dereference extends Expression
{
    private Expression $ptrExpr;

    public function __construct(Expression $ptrExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->ptrExpr = $ptrExpr;
    }

    public function interpret(Environment $environment)
    {
        $ptrData = $this->ptrExpr->interpret($environment);
        
        if ($ptrData['type'] !== 'pointer' || !is_array($ptrData['value'])) {
             return ['value' => null, 'type' => 'nil'];
        }

        $targetId = $ptrData['value']['id'];
        $targetEnv = $ptrData['value']['env'];
        
        $var = $targetEnv->getVariable($targetId);
        
        if ($var === null) {
            echo "Error de Ejecución: Puntero nulo en línea {$this->line}.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        return ['value' => $var['value'], 'type' => $var['type']];
    }
}