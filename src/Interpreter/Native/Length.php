<?php
namespace App\Interpreter\Native;

use App\Interpreter\SymbolTable\Environment;

class Length extends NativeFunction
{

    public function __construct()
    {
        $this->returnType = 'int';
    }

    public function invoke(array $args, Environment $env)
    {
        // 1. Validar cantidad de argumentos
        if (count($args) !== 1) {
            echo "Error: La función len() espera 1 argumento.\n";
            return ['value' => 0, 'type' => 'int'];
        }

        // 2. Extraer el valor y tipo
        $valor = $args[0]['value'];
        $tipo = $args[0]['type'];

        // 3. Validar tipo de dato
        if ($tipo !== 'string') {
            echo "Error: len() espera un string, se recibió '$tipo'.\n";
            return ['value' => 0, 'type' => 'int'];
        }

        // 4. Ejecutar lógica nativa de PHP
        $longitud = strlen($valor);

        return ['value' => $longitud, 'type' => 'int'];
    }
}