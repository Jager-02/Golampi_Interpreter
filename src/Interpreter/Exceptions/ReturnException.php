<?php
namespace App\Interpreter\Exceptions;
use Exception;

class ReturnException extends Exception
{
    public array $values; // Matriz de valores
    public array $types;  // Matriz de tipos

    public function __construct(array $values, array $types)
    {
        parent::__construct("Return");
        $this->values = $values;
        $this->types = $types;
    }
}