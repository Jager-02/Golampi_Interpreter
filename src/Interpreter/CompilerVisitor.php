<?php

namespace App\Interpreter;

use GolampiBaseVisitor; // Clase generada por ANTLR (Global)
use App\Interpreter\Expressions\Literal;
use App\Interpreter\Instructions\PrintStmt;
use App\Interpreter\Expressions\Arithmetic;
use App\Interpreter\Instructions\VarDeclaration;
use App\Interpreter\Expressions\AccessVar;
use App\Interpreter\Instructions\Assignment;
use App\Interpreter\Instructions\IfStmt;
use App\Interpreter\Expressions\Relational;
use App\Interpreter\Instructions\ForStmt;
use App\Interpreter\Instructions\Transfer;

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

        if ($ctx->ifStmt() !== null) {
            return $this->visit($ctx->ifStmt());
        }

        if ($ctx->forStmt() !== null) {
            return $this->visitForInst($ctx);
        }

        if ($ctx->transferStmt() !== null) {
            return $this->visitTransferInst($ctx); // Usamos el wrapper manual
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
            return new Literal((int) $atomCtx->getText(), 'int', $line, $col);
        }
        if ($atomCtx->FLOAT_LITERAL() !== null) {
            return new Literal((float) $atomCtx->getText(), 'float64', $line, $col);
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

    // 8. Visitante de Relacionales (Ej: x > 10, a == b)
    public function visitExprRelational($ctx)
    {
        // expression (op) expression
        $left = $this->visit($ctx->expression(0));
        $right = $this->visit($ctx->expression(1));

        // El operador es el segundo hijo (índice 1)
        // expression -> op -> expression
        $operator = $ctx->getChild(1)->getText();

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new Relational($left, $operator, $right, $line, $col);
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

    // Método auxiliar para procesar bloques de código
    public function visitBlock($ctx)
    {
        $instructions = [];
        foreach ($ctx->instruction() as $instCtx) {
            $inst = $this->visit($instCtx);
            if ($inst !== null) {
                $instructions[] = $inst;
            }
        }
        return $instructions;
    }

    public function visitIfInst($ctx)
    {
        // CORRECCIÓN: Primero obtenemos el contenido real (la regla ifStmt)
        // El contexto actual ($ctx) es solo el wrapper "IfInst"
        $ifCtx = $ctx->ifStmt();

        // Ahora usamos $ifCtx para todo, que sí tiene 'expression' y 'block'

        // 1. Condición
        $condition = $this->visit($ifCtx->expression());

        // 2. Bloque THEN (El primer bloque siempre es el del IF)
        $thenBlock = $this->visitBlock($ifCtx->block(0));

        // 3. Bloque ELSE (Opcional)
        $elseBlock = [];
        if ($ifCtx->KW_ELSE() !== null) {
            // Si hay ELSE, tomamos el segundo bloque
            $elseBlock = $this->visitBlock($ifCtx->block(1));
        }

        $line = $ifCtx->start->getLine();
        $col = $ifCtx->start->getCharPositionInLine();

        return new IfStmt($condition, $thenBlock, $elseBlock, $line, $col);
    }

    public function visitForInst($ctx)
    {
        // Desempaquetar el contexto (igual que hicimos con el IF)
        $forCtx = $ctx->forStmt();

        // Gramática: KW_FOR assignment expression SEMI assignment block

        // 1. Inicialización (assignment es el hijo 0 después del KW_FOR?)
        // Revisemos índices: KW_FOR(0) assignment(1) expression(2) SEMI(3) assignment(4) block(5)
        // Mejor usamos los métodos con nombre:

        $init = $this->visitAssignment($forCtx->assignment(0)); // Primera asignación
        $condition = $this->visit($forCtx->expression());
        $update = $this->visitAssignment($forCtx->assignment(1)); // Segunda asignación

        $block = $this->visitBlock($forCtx->block());

        $line = $forCtx->start->getLine();
        $col = $forCtx->start->getCharPositionInLine();

        return new ForStmt($init, $condition, $update, $block, $line, $col);
    }

    // Método para interceptar la instrucción de Asignación (Wrapper)
    public function visitAssignInst($ctx)
    {
        // Obtenemos el hijo real 'assignment' y lo mandamos a nuestra lógica
        return $this->visitAssignment($ctx->assignment());
    }

    public function visitTransferInst($ctx)
    {
        // Desempaquetar
        $transferCtx = $ctx->transferStmt();

        // Obtener texto (break o continue)
        // El token será el hijo 0
        $type = $transferCtx->getChild(0)->getText();

        $line = $transferCtx->start->getLine();
        $col = $transferCtx->start->getCharPositionInLine();

        return new Transfer($type, $line, $col);
    }
}
