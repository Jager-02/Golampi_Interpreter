<?php

namespace App\Interpreter;


use App\Interpreter\SymbolTable\Environment;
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
use App\Interpreter\Instructions\FunctionStmt;
use App\Interpreter\Instructions\ReturnStmt;
use App\Interpreter\Expressions\Call;
use App\Interpreter\Instructions\CallStmt;
use App\Interpreter\Expressions\ArrayLiteral;
use App\Interpreter\Expressions\AccessArray;
use App\Interpreter\Instructions\AssignArray;
use App\Interpreter\Instructions\StructDecl;
use App\Interpreter\Expressions\InstantiateStruct;
use App\Interpreter\Expressions\AccessStruct;
use App\Interpreter\Instructions\AssignStruct;
use App\Interpreter\Expressions\Logical;
use App\Interpreter\Instructions\ConstDecl;
use App\Interpreter\Instructions\ShortDecl;
use App\Interpreter\Expressions\BuiltinNow;
use App\Interpreter\Expressions\BuiltinTypeof;
use App\Interpreter\Expressions\BuiltinSubstr;
use App\Interpreter\Expressions\AddressOf;
use App\Interpreter\Expressions\Dereference;
use App\Interpreter\Instructions\AssignPointer;
use App\Interpreter\Expressions\RangeIn;
use App\Interpreter\Instructions\RepeatStmt;

