# Arquitectura y Documentación Técnica: Golampi Interpreter

Este documento describe la especificación formal y la arquitectura interna del intérprete Golampi, detallando las reglas de derivación sintáctica, la jerarquía de clases del Árbol de Sintaxis Abstracta (AST) y el ciclo de vida del entorno de ejecución.

## 1. Gramática Formal (EBNF)

La sintaxis del lenguaje Golampi está definida por la siguiente gramática libre de contexto, estructurada para un análisis descendente (Top-Down).

```ebnf
<program>       ::= <instruction>+ EOF
<instruction>   ::= <var_decl> | <const_decl> | <short_decl> | <struct_decl> | <func_decl> 
                  | <assignment> | <if_stmt> | <switch_stmt> | <for_stmt> | <transfer_stmt> 
                  | <print_stmt> | <return_stmt> | <call_stmt> | <block>

<var_decl>      ::= "var" <id_list> <type> ("=" <expr_list>)? ";"
<const_decl>    ::= "const" ID <type> "=" <expr> ";"
<short_decl>    ::= <id_list> ":=" <expr_list> ";"

<struct_decl>   ::= "type" ID "struct" "{" (<id_list> <type> ";")* "}"
<func_decl>     ::= "func" ID "(" <params>? ")" (<type> | "(" <type_list> ")")? <block>

<assignment>    ::= ID ("=" | "+=" | "-=" | "*=" | "/=") <expr> ";"
                  | ID ("++" | "--") ";"
                  | "*" <expr> "=" <expr> ";"
                  | ID ("[" <expr> "]")+ "=" <expr> ";"
                  | ID ("." ID)+ "=" <expr> ";"

<type>          ::= "int" | "float32" | "bool" | "string" | "rune" | ID | "[" <expr>? "]" <type>

<expr>          ::= <logical_or>
<logical_or>    ::= <logical_and> ("||" <logical_and>)*
<logical_and>   ::= <equality> ("&&" <equality>)*
<equality>      ::= <relational> (("==" | "!=") <relational>)*
<relational>    ::= <additive> (("<" | "<=" | ">" | ">=") <additive>)*
<additive>      ::= <multiplicative> (("+" | "-") <multiplicative>)*
<multiplicative>::= <unary> (("*" | "/" | "%") <unary>)*
<unary>         ::= ("!" | "-" | "&" | "*") <unary> | <primary>

<primary>       ::= ID | INT | FLOAT | STRING | RUNE | BOOL | "nil"
                  | "(" <expr> ")"
                  | <call>
                  | <expr> "[" <expr> "]"
                  | <expr> "." ID
                  | ID "{" <expr_list>? "}"
                  | "[" <expr>? "]" <type> "{" <expr_list>? "}"
```
```mermaid
classDiagram
    class Node {
        <<abstract>>
        +int line
        +int column
    }

    class Expression {
        <<abstract>>
        +interpret(Environment env) array
    }

    class Instruction {
        <<abstract>>
        +execute(Environment env) void
    }

    Node <|-- Expression
    Node <|-- Instruction

    Expression <|-- Arithmetic
    Expression <|-- Logical
    Expression <|-- AccessStruct
    Expression <|-- Call

    Instruction <|-- Assignment
    Instruction <|-- IfStmt
    Instruction <|-- ForStmt
    Instruction <|-- VarDeclaration

    class Environment {
        -array vars
        +Environment previous
        +saveVariable(id, value, type)
        +getVariable(id)
        +assignVariable(id, value)
    }

    Instruction ..> Environment : Mutates
    Expression ..> Environment : Reads
```

```mermaid
sequenceDiagram
    actor Usuario
    participant IDE as Frontend (JS)
    participant API as api.php
    participant LexParse as ANTLR4 (Lexer/Parser)
    participant Error as GolampiErrorListener
    participant Visitor as CompilerVisitor
    participant Mem as Environment (Memoria)

    Usuario->>IDE: Ejecutar Código
    IDE->>API: POST /api.php {code}
    
    API->>LexParse: InputStream(code)
    LexParse->>Error: syntaxError() [Si falla]
    
    alt Errores Léxicos/Sintácticos
        Error-->>API: array(errores)
        API-->>IDE: JSON {status: error, errores}
    else Análisis Exitoso
        LexParse-->>API: ParseTree (CST)
        API->>Visitor: visit(ParseTree)
        
        loop Recorrido Semántico (AST)
            Visitor->>Mem: execute() / interpret()
            alt Falla de Tipos o Memoria
                Mem->>SemanticErrorManager: addError()
            else Operación Válida
                Mem-->>Visitor: Mutación de Estado
            end
        end
        
        Visitor-->>API: Fin Ejecución
        API->>Mem: getSymbolTable()
        Mem-->>API: array(simbolos)
        API-->>IDE: JSON {status: success, output, symbols, errores}
    end
```