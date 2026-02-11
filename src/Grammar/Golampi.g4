grammar Golampi;

/* --- PARSER (Sintaxis) --- */

start : instruction+ EOF;

instruction
    : varDeclaration    # VarDeclInst
    | assignment        # AssignInst
    | printStmt         # PrintInst
    | ifStmt            # IfInst
    | forStmt           # ForInst
    | transferStmt      # TransferInst
    | block             # BlockInst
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

idList : ID (COMMA ID)* ;
expressionList : expression (COMMA expression)* ;

type
    : KW_INT | KW_FLOAT | KW_BOOL | KW_STRING | KW_RUNE ;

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

PLUS : '+'; MINUS: '-'; MUL: '*'; DIV: '/'; MOD: '%';
EQ: '=='; NEQ: '!='; GT: '>'; LT: '<'; GTE: '>='; LTE: '<=';
AND: '&&'; OR: '||'; NOT: '!'; ASSIGN: '=';

LPAREN: '('; RPAREN: ')'; LBRACE: '{'; RBRACE: '}';
COMMA: ','; SEMI: ';'; COLON: ':';

BOOL_LITERAL   : 'true' | 'false';
INT_LITERAL    : [0-9]+;
FLOAT_LITERAL  : [0-9]+ '.' [0-9]+;
STRING_LITERAL : '"' .*? '"';
ID             : [a-zA-Z_] [a-zA-Z0-9_]*;

WS      : [ \t\r\n]+ -> skip;
COMMENT : '//' ~[\r\n]* -> skip;
BLOCK_COMMENT : '/*' .*? '*/' -> skip;