class CompilerVisitor extends \GolampiBaseVisitor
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

        if ($ctx->funcDeclaration() !== null) {
            return $this->visitFuncDeclaration($ctx->funcDeclaration());
        }

        if ($ctx->returnStmt() !== null) {
            return $this->visitReturnInst($ctx->returnStmt()); // Wrapper manual o auto
        }

        if ($ctx->callStmt() !== null) {
            return $this->visitCallInst($ctx->callStmt());
        }

        if ($ctx->assignArrayInst() !== null) {
            return $this->visitAssignArrayInst($ctx->assignArrayInst());
        }

        if ($ctx->assignStructInst() !== null) {
            return $this->visitAssignStructInst($ctx->assignStructInst());
        }

        if ($ctx->constDeclInst() !== null) {
            return $this->visitConstDeclInst($ctx->constDeclInst());
        }
        if ($ctx->shortDeclInst() !== null) {
            return $this->visitShortDeclInst($ctx->shortDeclInst());
        }

        if ($ctx->assignPointerInst() !== null) {
            return $this->visitAssignPointerInst($ctx->assignPointerInst());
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
            // --- PARCHE DE SECUENCIAS DE ESCAPE ---
            $cleanText = stripcslashes($cleanText); 
            return new Literal($cleanText, 'string', $line, $col);
        }
        if ($atomCtx->BOOL_LITERAL() !== null) {
            $val = $atomCtx->getText() === 'true';
            return new Literal($val, 'bool', $line, $col);
        }
        if ($atomCtx->ID() !== null) {
            return new AccessVar($atomCtx->getText(), $line, $col);
        }

        if ($atomCtx->RUNE_LITERAL() !== null) {
            $text = $atomCtx->getText();
            $char = substr($text, 1, -1);
            $asciiValue = ord($char);
            return new Literal($asciiValue, 'rune', $line, $col);
        }

        if ($atomCtx->KW_NIL() !== null) {
            return new \App\Interpreter\Expressions\Literal("nil", 'nil', $line, $col);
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
        $operator = $ctx->getChild(0)->getText();
        $expr = $this->visit($ctx->expression());
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        if ($operator === '-') {
            return new \App\Interpreter\Expressions\Arithmetic($expr, $operator, null, $line, $col);
        } elseif ($operator === '!') {
            // Se envía a Lógica con el nodo derecho como Nulo para la inversión booleana
            return new \App\Interpreter\Expressions\Logical($expr, $operator, null, $line, $col);
        }
        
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

    public function visitExprRangeIn($ctx)
    {
        $value = $this->visit($ctx->expression(0));
        $lower = $this->visit($ctx->expression(1));
        $upper = $this->visit($ctx->expression(2));
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new RangeIn($value, $lower, $upper, false, $line, $col);
    }

    public function visitExprNotInRange($ctx)
    {
        $value = $this->visit($ctx->expression(0));
        $lower = $this->visit($ctx->expression(1));
        $upper = $this->visit($ctx->expression(2));
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new RangeIn($value, $lower, $upper, true, $line, $col);
    }

    public function visitExprLogical($ctx)
    {
        $leftExpr = $this->visit($ctx->expression(0));
        // getChild(1) obtiene el operador que está en medio (&& o ||)
        $operator = $ctx->getChild(1)->getText();
        $rightExpr = $this->visit($ctx->expression(1));

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new Logical($leftExpr, $operator, $rightExpr, $line, $col);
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

    // Método auxiliar para procesar bloques de código
    public function visitBlock($ctx) {
        // Blindaje contra nodos huérfanos por errores sintácticos
        if ($ctx === null) {
            return [];
        }

        $instructions = [];
        if ($ctx->instruction() !== null) {
            foreach ($ctx->instruction() as $instCtx) {
                $result = $this->visit($instCtx);
                if (is_array($result)) {
                    $instructions = array_merge($instructions, $result);
                } elseif ($result !== null) {
                    $instructions[] = $result;
                }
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

    public function visitAssignment($ctx)
    {
        $id = $ctx->ID()->getText();
        $expr = $this->visit($ctx->expression());
        $operator = $ctx->getChild(1)->getText(); // Obtiene el operador exacto (=, +=, etc)
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new \App\Interpreter\Instructions\Assignment($id, $expr, $operator, $line, $col);
    }

    public function visitIncDecInst($ctx) 
    {
        $id = $ctx->ID()->getText();
        $op = $ctx->getChild(1)->getText();
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        
        $literalOne = new \App\Interpreter\Expressions\Literal(1, 'int', $line, $col);
        $assignOp = ($op === '++') ? '+=' : '-=';
        return new \App\Interpreter\Instructions\Assignment($id, $literalOne, $assignOp, $line, $col);
    }

    // --- VARIANTES DEL FOR ---
    public function visitForInfinite($ctx) {
        $block = $this->visitBlock($ctx->block());
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        $condExpr = new \App\Interpreter\Expressions\Literal(true, 'bool', $line, $col);
        return new \App\Interpreter\Instructions\ForStmt(null, $condExpr, null, $block, $line, $col);
    }

    public function visitRepeatInst($ctx) {
        $repeatCtx = $ctx->repeatStmt();
        $times = $this->visit($repeatCtx->expression());
        $block = $this->visitBlock($repeatCtx->block());
        $line = $repeatCtx->start->getLine();
        $col = $repeatCtx->start->getCharPositionInLine();
        return new RepeatStmt($times, $block, $line, $col);
    }

    public function visitForWhile($ctx) {
        $condition = $this->visit($ctx->expression());
        $block = $this->visitBlock($ctx->block());
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new \App\Interpreter\Instructions\ForStmt(null, $condition, null, $block, $line, $col);
    }

    public function visitForClassic($ctx) {
        $init = $this->visit($ctx->forInit());
        $condition = $this->visit($ctx->expression());
        $update = $this->visit($ctx->forUpdate());
        $block = $this->visitBlock($ctx->block());
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new \App\Interpreter\Instructions\ForStmt($init, $condition, $update, $block, $line, $col);
    }

    public function visitForInit($ctx) { return $this->visit($ctx->getChild(0)); }

    public function visitForUpdate($ctx) {
        if ($ctx->assignment() !== null) return $this->visit($ctx->assignment());
        
        $id = $ctx->ID()->getText();
        $op = $ctx->getChild(1)->getText();
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        $literalOne = new \App\Interpreter\Expressions\Literal(1, 'int', $line, $col);
        $assignOp = ($op === '++') ? '+=' : '-=';
        return new \App\Interpreter\Instructions\Assignment($id, $literalOne, $assignOp, $line, $col);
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

    public function visitFuncDeclaration($ctx)
    {
        $id = $ctx->ID()->getText();

        // Parámetros
        $params = [];
        if ($ctx->params() !== null) {
            foreach ($ctx->params()->param() as $p) {
                $params[] = [
                    'id' => $p->ID()->getText(),
                    'type' => $p->type()->getText()
                ];
            }
        }

        // Tipos de retorno (Múltiples)
        $returnTypes = [];
        if ($ctx->typeList() !== null) {
            // Iteramos sobre todos los tipos definidos separados por coma
            foreach ($ctx->typeList()->type() as $typeCtx) {
                $returnTypes[] = $typeCtx->getText();
            }
        }

        // Si no hay firma de retorno, asignamos void por defecto en la posición 0
        if (empty($returnTypes)) {
            $returnTypes[] = 'void';
        }

        // Bloque de código
        $block = $this->visitBlock($ctx->block());

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        // Enviamos el arreglo $returnTypes en lugar del string $returnType
        return new FunctionStmt($id, $params, $returnTypes, $block, $line, $col);
    }

    public function visitReturnInst($ctx)
    {
        $expressions = [];

        // Descenso explícito al nodo hijo que contiene la estructura real
        $returnStmtCtx = $ctx->returnStmt();

        if ($returnStmtCtx->expressionList() !== null) {
            foreach ($returnStmtCtx->expressionList()->expression() as $exprCtx) {
                $expressions[] = $this->visit($exprCtx);
            }
        }

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new \App\Interpreter\Instructions\ReturnStmt($expressions, $line, $col);
    }

    public function visitCallExpr($ctx)
    {
        // 1. BAJAR AL NODO HIJO
        // El contexto actual ($ctx) es 'expression', necesitamos obtener 'call'
        $callCtx = $ctx->call();

        // 2. Ahora sí obtenemos el ID y la lista desde el hijo
        $id = $callCtx->ID()->getText();

        $args = [];
        // OJO: expressionList también está dentro de callCtx, no en ctx
        if ($callCtx->expressionList() !== null) {
            foreach ($callCtx->expressionList()->expression() as $exprCtx) {
                $args[] = $this->visit($exprCtx);
            }
        }

        $line = $callCtx->start->getLine();
        $col = $callCtx->start->getCharPositionInLine();

        return new \App\Interpreter\Expressions\Call($id, $args, $line, $col);
    }

    public function visitCallInst($ctx)
    {
        // 1. BAJAR NIVELES: Instruction -> CallStmt -> Call
        // $ctx es CallInstContext
        // $ctx->callStmt() es CallStmtContext
        // $ctx->callStmt()->call() es CallContext
        $callNode = $ctx->callStmt()->call();

        // 2. Extraer datos (Igual que hicimos en las expresiones)
        $id = $callNode->ID()->getText();
        $args = [];

        if ($callNode->expressionList() !== null) {
            foreach ($callNode->expressionList()->expression() as $exprCtx) {
                $args[] = $this->visit($exprCtx);
            }
        }

        $line = $callNode->start->getLine();
        $col = $callNode->start->getCharPositionInLine();

        // 3. Crear la Expresión de Llamada
        $callExpr = new \App\Interpreter\Expressions\Call($id, $args, $line, $col);

        // 4. Retornar la Instrucción (CallStmt) que envuelve a la expresión
        return new \App\Interpreter\Instructions\CallStmt($callExpr, $line, $col);
    }

    public function visitArrayLiteralExpr($ctx)
    {
        $elements = [];
        if ($ctx->expressionList() !== null) {
            $exprCtxs = $ctx->expressionList()->expression();
            foreach ($exprCtxs as $exprCtx) {
                $elements[] = $this->visit($exprCtx);
            }
        }

        // Extracción estática del texto, NO evaluación dinámica
        $size = "";
        if ($ctx->expression() !== null) {
            $size = $ctx->expression()->getText();
        }
        $baseType = $ctx->type()->getText();
        
        $typeSignature = $size !== "" ? "[{$size}]{$baseType}" : "[]{$baseType}";

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new \App\Interpreter\Expressions\ArrayLiteral($elements, $typeSignature, $line, $col);
    }
  
    public function visitDereferenceExpr($ctx)
    {
        $ptrExpr = $this->visit($ctx->expression());
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new \App\Interpreter\Expressions\Dereference($ptrExpr, $line, $col);
    }

    public function visitAddressOfExpr($ctx)
    {
        $targetId = $ctx->expression()->getText();
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new \App\Interpreter\Expressions\AddressOf($targetId, $line, $col);
    }

    public function visitImplicitArrayLiteralExpr($ctx)
    {
        $elements = [];
        if ($ctx->expressionList() !== null) {
            foreach ($ctx->expressionList()->expression() as $exprCtx) {
                $elements[] = $this->visit($exprCtx);
            }
        }
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new \App\Interpreter\Expressions\ArrayLiteral($elements, 'array', $line, $col);
    }
    
    public function visitAssignPointerInst($ctx)
    {
        $ptrExpr = $this->visit($ctx->expression(0));
        $valExpr = $this->visit($ctx->expression(1));
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new \App\Interpreter\Instructions\AssignPointer($ptrExpr, $valExpr, $line, $col);
    }

    public function visitAccessArrayExpr($ctx)
    {
        // expression(0) es el arreglo, expression(1) es el índice
        $arrayExpr = $this->visit($ctx->expression(0));
        $indexExpr = $this->visit($ctx->expression(1));

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new AccessArray($arrayExpr, $indexExpr, $line, $col);
    }

    public function visitAssignArrayInst($ctx)
    {
        $id = $ctx->ID()->getText();
        
        // El runtime de PHP agrupa todo bajo expression()
        $expressions = $ctx->expression();
        
        // La última expresión del arreglo sintáctico siempre es el valor a asignar
        $valCtx = array_pop($expressions);
        $val = $this->visit($valCtx);
        
        // Las expresiones restantes son los índices (soporta N dimensiones)
        $indexes = [];
        foreach ($expressions as $exprCtx) {
            $indexes[] = $this->visit($exprCtx);
        }
        
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        
        return new \App\Interpreter\Instructions\AssignArray($id, $indexes, $val, $line, $col);
    }

    public function visitStructDeclInst($ctx)
    {
        $id = $ctx->ID()->getText();

        $fields = [];
        // Iterar sobre los campos definidos en la regla structField
        foreach ($ctx->structField() as $fieldCtx) {
            $fieldId = $fieldCtx->ID()->getText();
            $fieldType = $fieldCtx->type()->getText();
            $fields[$fieldId] = $fieldType;
        }

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new StructDecl($id, $fields, $line, $col);
    }

    public function visitInstantiateStructExpr($ctx)
    {
        $structId = $ctx->ID()->getText();

        $args = [];
        if ($ctx->expressionList() !== null) {
            foreach ($ctx->expressionList()->expression() as $exprCtx) {
                $args[] = $this->visit($exprCtx);
            }
        }

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new InstantiateStruct($structId, $args, $line, $col);
    }

    public function visitAccessStructExpr($ctx)
    {
        $leftExpr = $this->visit($ctx->expression());
        $property = $ctx->ID()->getText();

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new AccessStruct($leftExpr, $property, $line, $col);
    }

    public function visitAssignStructInst($ctx)
    {
        $idCtxArray = $ctx->ID();

        // El primer ID es la variable base (ej: 'persona' en persona.edad)
        $baseId = $idCtxArray[0]->getText();

        // Los siguientes IDs son la cadena de propiedades (ej: ['edad'])
        $properties = [];
        for ($i = 1; $i < count($idCtxArray); $i++) {
            $properties[] = $idCtxArray[$i]->getText();
        }

        $valueExpr = $this->visit($ctx->expression());

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new AssignStruct($baseId, $properties, $valueExpr, $line, $col);
    }

    public function visitConstDeclInst($ctx)
    {
        $id = $ctx->ID()->getText();
        $type = $ctx->type()->getText();
        $expression = $this->visit($ctx->expression());

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new ConstDecl($id, $type, $expression, $line, $col);
    }

    public function visitShortDeclInst($ctx) 
    {
        // Delega el contexto a la regla desacoplada
        return $this->visit($ctx->shortDecl());
    }

    public function visitShortDecl($ctx)
    {
        $ids = [];
        // Blindaje contra nodos huérfanos generados por errores de recuperación léxica
        if ($ctx->idList() !== null) {
            foreach ($ctx->idList()->ID() as $idNode) {
                $ids[] = $idNode->getText();
            }
        }

        $expressions = [];
        // Validación estricta de existencia del listado de expresiones
        if ($ctx->expressionList() !== null) {
            foreach ($ctx->expressionList()->expression() as $exprCtx) {
                $expressions[] = $this->visit($exprCtx);
            }
        }

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new ShortDecl($ids, $expressions, $line, $col);
    }


    public function visitBuiltinNowExpr($ctx)
    {
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new BuiltinNow($line, $col);
    }

    public function visitBuiltinTypeofExpr($ctx)
    {
        $expr = $this->visit($ctx->expression());
        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new BuiltinTypeof($expr, $line, $col);
    }

    public function visitBuiltinSubstrExpr($ctx)
    {
        $strExpr = $this->visit($ctx->expression(0));
        $startExpr = $this->visit($ctx->expression(1));
        $lengthExpr = $this->visit($ctx->expression(2));

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();
        return new BuiltinSubstr($strExpr, $startExpr, $lengthExpr, $line, $col);
    }

    public function visitSwitchInst($ctx)
    {
        return $this->visit($ctx->switchStmt());
    }

    public function visitSwitchStmt($ctx)
    {
        $matchExpr = $this->visit($ctx->expression());
        
        $cases = [];
        if ($ctx->caseBlock() !== null) {
            foreach ($ctx->caseBlock() as $caseCtx) {
                $cases[] = $this->visit($caseCtx);
            }
        }

        $defaultBlock = null;
        if ($ctx->defaultBlock() !== null) {
            $defaultBlock = $this->visit($ctx->defaultBlock());
        }

        $line = $ctx->start->getLine();
        $col = $ctx->start->getCharPositionInLine();

        return new \App\Interpreter\Instructions\SwitchStmt($matchExpr, $cases, $defaultBlock, $line, $col);
    }

    public function visitCaseBlock($ctx)
    {
        $expr = $this->visit($ctx->expression());
        $instructions = [];
        if ($ctx->instruction() !== null) {
            foreach ($ctx->instruction() as $instCtx) {
                $result = $this->visit($instCtx);
                if (is_array($result)) {
                    $instructions = array_merge($instructions, $result);
                } elseif ($result !== null) {
                    $instructions[] = $result;
                }
            }
        }
        return ['expr' => $expr, 'instructions' => $instructions];
    }

    public function visitDefaultBlock($ctx)
    {
        $instructions = [];
        if ($ctx->instruction() !== null) {
            foreach ($ctx->instruction() as $instCtx) {
                $result = $this->visit($instCtx);
                if (is_array($result)) {
                    $instructions = array_merge($instructions, $result);
                } elseif ($result !== null) {
                    $instructions[] = $result;
                }
            }
        }
        return $instructions;
    }

    
}
