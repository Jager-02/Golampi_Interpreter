<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;

class FunctionStmt extends Instruction
{
    public string $id;
    public array $params;
    public array $returnTypes; // <-- DEBE SER ARRAY
    public array $block;

    public function __construct(string $id, array $params, array $returnTypes, array $block, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->params = $params;
        $this->returnTypes = $returnTypes; // <-- ASIGNACIÓN ACTUALIZADA
        $this->block = $block;
    }

    public function execute(Environment $environment)
    {
        // Registra la función en el entorno. Se guarda a sí misma ($this)
        $environment->saveVariable($this->id, $this, 'FUNCTION');
    }
}