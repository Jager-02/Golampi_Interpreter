<?php

namespace App\Interpreter;

use GolampiBaseVisitor; // Clase generada por ANTLR (Global)
use App\Interpreter\Expressions\Literal;
use App\Interpreter\Instructions\PrintStmt;
use App\Interpreter\Expressions\Arithmetic;
use App\Interpreter\Instructions\VarDeclaration;
use App\Interpreter\Expressions\AccessVar;
use App\Interpreter\Instructions\Assignment;

class CompilerVisitor extends GolampiBaseVisitor
{

    // 1. Visitante de Inicio (Raíz)
    // Retorna un ARRAY de instrucciones
    public function visitStart($ctx)
    {
        $instructions = [];
        foreach ($ctx->instruction() as $instCtx) {
            // visit() es el método mágico que redirige al método correcto según el tipo de nodo
            $inst = $this->visit($instCtx);
            if ($inst !== null) {
                $instructions[] = $inst;
            }
        }
        return $instructions;
    }

    // 2. Visitante de Instrucciones (Distribuidor)
    public function visitInstruction($ctx)
    {
        // 1. Si es un Print...
        if ($ctx->printStmt() !== null) {
            return $this->visit($ctx->printStmt());
        }

        // 2. Si es una Declaración (var x int)...
        if ($ctx->varDeclaration() !== null) {
            return $this->visit($ctx->varDeclaration());
        }

        // 3. NUEVO: Si es una Asignación (x = 10)...
        if ($ctx->assignment() !== null) {
            // Aquí llamamos manualmente a nuestro método especialista
            return $this->visitAssignment($ctx->assignment());
        }

        return null;
    }

    // 3. Visitante de Print
    public function visitPrintStmt($ctx)
    {
        $isLn = ($ctx->KW_PRINTLN() !== null); // ¿Es Println?
        $exprs = [];

        // Obtener lista de expresiones si existen
        if ($ctx->expressionList() !== null) {
            foreach ($ctx->expressionList()->expression() as $exprCtx) {
                $exprs[] = $this->visit($exprCtx);
            }
        }

        // Obtener línea y columna del token para reporte de errores
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new PrintStmt($exprs, $isLn, $line, $col);
    }

    // 4. Visitante de Expresiones (Atom -> Literales)
    public function visitExprAtom($ctx)
    {
        $atomCtx = $ctx->atom();
        $line = $atomCtx->start->getLine();
        $col = $atomCtx->start->getCharPositionInLine();

        if ($atomCtx->INT_LITERAL() !== null) {
            return new Literal((int)$atomCtx->getText(), 'int', $line, $col);
        }
        if ($atomCtx->FLOAT_LITERAL() !== null) {
            return new Literal((float)$atomCtx->getText(), 'float64', $line, $col);
        }
        if ($atomCtx->STRING_LITERAL() !== null) {
            $text = $atomCtx->getText();
            $cleanText = substr($text, 1, -1);
            return new Literal($cleanText, 'string', $line, $col);
        }
        if ($atomCtx->BOOL_LITERAL() !== null) {
            $val = $atomCtx->getText() === 'true';
            return new Literal($val, 'bool', $line, $col);
        }
        if ($atomCtx->ID() !== null) {
            return new AccessVar($atomCtx->getText(), $line, $col);
        }

        return null;
    }

    // 5. Visitante de Aritmética
    public function visitExprArithmetic($ctx)
    {
        // La gramática define: expression op expression
        // ctx->expression() devuelve un array con [0] (izquierda) y [1] (derecha)

        $left = $this->visit($ctx->expression(0));
        $right = $this->visit($ctx->expression(1));

        // Obtener el operador. Puede ser MUL, DIV, PLUS, MINUS...
        // Usamos getText() para sacar el símbolo (+, -, *, /)
        // El operador está en la posición 1 de los hijos (hijo 0 es expr, hijo 1 es op, hijo 2 es expr)
        $operator = $ctx->getChild(1)->getText();

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new Arithmetic($left, $operator, $right, $line, $col);
    }

    // 6. Visitante de Paréntesis (Ej: (10 + 5))
    public function visitExprParen($ctx)
    {
        // Simplemente devolvemos el valor de la expresión de adentro
        return $this->visit($ctx->expression());
    }

    // 7. Visitante de Unarios (Ej: -5, !true)
    // NOTA: Para que esto funcione, necesitamos crear la clase Unary.
    // Por ahora, si no tienes la clase Unary, dejaremos un placeholder
    // para evitar que crashee si usas un negativo.
    public function visitExprUnary($ctx)
    {
        $op = $ctx->getChild(0)->getText(); // '-' o '!'
        $expr = $this->visit($ctx->expression());

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        // TODO: Implementar clase Unary real. 
        // Por ahora devolvemos el valor tal cual para no romper, 
        // o lanzamos un error controlado.
        echo "Warning: Unarios ('$op') no implementados completamente.\n";
        return $expr;
    }

    public function visitVarDeclaration($ctx)
    {
        // 1. Obtener lista de IDs
        $ids = [];
        foreach ($ctx->idList()->ID() as $idToken) {
            $ids[] = $idToken->getText();
        }

        // 2. Obtener tipo (int, string, etc.)
        $type = $ctx->type()->getText();

        // 3. Obtener expresiones (si existen)
        $exprs = [];
        if ($ctx->expressionList() !== null) {
            foreach ($ctx->expressionList()->expression() as $exprCtx) {
                $exprs[] = $this->visit($exprCtx);
            }
        }

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new VarDeclaration($ids, $type, $exprs, $line, $col);
    }

    // Este método recibe el contexto específico de una asignación
    public function visitAssignment($ctx)
    {
        // 1. Obtener el nombre de la variable (ID)
        $id = $ctx->ID()->getText();

        // 2. Obtener la expresión (el valor a asignar)
        // visit() procesará si es un número, una suma, otra variable, etc.
        $expr = $this->visit($ctx->expression());

        // 3. Obtener línea y columna para errores
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        // 4. Retornar el objeto Instrucción listo para ejecutarse
        return new Assignment($id, $expr, $line, $col);
    }
}
