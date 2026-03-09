<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;

class VarDeclaration extends Instruction
{
    private array $ids;
    private string $type;
    private array $expressions;

    public function __construct(array $ids, string $type, array $expressions, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->ids = $ids;
        $this->type = $type;
        $this->expressions = $expressions;
    }

    private function buildZeroArray(string $typeSignature)
    {
        $typeSignature = trim($typeSignature);
        // Soporte robusto para multidimensionalidad y saltos de espacio
        if (preg_match('/^\[\s*(\d+)\s*\](.*)$/', $typeSignature, $matches)) {
            $size = (int)$matches[1];
            $innerType = trim($matches[2]);
            $arr = [];
            for ($i = 0; $i < $size; $i++) {
                $arr[] = $this->buildZeroArray($innerType);
            }
            return $arr;
        }

        $base = str_replace(['32', '64'], '', $typeSignature);
        switch ($base) {
            case 'int': case 'rune': return 0;
            case 'float': return 0.0;
            case 'bool': return false;
            case 'string': return "";
            default: return []; // Blindaje por defecto
        }
    }

    public function execute(Environment $environment)
    {
        if (!empty($this->expressions) && count($this->ids) !== count($this->expressions)) {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("Desajuste de variables y valores", $this->line, $this->column ?? 0);
            return;
        }

        foreach ($this->ids as $index => $id) {
            $val = null;

            if (!empty($this->expressions)) {
                $result = $this->expressions[$index]->interpret($environment);
                $val = $result['value'];
            } else {
                // Alojamiento de Zero-Values (Incluye Arreglos)
                if (str_starts_with($this->type, '[')) {
                    $val = $this->buildZeroArray($this->type);
                } else {
                    $val = $this->buildZeroArray($this->type); // Reutiliza la función base
                }
            }

            $environment->saveVariable($id, $val, $this->type);
        }
    }
}