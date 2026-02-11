<?php
namespace App\Interpreter\Instructions;

use App\Interpreter\Abstract\Instruction;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Abstract\Expression;
use App\Interpreter\Exceptions\BreakException;
use App\Interpreter\Exceptions\ContinueException;

class ForStmt extends Instruction
{
    private Instruction $init;      // Inicialización (i = 0)
    private Expression $condition;  // Condición (i < 10)
    private Instruction $update;    // Actualización (i = i + 1)
    private array $block;           // Lista de instrucciones

    public function __construct(Instruction $init, Expression $condition, Instruction $update, array $block, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->init = $init;
        $this->condition = $condition;
        $this->update = $update;
        $this->block = $block;
    }

    public function execute(Environment $environment)
    {
        $this->init->execute($environment);

        while (true) {
            $condResult = $this->condition->interpret($environment);

            if ($condResult['type'] !== 'bool') {
                echo "Error Semántico: Condición no booleana.\n";
                break;
            }

            if ($condResult['value'] === false)
                break;

            // --- INICIO DEL CAMBIO ---
            try {
                // Ejecutamos las instrucciones del cuerpo
                foreach ($this->block as $inst) {
                    $inst->execute($environment);
                }
            } catch (BreakException $e) {
                // Si alguien gritó "break", rompemos el while de PHP
                break;
            } catch (ContinueException $e) {
                // Si alguien gritó "continue", no hacemos nada y dejamos 
                // que el código fluya hacia el update ($this->update->execute)
            }
            // --- FIN DEL CAMBIO ---

            $this->update->execute($environment);
        }
    }
}