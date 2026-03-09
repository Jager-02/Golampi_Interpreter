<?php
namespace App\Interpreter\SymbolTable;

class Environment
{
    private array $vars = [];    // Variables locales
    public ?Environment $previous; // Entorno padre (puede ser null si es el Global)

    public function __construct(?Environment $previous = null)
    {
        $this->previous = $previous;
    }

    public function saveVariable(string $id, $value, string $type)
    {
        if (isset($this->vars[$id])) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("La variable '$id' ya existe en este ámbito", 0, 0);
            return;
        }
        $this->vars[$id] = ['value' => $value, 'type' => $type];
    }

    public function saveConstant(string $id, $value, string $type)
    {
        if (isset($this->vars[$id])) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("La constante '$id' ya existe en este ámbito", 0, 0);
            return;
        }
        $this->vars[$id] = [
            'value' => $value,
            'type' => $type,
            'is_const' => true
        ];
    }

    public function getVariable(string $id)
    {
        // 1. Buscar en el ámbito actual
        if (isset($this->vars[$id])) {
            return $this->vars[$id];
        }

        // 2. Si no está y tengo un padre, le pregunto al padre (Recursividad)
        if ($this->previous !== null) {
            return $this->previous->getVariable($id);
        }

        // 3. No existe en ningún lado
        \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("La variable '$id' no existe", 0, 0);
        return ['value' => null, 'type' => 'nil'];
    }

    public function assignVariable(string $id, $value)
    {
        // 1. Buscar en actual
        if (isset($this->vars[$id])) {
            $this->vars[$id]['value'] = $value;
            return;
        }

        // 2. Buscar en el padre
        if ($this->previous !== null) {
            $this->previous->assignVariable($id, $value);
            return;
        }

        \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("La variable '$id' no ha sido declarada", 0, 0);
    }

    // Método extra para obtener el entorno Global (útil para funciones)
    public function getGlobal(): Environment
    {
        $env = $this;
        while ($env->previous !== null) {
            $env = $env->previous;
        }
        return $env;
    }

    public function getDefiningEnvironment(string $id): ?Environment
    {
        if (isset($this->vars[$id])) {
            return $this; // Retorna la instancia actual de memoria
        }
        if ($this->previous !== null) {
            return $this->previous->getDefiningEnvironment($id);
        }
        return null;
    }

    public function getSymbolTable(): array
    {
        $symbols = [];

        foreach ($this->vars as $id => $data) {
            $type = $data['type'];
            $rawVal = $data['value'];
            $isConst = isset($data['is_const']) && $data['is_const'] === true;

            // Sanitización de salida para evitar colapsos de JSON
            if (is_object($rawVal)) {
                $valStr = "[Instancia: " . get_class($rawVal) . "]";
            } elseif (is_array($rawVal)) {
                $valStr = "[Estructura Compuesta]";
            } else {
                $valStr = (string) $rawVal;
            }

            $symbols[] = [
                'id' => $id,
                'type' => $type,
                'value' => $valStr,
                'mutability' => $isConst ? 'Inmutable (Const)' : 'Mutable (Var)',
                'scope' => 'Global'
            ];
        }

        return $symbols;
    }
}