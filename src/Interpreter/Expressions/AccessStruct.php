<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class AccessStruct extends Expression
{
    private Expression $leftExpr;
    private string $property;

    public function __construct(Expression $leftExpr, string $property, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->leftExpr = $leftExpr;
        $this->property = $property;
    }

    public function interpret(Environment $environment)
    {
        // 1. Evaluar la estructura base
        $structData = $this->leftExpr->interpret($environment);

        // En nuestra arquitectura, los tipos primitivos no tienen propiedades.
        // Asumimos que si no es int, float, string, bool, array o nil, es un Struct.
        $primitives = ['int', 'float', 'string', 'bool', 'array', 'nil', 'STRUCT_DEF', 'FUNCTION'];
        if (in_array($structData['type'], $primitives)) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("Se intentó acceder a una propiedad en un tipo primitivo '{$structData['type']}'", $this->line, $this->column ?? 0);
            return ['value' => null, 'type' => 'nil'];
        }

        $memoryBlock = $structData['value'];

        // 2. Validar existencia de la propiedad (Type Checking en tiempo de ejecución)
        if (!is_array($memoryBlock) || !array_key_exists($this->property, $memoryBlock)) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("La propiedad '{$this->property}' no existe en el struct '{$structData['type']}'", $this->line, $this->column ?? 0);
            return ['value' => null, 'type' => 'nil'];
        }

        // 3. Retornar el valor almacenado en la propiedad
        return $memoryBlock[$this->property];
    }
}