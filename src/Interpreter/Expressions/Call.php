<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;
use App\Interpreter\Instructions\FunctionStmt;
use App\Interpreter\Exceptions\ReturnException;
use App\Interpreter\Native\NativeFunction;

class Call extends Expression
{
    private string $id;
    private array $args; // Lista de expresiones (argumentos)

    public function __construct(string $id, array $args, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->args = $args;
    }

    public function interpret(Environment $environment)
    {
        // 1. Buscar función (esto ya lo tenías)
        $funcData = $environment->getVariable($this->id);
        if ($funcData['type'] !== 'FUNCTION') {
            echo "Error: '$this->id' no es una función.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        $function = $funcData['value'];

        // --- NUEVO: SOPORTE PARA NATIVAS ---
        if ($function instanceof NativeFunction) {
            // A. Evaluar argumentos (Convertir expresiones a valores)
            $evaluatedArgs = [];
            foreach ($this->args as $argExpr) {
                $evaluatedArgs[] = $argExpr->interpret($environment);
            }

            // B. Invocar directamente
            return $function->invoke($evaluatedArgs, $environment);
        }
        // ------------------------------------

        // --- LÓGICA ANTIGUA (Funciones de Usuario) ---
        // (Asegúrate de que tu código anterior siga aquí abajo)
        // El código que crea el $localEnv, mapea parámetros y hace el try-catch

        // ... Tu código anterior para FunctionStmt ...
        /** @var FunctionStmt $stmt */
        $stmt = $function;

        // Valida argumentos
        if (count($this->args) !== count($stmt->params)) {
            echo "Error: Argumentos incorrectos.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        $globalEnv = $environment->getGlobal();
        $localEnv = new Environment($globalEnv);

        foreach ($stmt->params as $index => $param) {
            $valArg = $this->args[$index]->interpret($environment);
            $localEnv->saveVariable($param['id'], $valArg['value'], $valArg['type']);
        }

        try {
            foreach ($stmt->block as $inst) {
                $inst->execute($localEnv);
            }
        } catch (ReturnException $ret) {
            $count = count($ret->values);

            // Retorno vacío (return;)
            if ($count === 0) {
                return ['value' => null, 'type' => 'void'];
            }

            // Retorno simple clásico (return a;)
            if ($count === 1) {
                return ['value' => $ret->values[0], 'type' => $ret->types[0]];
            }

            // Retorno Múltiple: Empaquetamos como una Tupla
            $tupleData = [];
            for ($i = 0; $i < $count; $i++) {
                $tupleData[] = ['value' => $ret->values[$i], 'type' => $ret->types[$i]];
            }
            return ['value' => $tupleData, 'type' => 'TUPLE'];
        }

        return ['value' => null, 'type' => 'void'];
    }
}