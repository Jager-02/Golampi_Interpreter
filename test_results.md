# Resultados de Pruebas - Golampi Interpreter
> Fecha: 2026-04-17 | Archivos probados con `test_parser.php`

---

## Resumen General

| Archivo | Descripción | Estado |
|---------|-------------|--------|
| archivo1_basico.go | Funcionalidades básicas (1.1–1.15) | ⚠️ Parcial |
| archivo2_intermedio.go | Estructuras de control (2.2–2.9) | ✅ Completo |
| archivo3_funciones.go | Funciones y embebidas (3.1–4.5) | ⚠️ Parcial |
| archivo4_arreglos1d.go | Arreglos 1D y 2D (5.1–5.5) | ✅ Completo |
| archivo5_arreglos_ndim.go | Arreglos N-D (5.6–5.9) | ⚠️ Parcial |
| archivo6_avanzado.go | Integración (A.1–A.10) | ⚠️ Parcial |

---

## Archivo 1 — Funcionalidades Básicas

| # | Instrucción | Estado | Notas |
|---|-------------|--------|-------|
| 1.1 | Declaración larga de variables | ✅ | Runes se imprimen como valor ASCII (ej: `71` para `'G'`) — comportamiento esperado |
| 1.2 | Asignación de variables | ✅ | |
| 1.3 | Formato de identificadores (case sensitive) | ✅ | |
| 1.4 | Declaración corta (`:=`) | ✅ | |
| 1.5 | Declaración larga sin inicializar | ✅ | Valores por defecto correctos: `0 0 false 0 ""` |
| 1.6 | Declaración múltiple | ✅ | |
| 1.7 | Declaración de constantes | ❌ | `const MAX int32 = 1000` falla con: *"La constante 'MAX' espera tipo 'int32', se recibió 'int'"*. El literal entero `1000` se infiere como `int` y no se coerciona a `int32`. Solo `PI float32` funciona. |
| 1.8 | Manejo de nil | ✅ | `<nil>` se imprime correctamente en ambos casos |
| 1.9 | Comentarios de una línea (`//`) | ✅ | |
| 1.10 | Comentarios multilínea (`/* */`) | ✅ | |
| 1.11 | Operaciones aritméticas | ✅ | `+`, `-`, `*`, `/`, `%` |
| 1.12 | Operaciones relacionales | ✅ | `==`, `!=`, `<`, `>` |
| 1.13 | Operaciones lógicas | ✅ | `&&`, `\|\|`, `!` |
| 1.14 | Corto circuito | ✅ | No evalúa el lado derecho cuando ya se conoce el resultado |
| 1.15 | Operadores de asignación compuesta | ✅ | `+=`, `-=`, `*=`, `/=` |

---

## Archivo 2 — Estructuras de Control

| # | Instrucción | Estado | Notas |
|---|-------------|--------|-------|
| 2.2 | `if` | ✅ | |
| 2.3 | `if-else` / `else if` | ✅ | |
| 2.4 | `switch / case / default` | ✅ | |
| 2.5 | `for` clásico (`init; cond; post`) | ✅ | |
| 2.6 | `for` condicional (tipo `while`) | ✅ | |
| 2.7 | `for` infinito | ✅ | |
| 2.8 | `break` | ✅ | |
| 2.9 | `continue` | ✅ | |

---

## Archivo 3 — Funciones y Funciones Embebidas

| # | Instrucción | Estado | Notas |
|---|-------------|--------|-------|
| 3.1 | Función sin parámetros | ✅ | |
| 3.2 | Función con parámetros | ✅ | |
| 3.3 | Funciones por referencia (`*`) | ✅ | Intercambio y ordenamiento por referencia correctos |
| 3.4 | Función con múltiple retorno | ✅ | |
| 3.5 | Función recursiva | ✅ | |
| 3.6 | Función recursiva con múltiple retorno | ✅ | |
| 3.7 | Hoisting de funciones | ✅ | |
| 4.1 | `fmt.Println()` | ✅ | |
| 4.2 | `len()` | ✅ | Para strings y arreglos |
| 4.3 | `now()` | ✅ | Retorna la fecha/hora actual del sistema |
| 4.4 | `substr()` | ✅ | |
| 4.5 | `typeOf()` | ❌ | Retorna tipos PHP internos en vez de tipos Golampi: `int` en lugar de `int32`, `float64` en lugar de `float32`. Los tipos `bool` y `string` sí son correctos. |

---

## Archivo 4 — Arreglos 1D y Multidimensional Básico

