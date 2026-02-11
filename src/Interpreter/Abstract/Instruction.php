<?php

namespace App\Interpreter\Abstract;

use App\Interpreter\SymbolTable\Environment;

abstract class Instruction
{
    protected int $line;
    protected int $column;

    public function __construct(int $line, int $column)
    {
        $this->line = $line;
        $this->column = $column;
    }

    // Las instrucciones pueden retornar algo solo en casos especiales (Return, Break)
    abstract public function execute(Environment $environment);
}
