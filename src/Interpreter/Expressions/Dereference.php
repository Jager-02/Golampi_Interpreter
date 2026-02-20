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

        if ($ptrData['type'] !== 'POINTER') {
            echo "Error Semántico: Intento de desreferenciar un valor que no es puntero en línea {$this->line}.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        // Desempaquetar puntero lógico
        $targetEnv = $ptrData['value']['env'];
        $targetId = $ptrData['value']['id'];

        return $targetEnv->getVariable($targetId);
    }
}