| # | Instrucción | Estado | Notas |
|---|-------------|--------|-------|
| 5.1 | Declaración 1D inicializada y no inicializada | ✅ | |
| 5.2 | Arreglos de todos los tipos estáticos | ✅ | |
| 5.3 | Acceso y modificación de elementos 1D | ✅ | `len()` también funciona |
| 5.4 | Declaración multidimensional `[2][2]` | ✅ | |
| 5.5 | Acceso y modificación multidimensional | ✅ | |

---

## Archivo 5 — Arreglos N-Dimensionales

| # | Instrucción | Estado | Notas |
|---|-------------|--------|-------|
| 5.6 | Función con matriz como parámetro (indiceInestabilidad) | ✅ | |
| 5.7 | Función con matriz + arreglo (reglaCramer) | ✅ | |
| 5.8 | Función que retorna matriz `[2][2]float32` (promedioCapas) | ❌ | El retorno de una función que devuelve una matriz 2D no se puede asignar ni usar como arreglo. Error: *"La variable 'promedios' no existe en línea 0"*. El problema es que el valor retornado por la función no se almacena correctamente en la variable. |
| 5.9 | Función softmax (retorno de matriz `[2][3]float32`) | ⚠️ | Funciona lógicamente pero con diferencia de precisión: retorna `0.083333333333333` (float64 PHP) en vez de `0.083333336` (float32). |

---

## Archivo 6 — Integración (Avanzado)

| # | Instrucción | Estado | Notas |
|---|-------------|--------|-------|
| A.1 | Gestión de calificaciones (arreglos + if-else + loop) | ✅ | |
| A.2 | Análisis matricial (función por referencia `*[3][3]`) | ✅ | |
| A.3 | Búsqueda matricial con múltiple retorno | ❌ | `var fila, col, encon = buscarEnMatriz(...)` falla con: *"Desajuste en la cantidad de variables y valores"*. La declaración múltiple con `var` no acepta valores de funciones con múltiple retorno. Nota: con `:=` (declaración corta) sí funciona. |
| A.4 | Series numéricas (primos + fibonacci) | ✅ | |
| A.5 | Análisis de texto con arreglo de strings | ❌ | Al acceder a `textos[i]` (array `[3]string`) dentro de un loop con índice variable, el tipo del elemento se infiere como `any` en vez de `string`. Esto hace que `len()`, `contarVocales()` y `substr()` fallen. |
| A.6 | Matemáticas recursivas | ✅ | `sumaRango` y `encontrarKesimoMenor` correctos |
| A.7 | Validación y control con función booleana | ✅ | |
| A.8 | Ámbitos anidados (bloques `{}`) | ✅ | |
| A.9 | Funciones embebidas combinadas | ✅ | |
| A.10 | Casos límite (array unitario, string vacío, rango int32) | ✅ | |

---

## Resumen de Fallos

| ID | Descripción del Fallo |
|----|----------------------|
| F1 | **Constantes con tipo explícito int32**: `const X int32 = <literal>` falla porque los literales enteros se infieren como `int`, no como `int32`. |
| F2 | **`typeOf()` con números**: Retorna `int` y `float64` (tipos PHP) en vez de `int32` y `float32` (tipos Golampi). |
| F3 | **Retorno de matrices desde funciones**: Una función que retorna `[N][M]tipo` no puede asignarse correctamente a una variable — la variable queda como no existente al usarla. |
| F4 | **Declaración `var` con múltiple retorno**: `var a, b, c = funcionConMultiRetorno()` no está soportado. Solo funciona con `:=`. |
| F5 | **Tipo de elementos de arreglo con índice variable**: Al acceder `arr[i]` donde `i` es variable de loop, el tipo del elemento se pierde y queda como `any`, rompiendo `len()`, `substr()` y funciones que dependen del tipo. |

---

## Instrucciones que Funcionan Correctamente

- Variables: declaración larga, corta, múltiple, sin inicializar, con tipos (int32, float32, bool, rune, string)
- Constantes float32
- Asignación y operadores compuestos (`+=`, `-=`, `*=`, `/=`)
- Operadores aritméticos, relacionales y lógicos
- Corto circuito (`&&`, `||`)
- Nil (impresión y comparación)
- Comentarios (línea y bloque)
- `if`, `if-else`, `else-if`
- `switch / case / default`
- `for` clásico, condicional e infinito
- `break`, `continue`
- Funciones sin parámetros, con parámetros, por referencia (`*`)
- Funciones con múltiple retorno (con `:=`)
- Recursividad (simple y múltiple retorno)
- Hoisting de funciones
- `fmt.Println()`, `len()`, `now()`, `substr()`
- Arreglos 1D y 2D: declaración, acceso, modificación
- Arreglos de todos los tipos primitivos
- Matrices como parámetros de función
- Regla de Cramer, índice de inestabilidad
- Ámbitos anidados con bloques `{}`
- `typeOf()` para `bool` y `string`
