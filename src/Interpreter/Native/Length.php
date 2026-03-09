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
        if (count($args) !== 1) return ['value' => 0, 'type' => 'int'];

        $valor = $args[0]['value'];
        $tipo = $args[0]['type'];

        if ($tipo === 'pointer' && is_array($valor)) {
            $targetEnv = $valor['env'];
            $realVar = $targetEnv->getVariable($valor['id']);
            if ($realVar !== null) {
                $valor = $realVar['value'];
                $tipo = $realVar['type'];
            }
        }

        if ($tipo === 'string') {
            return ['value' => strlen($valor), 'type' => 'int'];
        } elseif ($tipo === 'array' || is_array($valor)) {
            return ['value' => count($valor), 'type' => 'int'];
        } else {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("len() no soporta el tipo '$tipo'", 0, 0);
            return ['value' => 0, 'type' => 'int'];
        }
    }
}