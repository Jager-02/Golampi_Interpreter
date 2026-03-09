<?php
namespace App\Interpreter\Error;

use Antlr\Antlr4\Runtime\Error\Listeners\BaseErrorListener;
use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
use Antlr\Antlr4\Runtime\Recognizer;
use Antlr\Antlr4\Runtime\Lexer;

class GolampiErrorListener extends BaseErrorListener
{
    public array $errors = [];

    public function syntaxError(
        Recognizer $recognizer,
        ?object $offendingSymbol,
        int $line,
        int $charPositionInLine,
        string $msg,
        ?RecognitionException $e = null
    ): void {
        // Determinación del origen de la anomalía
        $tipo = ($recognizer instanceof Lexer) ? 'Léxico' : 'Sintáctico';
        
        $this->errors[] = [
            'tipo' => $tipo,
            'linea' => $line,
            'columna' => $charPositionInLine,
            'mensaje' => $msg
        ];
    }

    public function hasErrors(): bool
    {
        return count($this->errors) > 0;
    }
}