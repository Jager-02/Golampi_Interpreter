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
## 2. Diagrama de Clases: Árbol de Sintaxis Abstracta (AST)

El diagrama ilustra la arquitectura orientada a objetos del motor de Golampi, basada en los patrones de diseño *Interpreter* y *Visitor* para desacoplar el análisis gramatical de la lógica de ejecución. 

La jerarquía estructural se divide en dos ramas polimórficas estrictas derivadas de la clase base `Node`:
* **Expresiones (`Expression`):** Nodos puros encargados de evaluar operaciones (aritméticas, lógicas, de acceso) y retornar estructuras de datos tipadas (`['value' => x, 'type' => y]`). Por definición, no mutan el estado global.
* **Instrucciones (`Instruction`):** Nodos imperativos responsables de mutar la memoria, declarar estructuras y controlar el flujo de ejecución (`execute()`).

La memoria dinámica es inyectada como dependencia a través de la clase `Environment`, permitiendo la resolución de variables mediante *Scope Chaining*. Adicionalmente, la arquitectura aísla el manejo de fallos semánticos tratándolo como un *Cross-Cutting Concern* (incumbencia transversal) mediante el patrón Singleton (`SemanticErrorManager`), lo que previene la contaminación de los constructores en los más de 30 nodos del AST.

```mermaid
classDiagram
    %% Core Interfaces / Abstracts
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

    %% Expressions
    Expression <|-- Arithmetic
    Expression <|-- Relational
    Expression <|-- Logical
    Expression <|-- Literal
    Expression <|-- AccessVar
    Expression <|-- Call
    Expression <|-- AccessArray
    Expression <|-- ArrayLiteral
    Expression <|-- InstantiateStruct
    Expression <|-- AccessStruct
    Expression <|-- AddressOf
    Expression <|-- Dereference
    Expression <|-- BuiltinSubstr
    Expression <|-- BuiltinTypeof
    Expression <|-- BuiltinNow

    %% Instructions
    Instruction <|-- VarDeclaration
    Instruction <|-- ConstDecl
    Instruction <|-- ShortDecl
    Instruction <|-- StructDecl
    Instruction <|-- Assignment
    Instruction <|-- AssignArray
    Instruction <|-- AssignStruct
    Instruction <|-- AssignPointer
    Instruction <|-- IfStmt
    Instruction <|-- SwitchStmt
    Instruction <|-- ForStmt
    Instruction <|-- PrintStmt
    Instruction <|-- CallStmt
    Instruction <|-- ReturnStmt
    Instruction <|-- FunctionStmt
    Instruction <|-- Transfer

    %% Memory & Scope
    class Environment {
        -array vars
        +Environment previous
        +saveVariable(id, value, type)
        +saveConstant(id, value, type)
        +getVariable(id)
        +assignVariable(id, value)
        +getGlobal()
        +getDefiningEnvironment(id)
    }

    %% Error Handling (Cross-Cutting Concern)
    class SemanticErrorManager {
        <<Singleton>>
        -array errors
        -SemanticErrorManager instance
        +getInstance() SemanticErrorManager
        +addError(msg, line, col)
        +getErrors() array
        +clear()
    }

    %% Native Functions
    class NativeFunction {
        <<abstract>>
        +invoke(array args, Environment env) array
    }
    NativeFunction <|-- Length

    %% Relationships
    Instruction ..> Environment : Mutates
    Expression ..> Environment : Reads
    Instruction ..> SemanticErrorManager : Reports
    Expression ..> SemanticErrorManager : Reports
```

## 3. Flujo de Procesamiento y Gestión de Memoria

El ciclo de compilación sigue un flujo de *pipeline* estructurado. La evaluación del Árbol de Sintaxis Abstracta (AST) no es lineal; el motor implementa una estrategia de **ejecución de tres pasadas (Three-pass execution)** para garantizar el *hoisting* (elevación) de las declaraciones de funciones antes de inicializar la memoria global y ejecutar el punto de entrada. 

La Tabla de Símbolos (`Environment`) se gestiona dinámicamente mediante encadenamiento de punteros (Scope Chaining) para aislar la memoria local de la global. Los fallos semánticos son interceptados asíncronamente por un Singleton unificado para no corromper la respuesta JSON.

```mermaid
sequenceDiagram
    actor Usuario
    participant IDE as Frontend (JS)
    participant API as api.php
    participant LexParse as ANTLR4 (Lexer/Parser)
    participant Visitor as CompilerVisitor
    participant Mem as Environment (Memoria)
    participant SemErr as SemanticErrorManager

    Usuario->>IDE: Ejecutar Código
    IDE->>API: POST /api.php {code}
    
    API->>LexParse: InputStream(code)
    
    alt Errores Léxicos/Sintácticos
        LexParse->>API: Interceptado por GolampiErrorListener
        API-->>IDE: JSON {status: "error", errores}
    else Análisis Exitoso
        LexParse-->>API: ParseTree (CST)
        API->>Visitor: visit(ParseTree)
        Visitor-->>API: array Instruction[]
        
        note over API, Mem: Pasada 1: Hoisting
        loop Instrucciones AST
            API->>Mem: execute() (Solo instancias de FunctionStmt)
        end
        
        note over API, Mem: Pasada 2: Estado Global
        loop Instrucciones AST
            API->>Mem: execute() (Excepto FunctionStmt)
            alt Falla Semántica
                Mem->>SemErr: addError()
            end
        end
        
        note over API, Mem: Pasada 3: Punto de Entrada
        API->>Mem: Call('main')->interpret()
        
        API->>Mem: getSymbolTable() (Global + Local Main)
        Mem-->>API: array(simbolos)
        API-->>IDE: JSON {status: "success", output, symbols, ast, errores}
    end

```