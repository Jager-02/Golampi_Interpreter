<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class AssignStruct extends Instruction
{
    private string $id;
    private array $properties; // Lista secuencial de propiedades a navegar
    private Expression $valueExpr;

    public function __construct(string $id, array $properties, Expression $valueExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->properties = $properties;
        $this->valueExpr = $valueExpr;
    }

    public function execute(Environment $environment)
    {
        $var = $environment->getVariable($this->id);
        if ($var === null) {
            echo "Error Semántico: Variable '$this->id' no definida en la línea $this->line.\n";
            return;
        }

        // Evaluar el valor a inyectar
        $newValue = $this->valueExpr->interpret($environment);

        // Mutar recursivamente la memoria del struct
        $mutatedMemory = $this->modifyStruct($var['value'], $this->properties, $newValue, 0);

        if ($mutatedMemory !== null) {
            // Reasignar el bloque completo en la tabla de símbolos
            $environment->assignVariable($this->id, $mutatedMemory);
        }
    }

    private function modifyStruct($memoryBlock, array $properties, $newValue, int $depth)
    {
        $currentProp = $properties[$depth];

        if (!is_array($memoryBlock) || !array_key_exists($currentProp, $memoryBlock)) {
            echo "Error Semántico: Propiedad '$currentProp' inaccesible o inexistente en la línea $this->line.\n";
            return null;
        }

        if ($depth === count($properties) - 1) {
            // Type Checking estricto: El nuevo valor debe coincidir con el tipo de la propiedad
            $expectedType = $memoryBlock[$currentProp]['type'];
            if ($newValue['type'] !== $expectedType) {
                echo "Error Semántico: Asignación de tipo incompatible. '$currentProp' espera '$expectedType', se recibió '{$newValue['type']}' en la línea $this->line.\n";
                return null;
            }

            // Mutación en el caso base
            $memoryBlock[$currentProp] = $newValue;
        } else {
            // Llamada recursiva para profundizar en structs anidados
            $modifiedChild = $this->modifyStruct($memoryBlock[$currentProp]['value'], $properties, $newValue, $depth + 1);
            if ($modifiedChild === null)
                return null;

            $memoryBlock[$currentProp]['value'] = $modifiedChild;
        }

        return $memoryBlock;
    }
}