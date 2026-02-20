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
        // 1. Evaluar la estructura base
        $arrayData = $this->arrayExpr->interpret($environment);
        if ($arrayData['type'] !== 'array') {
            echo "Error Semántico: Se intentó indexar algo que no es un arreglo en línea $this->line.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        // 2. Evaluar el índice
        $indexData = $this->indexExpr->interpret($environment);
        if ($indexData['type'] !== 'int') {
            echo "Error Semántico: El índice del arreglo debe ser de tipo 'int' en línea $this->line.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        $array = $arrayData['value'];
        $index = $indexData['value'];

        // 3. Bounds Checking (Protección de Memoria)
        if ($index < 0 || $index >= count($array)) {
            echo "Error en Tiempo de Ejecución: Índice $index fuera de los límites (Tamaño: " . count($array) . ") en línea $this->line.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        // 4. Retornar el elemento extraído
        return $array[$index];
    }
}