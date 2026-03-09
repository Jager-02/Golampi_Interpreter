<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class AssignPointer extends Instruction
{
    private Expression $ptrExpr;
    private Expression $valExpr;

    public function __construct(Expression $ptrExpr, Expression $valExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->ptrExpr = $ptrExpr;
        $this->valExpr = $valExpr;
    }

    public function execute(Environment $environment)
    {
        $ptrData = $this->ptrExpr->interpret($environment);
        if ($ptrData['type'] !== 'pointer' || !is_array($ptrData['value'])) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("Asignación a un tipo no puntero", $this->line, $this->column ?? 0);
            return;
        }

        $valData = $this->valExpr->interpret($environment);
        
        $targetId = $ptrData['value']['id'];
        $targetEnv = $ptrData['value']['env'];

        $targetEnv->assignVariable($targetId, $valData['value']);
    }
}