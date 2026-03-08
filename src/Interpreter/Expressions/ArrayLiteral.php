<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class ArrayLiteral extends Expression
{
    private array $elements;
    private string $type;

    public function __construct(array $elements, string $type, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->elements = $elements;
        $this->type = $type;
    }

    public function interpret(Environment $environment)
    {
        $arrValues = [];
        
        if (!empty($this->elements)) {
            foreach ($this->elements as $expr) {
                if ($expr === null) continue; // Blindaje contra fallos de AST
                
                $result = $expr->interpret($environment);
                $arrValues[] = $result['value'];
            }
        }

        return ['value' => $arrValues, 'type' => $this->type];
    }
}