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
    | MUL expression ASSIGN expression SEMI? # AssignPointerInst
    | ID (LBRACKET indexes+=expression RBRACKET)+ ASSIGN val=expression SEMI? # AssignArrayInst
    | KW_TYPE ID KW_STRUCT LBRACE structField* RBRACE           # StructDeclInst
    | ID (DOT ID)+ ASSIGN expression SEMI?                      # AssignStructInst
    | printStmt         # PrintInst
    | ifStmt            # IfInst
    | forStmt           # ForInst
    | transferStmt      # TransferInst
    | funcDeclaration   # FuncDeclInst
    | returnStmt        # ReturnInst
    | callStmt          # CallInst
    | block             # BlockInst
    | KW_CONST ID type ASSIGN expression SEMI?          # ConstDeclInst
    | idList DECL_SHORT expressionList SEMI?            # ShortDeclInst
    ;

block : LBRACE instruction* RBRACE;

varDeclaration 
    : KW_VAR idList type (ASSIGN expressionList)? SEMI? 
    ;

printStmt
    : (KW_PRINT | KW_PRINTLN) LPAREN expressionList? RPAREN SEMI?
    ;

assignment
    : ID ASSIGN expression SEMI?
    ;

ifStmt
    : KW_IF expression block (KW_ELSE block)?
    ;

forStmt
    : KW_FOR assignment expression SEMI assignment block
    ;

transferStmt
    : (KW_BREAK | KW_CONTINUE) SEMI
    ;

typeList
    : type (COMMA type)*
    ;

funcDeclaration
    : KW_FUNC ID LPAREN params? RPAREN typeList? block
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
    : KW_RETURN expressionList? SEMI
    ;

callStmt
    : call SEMI?
    ;

idList : ID (COMMA ID)* ;
expressionList : expression (COMMA expression)* ;

type
    : KW_INT | KW_FLOAT | KW_BOOL | KW_STRING | KW_RUNE | KW_ARRAY | ID ;

expression
    : LPAREN expression RPAREN                    # ExprParen
    | MINUS expression                            # ExprUnary
    | NOT expression                              # ExprUnary
    | expression (MUL | DIV | MOD) expression     # ExprArithmetic
    | expression (PLUS | MINUS) expression        # ExprArithmetic
    | expression (GT | LT | GTE | LTE) expression # ExprRelational
    | expression (EQ | NEQ) expression            # ExprRelational
    | expression AND expression                   # ExprLogical
    | expression OR expression                    # ExprLogical
    | call                                        # CallExpr
    | expression LBRACKET expression RBRACKET     # AccessArrayExpr
    | expression DOT ID                           # AccessStructExpr
    | AMPERSAND expression                        # AddressOfExpr
    | MUL expression                              # DereferenceExpr
    | MINUS expression                            # ExprUnaryMinus
    | NOT expression                              # ExprNot
    | expression (MUL | DIV | MOD) expression     # ExprArithmetic
    | ID LBRACE expressionList? RBRACE            # InstantiateStructExpr
    | LBRACKET expressionList? RBRACKET           # ArrayLiteralExpr
    | KW_NOW LPAREN RPAREN                                                  # BuiltinNowExpr
    | KW_SUBSTR LPAREN expression COMMA expression COMMA expression RPAREN  # BuiltinSubstrExpr
    | KW_TYPEOF LPAREN expression RPAREN                                    # BuiltinTypeofExpr
    | atom                                        # ExprAtom
    ;

atom
    : INT_LITERAL | FLOAT_LITERAL | STRING_LITERAL | BOOL_LITERAL | ID ;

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
KW_TYPEOF   : 'typeof';
DECL_SHORT  : ':=';
DOT         : '.';
AMPERSAND   : '&';

PLUS : '+'; MINUS: '-'; MUL: '*'; DIV: '/'; MOD: '%';
EQ: '=='; NEQ: '!='; GT: '>'; LT: '<'; GTE: '>='; LTE: '<=';
AND: '&&'; OR: '||'; NOT: '!'; ASSIGN: '=';

LPAREN: '('; RPAREN: ')'; LBRACE: '{'; RBRACE: '}';
COMMA: ','; SEMI: ';'; COLON: ':'; LBRACKET: '['; RBRACKET: ']';

BOOL_LITERAL   : 'true' | 'false';
INT_LITERAL    : [0-9]+;
FLOAT_LITERAL  : [0-9]+ '.' [0-9]+;
STRING_LITERAL : '"' .*? '"';
ID             : [a-zA-Z_] [a-zA-Z0-9_]*;

WS      : [ \t\r\n]+ -> skip;
COMMENT : '//' ~[\r\n]* -> skip;
BLOCK_COMMENT : '/*' .*? '*/' -> skip;