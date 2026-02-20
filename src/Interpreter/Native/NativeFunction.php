<?php
namespace App\Interpreter\Native;

use App\Interpreter\SymbolTable\Environment;

abstract class NativeFunction
{
    // Tipo de dato que retorna la función (int, string, void, etc.)
    public string $returnType;

    // Método mágico que ejecutará la lógica en PHP
    // Recibe los argumentos YA evaluados (no expresiones, sino valores)
    abstract public function invoke(array $args, Environment $env);
}