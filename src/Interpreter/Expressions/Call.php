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
    private array $args; 
    // PROPIEDAD DE INSPECCIÓN: Almacena el entorno local para el reporte del IDE
    public ?Environment $lastFrame = null; 

    public function __construct(string $id, array $args, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->id = $id;
        $this->args = $args;
    }

    public function interpret(Environment $environment)
    {
        $funcData = $environment->getVariable($this->id);
        if ($funcData['type'] !== 'FUNCTION') {
            echo "Error: '$this->id' no es una función.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        $function = $funcData['value'];

        if ($function instanceof NativeFunction) {
            $evaluatedArgs = [];
            foreach ($this->args as $argExpr) {
                $evaluatedArgs[] = $argExpr->interpret($environment);
            }
            return $function->invoke($evaluatedArgs, $environment);
        }

        /** @var FunctionStmt $stmt */
        $stmt = $function;

        if (count($this->args) !== count($stmt->params)) {
            echo "Error: Argumentos incorrectos.\n";
            return ['value' => null, 'type' => 'nil'];
        }

        // CREACIÓN DEL ENTORNO LOCAL
        $globalEnv = $environment->getGlobal();
        $localEnv = new Environment($globalEnv);
        
        // CAPTURA DEL MARCO: Evita que el recolector de basura elimine las variables locales
        $this->lastFrame = $localEnv; 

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
            if ($count === 0) return ['value' => null, 'type' => 'void'];
            if ($count === 1) return ['value' => $ret->values[0], 'type' => $ret->types[0]];

            $tupleData = [];
            for ($i = 0; $i < $count; $i++) {
                $tupleData[] = ['value' => $ret->values[$i], 'type' => $ret->types[$i]];
            }
            return ['value' => $tupleData, 'type' => 'TUPLE'];
        }

        return ['value' => null, 'type' => 'void'];
    }
}