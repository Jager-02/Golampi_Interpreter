<?php

namespace App\Interpreter\Abstract;

use App\Interpreter\SymbolTable\Environment;

abstract class Expression
{
    // Para reportar errores (Línea y Columna)
    protected int $line;
    protected int $column;

    public function __construct(int $line, int $column)
    {
        $this->line = $line;
        $this->column = $column;
    }

    // Método abstracto: Toda expresión debe retornar un valor o un objeto Simbolo
    // Recibe el entorno actual para buscar variables
    abstract public function interpret(Environment $environment);
}
