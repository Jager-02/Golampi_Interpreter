<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;

class ConstDecl extends Instruction
{
    private string $id;
    private string $type;
    private Expression $expression;

    public function __construct(string $id, string $type, Expression $expression, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->type = $type;
        $this->expression = $expression;
    }

    public function execute(Environment $environment)
    {
        $result = $this->expression->interpret($environment);
        $actualType = $result['type'];

        // Normalización de tipos numéricos (Casting Implícito seguro para literales)
        if ($this->type === 'float32' && $actualType === 'float64') {
            $actualType = 'float32';
        }

        if ($actualType !== $this->type) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("La constante '{$this->id}' espera tipo '{$this->type}', se recibió '{$result['type']}'", $this->line, $this->column ?? 0);
            return;
        }

        // Usamos la primitiva de inmutabilidad
        $environment->saveConstant($this->id, $result['value'], $this->type);
    }
}