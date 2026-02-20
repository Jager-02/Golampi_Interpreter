<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class AddressOf extends Expression
{
    private string $targetId;

    public function __construct(string $targetId, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->targetId = $targetId;
    }

    public function interpret(Environment $environment)
    {
        $targetEnv = $environment->getDefiningEnvironment($this->targetId);

        if ($targetEnv === null) {
            echo "Error Semántico: No se puede obtener la dirección de '{$this->targetId}' porque no está declarada en línea {$this->line}.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        // Estructura del Puntero Lógico
        $pointerData = [
            'id' => $this->targetId,
            'env' => $targetEnv
        ];

        return ['value' => $pointerData, 'type' => 'POINTER'];
    }
}