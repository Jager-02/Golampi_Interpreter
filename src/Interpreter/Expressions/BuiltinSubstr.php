<?php
namespace App\Interpreter\Expressions;

use App\Interpreter\Abstract\Expression;
use App\Interpreter\SymbolTable\Environment;

class BuiltinSubstr extends Expression
{
    private Expression $strExpr;
    private Expression $startExpr;
    private Expression $lengthExpr;

    public function __construct(Expression $str, Expression $start, Expression $length, int $line, int $column)
    {
        parent::__construct($line, $column);
        $this->strExpr = $str;
        $this->startExpr = $start;
        $this->lengthExpr = $length;
    }

    public function interpret(Environment $environment)
    {
        $strData = $this->strExpr->interpret($environment);
        $startData = $this->startExpr->interpret($environment);
        $lengthData = $this->lengthExpr->interpret($environment);

        // Type Checking Estricto
        if ($strData['type'] !== 'string' || $startData['type'] !== 'int' || $lengthData['type'] !== 'int') {
            \App\Interpreter\Error\SemanticErrorManager::getInstance()->addError("Argumentos inválidos para substr()", $this->line, $this->column ?? 0);
            return ['value' => "", 'type' => 'string'];
        }

        // Substring nativo delegando a PHP
        $result = substr($strData['value'], $startData['value'], $lengthData['value']);

        return ['value' => $result, 'type' => 'string'];
    }
}