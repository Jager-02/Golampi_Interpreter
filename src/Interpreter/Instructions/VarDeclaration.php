<?php

namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;

class VarDeclaration extends Instruction
{
    private array $ids;
    private string $type;
    private array $expressions; // Puede estar vacío si no hay asignación

    public function __construct(array $ids, string $type, array $expressions, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->ids = $ids;
        $this->type = $type;
        $this->expressions = $expressions;
    }

    public function execute(Environment $environment)
    {
        // Validación: Cantidad de IDs vs Cantidad de Valores 
        if (!empty($this->expressions) && count($this->ids) !== count($this->expressions)) {
            echo "Error Semántico: La cantidad de variables y valores no coincide en línea {$this->line}.\n";
            return;
        }

        foreach ($this->ids as $index => $id) {
            $val = null;

            // CASO 1: Declaración con asignación (var x int = 10)
            if (!empty($this->expressions)) {
                $result = $this->expressions[$index]->interpret($environment);
                $val = $result['value'];
                // TODO: Aquí validaríamos que $result['type'] coincida con $this->type
            }
            // CASO 2: Declaración sin asignación (var x int) -> Valor por defecto [cite: 137]
            else {
                switch ($this->type) {
                    case 'int':
                        $val = 0;
                        break;
                    case 'float64':
                        $val = 0.0;
                        break;
                    case 'bool':
                        $val = false;
                        break;
                    case 'string':
                        $val = "";
                        break;
                    default:
                        $val = null;
                }
            }

            // Guardar en memoria
            $environment->saveVariable($id, $val, $this->type);
        }
    }
}
