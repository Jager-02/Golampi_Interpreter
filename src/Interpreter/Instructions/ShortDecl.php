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
        // Escenario 1: Desempaquetado de Tupla (N variables := 1 Expresión Múltiple)
        if (count($this->expressions) === 1) {
            $result = $this->expressions[0]->interpret($environment);

            if ($result['type'] === 'TUPLE') {
                $tupleValues = $result['value']; // Array de resoluciones ['value' => x, 'type' => y]

                // Validación estricta de Aridad
                if (count($this->ids) !== count($tupleValues)) {
                    echo "Error Semántico: Desajuste en el desempaquetado. Se esperaban " . count($this->ids) . " variables, pero la tupla contiene " . count($tupleValues) . " en la línea {$this->line}.\n";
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
        }

        // Escenario 2: Asignación Biyectiva Estándar (N variables := N Expresiones)
        if (count($this->ids) !== count($this->expressions)) {
            echo "Error Semántico: Desajuste en la cantidad de variables y valores en declaración corta, línea {$this->line}.\n";
            return;
        }

        for ($i = 0; $i < count($this->ids); $i++) {
            $id = $this->ids[$i];
            $result = $this->expressions[$i]->interpret($environment);
            $environment->saveVariable($id, $result['value'], $result['type']);
        }
    }
}