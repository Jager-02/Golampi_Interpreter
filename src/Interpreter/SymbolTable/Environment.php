<?php

namespace App\Interpreter\SymbolTable;

class Environment
{
    private array $vars = []; // Aquí guardaremos las variables: 'x' => Symbol

    public function __construct() {}

    public function saveVariable(string $id, $value, string $type)
    {
        if (isset($this->vars[$id])) {
            echo "Error Semántico: La variable '$id' ya existe.\n";
            return;
        }
        // Guardamos un array con valor y tipo (simulación de la Tabla de Símbolos)
        $this->vars[$id] = ['value' => $value, 'type' => $type];
    }

    public function getVariable(string $id)
    {
        if (isset($this->vars[$id])) {
            return $this->vars[$id];
        }
        echo "Error Semántico: La variable '$id' no existe.\n";
        return ['value' => null, 'type' => 'nil'];
    }

    // Método para re-asignar valor (x = 20)
    public function assignVariable(string $id, $value)
    {
        if (!isset($this->vars[$id])) {
            echo "Error Semántico: La variable '$id' no ha sido declarada.\n";
            return;
        }

        // Validación de Tipos Estricta
        $currentType = $this->vars[$id]['type'];

        // Aquí podríamos validar si el tipo del nuevo valor coincide con $currentType
        // Por simplicidad en esta fase, asumimos que el intérprete confía, 
        // pero idealmente validaríamos aquí.

        // Actualizamos solo el valor, el tipo se mantiene inmutable
        $this->vars[$id]['value'] = $value;
    }
}
