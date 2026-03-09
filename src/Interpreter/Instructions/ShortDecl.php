<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;

class ShortDecl extends Instruction
{
    private array $ids; // Array de strings
    private array $expressions; // Array de objetos Expression

    public function __construct(array $ids, array $expressions, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->ids = $ids;
        $this->expressions = $expressions;
    }

    public function execute(Environment $environment)
    {
        // 1. EVALUACIÓN ÚNICA: Interpretamos todas las expresiones antes de decidir el flujo
        $evaluations = [];
        foreach ($this->expressions as $expr) {
            $evaluations[] = $expr->interpret($environment);
        }

        // Escenario 1: Desempaquetado de Tupla (N variables := 1 Expresión Múltiple)
        if (count($evaluations) === 1 && $evaluations[0]['type'] === 'TUPLE') {
            $tupleValues = $evaluations[0]['value']; // Array de resoluciones ['value' => x, 'type' => y]

            // Validación estricta de Aridad
            if (count($this->ids) !== count($tupleValues)) {
                \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("Desajuste en el desempaquetado. Se esperaban " . count($this->ids) . " variables, pero la tupla contiene " . count($tupleValues) . ".", $this->line, $this->column ?? 0);
                return;
            }

            // Distribución secuencial en memoria
            for ($i = 0; $i < count($this->ids); $i++) {
                $id = $this->ids[$i];
                $valData = $tupleValues[$i];
                $environment->saveVariable($id, $valData['value'], $valData['type']);
            }
            return;
        }

        // Escenario 2: Asignación Biyectiva Estándar (N variables := N Expresiones)
        if (count($this->ids) !== count($evaluations)) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("Desajuste en la cantidad de variables y valores en declaración corta", $this->line, $this->column ?? 0);
            return;
        }

        for ($i = 0; $i < count($this->ids); $i++) {
            $id = $this->ids[$i];
            // Utilizamos el valor previamente evaluado
            $result = $evaluations[$i]; 
            $environment->saveVariable($id, $result['value'], $result['type']);
        }
    }
}