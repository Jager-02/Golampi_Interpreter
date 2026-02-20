<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class AssignPointer extends Instruction
{
    private Expression $ptrExpr;
    private Expression $valueExpr;

    public function __construct(Expression $ptrExpr, Expression $valueExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->ptrExpr = $ptrExpr;
        $this->valueExpr = $valueExpr;
    }

    public function execute(Environment $environment)
    {
        // 1. Resolver a dónde apunta
        $ptrData = $this->ptrExpr->interpret($environment);
        if ($ptrData['type'] !== 'POINTER') {
            echo "Error Semántico: No se puede asignar a un valor que no es un puntero en línea {$this->line}.\n";
            return;
        }

        // 2. Resolver el nuevo valor
        $newValue = $this->valueExpr->interpret($environment);

        // 3. Mutar la memoria apuntada
        $targetEnv = $ptrData['value']['env'];
        $targetId = $ptrData['value']['id'];

        $targetEnv->assignVariable($targetId, $newValue['value']);
    }
}