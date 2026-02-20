<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;

class StructDecl extends Instruction
{
    private string $id;
    private array $fields; // Mapa de atributos: ['nombre' => 'string', 'edad' => 'int']

    public function __construct(string $id, array $fields, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->fields = $fields;
    }

    public function execute(Environment $environment)
    {
        // Registramos el molde en el entorno. 
        // Nota: Es fundamental que tu tabla de símbolos permita diferenciar una variable de una definición de tipo.
        $environment->saveVariable($this->id, $this->fields, 'STRUCT_DEF');
    }
}