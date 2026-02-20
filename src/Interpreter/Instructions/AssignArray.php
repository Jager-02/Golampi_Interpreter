<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class AssignArray extends Instruction
{
    private string $id;
    private array $indexExprs;
    private Expression $valueExpr;

    public function __construct(string $id, array $indexExprs, Expression $valueExpr, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->indexExprs = $indexExprs;
        $this->valueExpr = $valueExpr;
    }

    public function execute(Environment $environment)
    {
        $var = $environment->getVariable($this->id);
        if ($var === null || $var['type'] !== 'array') {
            echo "Error Semántico: '$this->id' no es un arreglo en línea $this->line.\n";
            return;
        }

        // 1. Extraer todos los valores de los índices numéricos
        $indices = [];
        foreach ($this->indexExprs as $indexExpr) {
            $data = $indexExpr->interpret($environment);
            if ($data['type'] !== 'int') {
                echo "Error Semántico: Índice no entero en línea $this->line.\n";
                return;
            }
            $indices[] = $data['value'];
        }

        // 2. Extraer el valor a insertar
        $newValue = $this->valueExpr->interpret($environment);

        // 3. Mutar recursivamente
        $arrayValue = $var['value'];
        $arrayValue = $this->modifyArray($arrayValue, $indices, $newValue, 0);

        // 4. Si la mutación fue exitosa (no hubo errores de límites), guardar
        if ($arrayValue !== null) {
            $environment->assignVariable($this->id, $arrayValue);
        }
    }

    // Función pura recursiva: navega el arreglo, modifica y retorna la estructura reconstruida
    private function modifyArray(array $array, array $indices, $newValue, int $depth)
    {
        $idx = $indices[$depth];

        // Bounds Checking
        if (!isset($array[$idx])) {
            echo "Error en Tiempo de Ejecución: Índice $idx fuera de límites en línea $this->line.\n";
            return null;
        }

        if ($depth === count($indices) - 1) {
            // Caso Base: Llegamos a la dimensión final, insertamos el valor
            $array[$idx] = $newValue;
        } else {
            // Caso Recursivo: Bajar un nivel más
            if ($array[$idx]['type'] !== 'array') {
                echo "Error Semántico: Se intentó indexar un nodo escalar en línea $this->line.\n";
                return null;
            }

            $modifiedChild = $this->modifyArray($array[$idx]['value'], $indices, $newValue, $depth + 1);
            if ($modifiedChild === null)
                return null; // Propagar error

            $array[$idx]['value'] = $modifiedChild;
        }

        return $array;
    }
}