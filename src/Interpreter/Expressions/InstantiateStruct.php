<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class InstantiateStruct extends Expression
{
    private string $structId;
    private array $args;

    public function __construct(string $structId, array $args, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->structId = $structId;
        $this->args = $args;
    }

    public function interpret(Environment $environment)
    {
        // 1. Recuperar el molde desde la tabla de símbolos
        $templateData = $environment->getVariable($this->structId);
        if ($templateData === null || $templateData['type'] !== 'STRUCT_DEF') {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("El tipo estructurado '{$this->structId}' no está definido", $this->line, $this->column ?? 0);
            return ['value' => null, 'type' => 'nil'];
        }

        $fields = $templateData['value'];
        $keys = array_keys($fields);

        // 2. Validación de aridad (cantidad de argumentos)
        if (count($this->args) !== count($keys)) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("La estructura '{$this->structId}' espera " . count($keys) . " argumentos, se recibieron " . count($this->args) . ".", $this->line, $this->column ?? 0);
            return ['value' => null, 'type' => 'nil'];
        }

        // 3. Evaluación y Validación de Tipos Estrictos
        $instanceMemory = [];
        for ($i = 0; $i < count($keys); $i++) {
            $key = $keys[$i];
            $expectedType = $fields[$key];

            $argData = $this->args[$i]->interpret($environment);

            // Type Checking
            if ($argData['type'] !== $expectedType) {
                \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("El atributo '$key' espera un tipo '$expectedType', se recibió '{$argData['type']}'", $this->line, $this->column ?? 0);
                return ['value' => null, 'type' => 'nil'];
            }

            $instanceMemory[$key] = $argData;
        }

        // 4. Retornar el bloque de memoria instanciado
        // El tipo de retorno es el nombre del struct para garantizar el tipado fuerte.
        return ['value' => $instanceMemory, 'type' => $this->structId];
    }
}