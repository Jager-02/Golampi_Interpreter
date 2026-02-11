<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Exceptions\BreakException;
use App\Interpreter\Exceptions\ContinueException;

class Transfer extends Instruction
{
    private string $type; // 'break' o 'continue'

    public function __construct(string $type, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->type = $type;
    }

    public function execute(Environment $environment)
    {
        if ($this->type === 'break') {
            throw new BreakException();
        } elseif ($this->type === 'continue') {
            throw new ContinueException();
        }
    }
}