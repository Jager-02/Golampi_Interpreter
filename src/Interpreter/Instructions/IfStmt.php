<?php

namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class IfStmt extends Instruction
{
    private Expression $condition;
    private array $thenInsts; // Array de instrucciones (bloque if)
    private array $elseInsts; // Array de instrucciones (bloque else) - puede estar vacío

    public function __construct(Expression $condition, array $thenInsts, array $elseInsts, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->condition = $condition;
        $this->thenInsts = $thenInsts;
        $this->elseInsts = $elseInsts;
    }

    public function execute(Environment $environment)
    {
        $condResult = $this->condition->interpret($environment);

        // Validación Semántica: La condición DEBE ser booleana
        if ($condResult['type'] !== 'bool') {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("La condición del IF debe ser bool, se encontró '{$condResult['type']}'", $this->line, $this->column ?? 0);
            return;
        }

        if ($condResult['value'] === true) {
            // Ejecutar instrucciones del bloque IF
            // NOTA: Aquí deberíamos crear un NUEVO entorno (Scope) para el bloque,
            // pero por simplicidad en este paso usaremos el mismo entorno.
            // En el siguiente paso implementaremos Scopes anidados.
            foreach ($this->thenInsts as $inst) {
                $inst->execute($environment);
            }
        } else {
            // Ejecutar instrucciones del bloque ELSE (si existen)
            foreach ($this->elseInsts as $inst) {
                $inst->execute($environment);
            }
        }
    }
}
