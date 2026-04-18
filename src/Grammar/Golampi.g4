grammar Golampi;

/* --- PARSER (Sintaxis) --- */

start 
    : instruction+ EOF
    ;

structField
    : ID type SEMI?
    ;

instruction
    : varDeclaration    # VarDeclInst
    | assignment        # AssignInst
    | ID (INC | DEC) SEMI? # IncDecInst
    | MUL expression ASSIGN expression SEMI? # AssignPointerInst
    | ID (LBRACKET indexes+=expression RBRACKET)+ ASSIGN val=expression SEMI? # AssignArrayInst
    | KW_TYPE ID KW_STRUCT LBRACE structField* RBRACE           # StructDeclInst
    | ID (DOT ID)+ ASSIGN expression SEMI?                      # AssignStructInst
    | printStmt         # PrintInst
    | ifStmt            # IfInst
    | switchStmt        # SwitchInst
    | forStmt           # ForInst
    | transferStmt      # TransferInst
    | funcDeclaration   # FuncDeclInst
    | returnStmt        # ReturnInst
    | callStmt          # CallInst
    | block             # BlockInst
    | KW_CONST ID type ASSIGN expression SEMI?          # ConstDeclInst
    | shortDecl SEMI?                                   # ShortDeclInst
    | repeatStmt                                        # repeatInst
    ;

block : LBRACE instruction* RBRACE;

varDeclaration 
    : KW_VAR idList type (ASSIGN expressionList)? SEMI? 
    ;

shortDecl 
    : idList DECL_SHORT expressionList 
    ;

printStmt
    : (KW_PRINT | KW_PRINTLN) LPAREN expressionList? RPAREN SEMI?
    ;

assignment
    : ID (ASSIGN | ADD_ASSIGN | SUB_ASSIGN | MUL_ASSIGN | DIV_ASSIGN) expression SEMI?
    ;

ifStmt
    : KW_IF expression block (KW_ELSE block)?
    ;

forStmt
    : KW_FOR block                                                               # ForInfinite
    | KW_FOR expression block                                                    # ForWhile
    | KW_FOR init=forInit SEMI expression SEMI update=forUpdate block            # ForClassic
    ;

repeatStmt
    : KW_REPEAT expression block
    ;

forInit: assignment | shortDecl ;
forUpdate: assignment | ID (INC|DEC) ;

switchStmt
    : KW_SWITCH expression LBRACE caseBlock* defaultBlock? RBRACE
    ;

caseBlock
    : KW_CASE expression COLON instruction*
    ;

defaultBlock
    : KW_DEFAULT COLON instruction*
    ;

transferStmt
    : (KW_BREAK | KW_CONTINUE) SEMI
    ;

typeList
    : type (COMMA type)*
    ;

funcDeclaration
    : KW_FUNC ID LPAREN params? RPAREN (type | LPAREN typeList RPAREN)? block
    ;

params
    : param (COMMA param)*
    ;

param
    : ID type
    ;

call
    : ID LPAREN expressionList? RPAREN
    ;

returnStmt
    : KW_RETURN expressionList? SEMI?
    ;

callStmt
    : call SEMI?
    ;

idList : ID (COMMA ID)* ;
expressionList : expression (COMMA expression)* ;

type
    : KW_INT | KW_FLOAT | KW_BOOL | KW_STRING | KW_RUNE | ID 
    | LBRACKET expression? RBRACKET type
    ;

