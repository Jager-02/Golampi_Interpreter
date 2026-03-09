<?php
namespace App\Interpreter\Error;

class SemanticErrorManager
{
    private static ?SemanticErrorManager $instance = null;
    private array $errors = [];

    // Constructor privado para evitar instanciación directa
    private function __construct() {}

    public static function getInstance(): SemanticErrorManager
    {
        if (self::$instance === null) {
            self::$instance = new SemanticErrorManager();
        }
        return self::$instance;
    }

    public function addError(string $msg, int $line, int $col = 0): void
    {
        $this->errors[] = [
            'tipo' => 'Semántico',
            'linea' => $line,
            'columna' => $col,
            'mensaje' => $msg
        ];
        // Mantenemos el echo para que el IDE lo siga renderizando en la terminal visual
        echo "Error Semántico: {$msg} en línea {$line}.\n";
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function clear(): void
    {
        $this->errors = [];
    }
}