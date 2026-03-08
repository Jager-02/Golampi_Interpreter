<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;
use App\Interpreter\Exceptions\BreakException;
use App\Interpreter\Exceptions\ReturnException;
use App\Interpreter\Exceptions\ContinueException;

class SwitchStmt extends Instruction
{
    private Expression $matchExpr;
    private array $cases;
    private ?array $defaultBlock;

    public function __construct(Expression $matchExpr, array $cases, ?array $defaultBlock, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->matchExpr = $matchExpr;
        $this->cases = $cases;
        $this->defaultBlock = $defaultBlock;
    }

    public function execute(Environment $environment)
    {
        // 1. Evaluar expresión principal
        $matchResult = $this->matchExpr->interpret($environment);
        $matchValue = $matchResult['value'];
        $matched = false;

        // 2. Iterar sobre los casos
        foreach ($this->cases as $case) {
            $caseResult = $case['expr']->interpret($environment);
            
            // Validación por valor exacto
            if ($caseResult['value'] == $matchValue) {
                $matched = true;
                $localEnv = new Environment($environment); // Aislamiento de bloque
                
                try {
                    foreach ($case['instructions'] as $inst) {
                        $inst->execute($localEnv);
                    }
                } catch (BreakException $e) {
                    // Un break explícito interrumpe el bloque
                    break;
                }
                
                // Rompemos la iteración de casos (sin fall-through por defecto)
                break;
            }
        }

        // 3. Ejecución por defecto
        if (!$matched && $this->defaultBlock !== null) {
            $localEnv = new Environment($environment);
            try {
                foreach ($this->defaultBlock as $inst) {
                    $inst->execute($localEnv);
                }
            } catch (BreakException $e) {
                // Interrupción silenciosa
            }
        }
    }
}