expression
    // 1. Accesos (Máxima Prioridad - Left Recursive)
    : expression LBRACKET expression RBRACKET     # AccessArrayExpr
    | expression DOT ID                           # AccessStructExpr

    // 2. Unarios y Punteros
    | AMPERSAND expression                        # AddressOfExpr
    | MUL expression                              # DereferenceExpr
    | MINUS expression                            # ExprUnary
    | NOT expression                              # ExprUnary

    // 3. Aritmética
    | expression (MUL | DIV | MOD) expression     # ExprArithmetic
    | expression (PLUS | MINUS) expression        # ExprArithmetic

    // 4. Relacionales
    | expression (GT | LT | GTE | LTE) expression # ExprRelational
    | expression (EQ | NEQ) expression            # ExprRelational
    | expression KW_IN LBRACKET expression DOTDOT expression RBRACKET #ExprRangeIn
    | expression KW_NOT KW_IN LBRACKET expression DOTDOT expression RBRACKET #ExpreRangeNotIn

    // 5. Lógicos (Menor Prioridad)
    | expression AND expression                   # ExprLogical
    | expression OR expression                    # ExprLogical

    // 6. Agrupación, Llamadas, Literales y Átomos (No recursivos por la izquierda)
    | LPAREN expression RPAREN                    # ExprParen
    | call                                        # CallExpr
    | ID LBRACE expressionList? RBRACE            # InstantiateStructExpr
    | LBRACKET expression? RBRACKET type LBRACE expressionList? RBRACE # ArrayLiteralExpr
    | LBRACE expressionList? RBRACE               # ImplicitArrayLiteralExpr
    | KW_NOW LPAREN RPAREN                        # BuiltinNowExpr
    | KW_SUBSTR LPAREN expression COMMA expression COMMA expression RPAREN  # BuiltinSubstrExpr
    | KW_TYPEOF LPAREN expression RPAREN          # BuiltinTypeofExpr
    | atom                                        # ExprAtom
    ;

atom
    : INT_LITERAL | FLOAT_LITERAL | STRING_LITERAL | BOOL_LITERAL | RUNE_LITERAL | KW_NIL | ID ;

/* --- LEXER (Tokens) --- */

KW_VAR      : 'var';
KW_INT      : 'int' | 'int32';
KW_FLOAT    : 'float32';
KW_BOOL     : 'bool';
KW_STRING   : 'string';
KW_RUNE     : 'rune';
KW_PRINT    : 'fmt.Print';
KW_PRINTLN  : 'fmt.Println';
KW_IF       : 'if';
KW_ELSE     : 'else';
KW_FOR      : 'for';
KW_BREAK    : 'break';
KW_CONTINUE : 'continue';
KW_FUNC     : 'func';
KW_RETURN   : 'return';
KW_ARRAY    : 'array';
KW_STRUCT   : 'struct';
KW_TYPE     : 'type';
KW_CONST    : 'const';
KW_NOW      : 'now';
KW_SUBSTR   : 'substr';
KW_TYPEOF   : 'typeOf' | 'typeof';
KW_REPEAT   : 'repeat';
DECL_SHORT  : ':=';
DOTDOT      : '..';
DOT         : '.';
AMPERSAND   : '&';
KW_SWITCH   : 'switch';
KW_CASE     : 'case';
KW_DEFAULT  : 'default';
ADD_ASSIGN  : '+=';
SUB_ASSIGN  : '-=';
MUL_ASSIGN  : '*=';
DIV_ASSIGN  : '/=';
KW_NIL      : 'nil';
KW_IN       : 'in';
KW_NOT      : 'not';
INC         : '++';
DEC         : '--';

PLUS : '+'; MINUS: '-'; MUL: '*'; DIV: '/'; MOD: '%';
EQ: '=='; NEQ: '!='; GT: '>';
LT: '<'; GTE: '>='; LTE: '<=';
AND: '&&'; OR: '||'; NOT: '!'; ASSIGN: '=';

LPAREN: '('; RPAREN: ')'; LBRACE: '{';
RBRACE: '}';
COMMA: ','; SEMI: ';'; COLON: ':'; LBRACKET: '['; RBRACKET: ']';

BOOL_LITERAL   : 'true' | 'false';
INT_LITERAL    : [0-9]+;
FLOAT_LITERAL  : [0-9]+ '.' [0-9]+;
STRING_LITERAL : '"' .*? '"';
RUNE_LITERAL   : '\'' ~['\r\n\\] '\'' ;
ID             : [a-zA-Z_] [a-zA-Z0-9_]*;
WS             : [ \t\r\n]+ -> skip;
COMMENT        : '//' ~[\r\n]* -> skip;
BLOCK_COMMENT  : '/*' .*? '*/' -> skip;