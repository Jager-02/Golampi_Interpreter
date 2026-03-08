<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;
use App\Interpreter\Exceptions\BreakException;
use App\Interpreter\Exceptions\ContinueException;

class ForStmt extends Instruction
{
    private ?Instruction $init;
    private Expression $condition;
    private ?Instruction $update;
    private array $block;

    public function __construct(?Instruction $init, Expression $condition, ?Instruction $update, array $block, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->init = $init;
        $this->condition = $condition;
        $this->update = $update;
        $this->block = $block;
    }

    public function execute(Environment $environment)
    {
        $localEnv = new Environment($environment);

        if ($this->init !== null) {
            $this->init->execute($localEnv);
        }

        while (true) {
            $condResult = $this->condition->interpret($localEnv);
            if ($condResult['type'] !== 'bool' || $condResult['value'] !== true) {
                break;
            }

            $loopEnv = new Environment($localEnv);
            try {
                foreach ($this->block as $inst) {
                    $inst->execute($loopEnv);
                }
            } catch (BreakException $e) {
                break;
            } catch (ContinueException $e) {
                // Intercepta continue, permitiendo la evaluación del update
            }

            if ($this->update !== null) {
                $this->update->execute($localEnv);
            }
        }
    }
}