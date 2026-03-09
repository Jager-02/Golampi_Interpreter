<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class AssignArray extends Instruction
{
    private string $id;
    private array $indexExprs;
    private Expression $valExpr;

    public function __construct(string $id, array $indexExprs, Expression $valExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->indexExprs = $indexExprs;
        $this->valExpr = $valExpr;
    }

    public function execute(Environment $environment)
{
    $var = $environment->getVariable($this->id);
    $targetId = $this->id;
    $targetEnv = $environment;

    // Si el ID es un puntero, redirigimos la escritura al entorno empaquetado
    if ($var !== null && $var['type'] === 'pointer' && is_array($var['value'])) {
        $targetId = $var['value']['id'];
        $targetEnv = $var['value']['env'];
        $var = $targetEnv->getVariable($targetId);
    }

    if ($var === null || !is_array($var['value'])) {
        \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("Arreglo no existe", $this->line, $this->column ?? 0);
        return;
    }

    $arr = $var['value'];
    $indices = [];
    foreach ($this->indexExprs as $expr) {
        $idxData = $expr->interpret($environment);
        $indices[] = $idxData['value'];
    }

    $valData = $this->valExpr->interpret($environment);

    // Mutación en la copia local de PHP
    $target = &$arr;
    foreach ($indices as $i) {
        if (!isset($target[$i])) $target[$i] = [];
        $target = &$target[$i];
    }
    $target = $valData['value'];

    // Sincronización con el entorno de origen (Heap simulado)
    $targetEnv->assignVariable($targetId, $arr);
}
}