<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class AccessArray extends Expression
{
    private Expression $arrayExpr;
    private Expression $indexExpr;

    public function __construct(Expression $arrayExpr, Expression $indexExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->arrayExpr = $arrayExpr;
        $this->indexExpr = $indexExpr;
    }

    public function interpret(Environment $environment)
{
    $arrayData = $this->arrayExpr->interpret($environment);
    
    // Si es un puntero a un arreglo (como en sortRef), desempaquetamos el entorno original
    if ($arrayData['type'] === 'pointer' && is_array($arrayData['value'])) {
        $targetId = $arrayData['value']['id'];
        $targetEnv = $arrayData['value']['env'];
        $targetVar = $targetEnv->getVariable($targetId);
        if ($targetVar !== null) {
            $arrayData = ['value' => $targetVar['value'], 'type' => $targetVar['type']];
        }
    }

    $indexData = $this->indexExpr->interpret($environment);
    $arrayVal = $arrayData['value'];
    $indexVal = $indexData['value'];

    if (!is_array($arrayVal)) {
        echo "Error de Ejecución: La variable '{$arrayData['type']}' no es un arreglo en línea {$this->line}.\n";
        return ['value' => null, 'type' => 'nil'];
    }

    if (!isset($arrayVal[$indexVal])) {
        return ['value' => null, 'type' => 'nil'];
    }

    $val = $arrayVal[$indexVal];
    // Inferencia de tipo del elemento
    $type = is_array($val) ? 'array' : 'any'; 

    return ['value' => $val, 'type' => $type];
}
}