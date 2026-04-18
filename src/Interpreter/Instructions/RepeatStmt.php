<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;
use App\Interpreter\Exceptions\BreakException;
use App\Interpreter\Exceptions\ContinueException;

class RepeatStmt extends Instruction
{
    private Expression $times;
    private array $block;

    public function __construct(Expression $times, array $block, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->times = $times;
        $this->block = $block;
    }

    public function execute(Environment $environment)
    {
        $n = $this->times->interpret($environment)['value'];

        for ($i = 0; $i < $n; $i++) {
            $loopEnv = new Environment($environment);
            try {
                foreach ($this->block as $inst) {
                    $inst->execute($loopEnv);
                }
            } catch (BreakException $e) {
                break;
            } catch (ContinueException $e) {
                // Continua ->
            }
        }
    }
}