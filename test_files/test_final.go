// ==========================================
// PRUEBA DE ESTADO: FUNCIONES Y HOISTING
// ==========================================

// 3.6 y 3.7 - Función main() y Hoisting
// Llamamos a funciones que aún no han sido declaradas físicamente en el archivo.
func main() {
    fmt.Println("=== Iniciando Pruebas de Funciones ===");

    // 3.1 Función no recursiva sin parámetros
    imprimirArbol();

    // 3.2 Función con parámetros no recursiva
    var base float32 = 5.0;
    var altura float32 = 12.0;
    var volumen float32 = calcularVolumenPiramide(base, altura);
    fmt.Println("Volumen de la piramide:", volumen);

    // 3.3 Funciones por referencia
    var x int = 10;
    var y int = 99;
    fmt.Println("Antes del intercambio: x =", x, ", y =", y);
    intercambioValores(&x, &y);
    fmt.Println("Despues del intercambio: x =", x, ", y =", y);

    // 3.4 Función no recursiva múltiple retorno
    cociente, residuo := division(25, 4);
    fmt.Println("Division de 25/4 -> Cociente:", cociente, "Residuo:", residuo);

    // 3.5 Función recursiva con múltiple retorno
    mcd, pasos := algoritmoEuclides(48, 18, 1);
    fmt.Println("MCD de 48 y 18 es:", mcd, "(calculado en", pasos, "pasos)");
}

// ------------------------------------------
// DEFINICIÓN DE FUNCIONES (Sometidas a Hoisting)
// ------------------------------------------

// 3.1 Función no recursiva sin parámetros
func imprimirArbol() {
    fmt.Println("  * ");
    fmt.Println(" *** ");
    fmt.Println("*****");
}

// 3.2 Función con parámetros no recursiva
func calcularVolumenPiramide(base float32, altura float32) float32 {
    // Retorna (base * altura) / 3
    var areaBase float32 = base * base; // Asumiendo base cuadrada para el ejemplo
    return (areaBase * altura) / 3.0;
}

// 3.3 Funciones por referencia
func intercambioValores(a *int, b *int) {
    var temp int = *a;
    *a = *b;
    *b = temp;
}

// 3.4 Función no recursiva múltiple retorno
func division(a int, b int) (int, int) {
    var c int = a / b;
    var r int = a % b;
    return c, r;
}

// 3.4 (b) Función recursiva con un retorno
func potencia(base int, exp int) int {
    if exp == 0 {
        return 1;
    }
    return base * potencia(base, exp - 1);
}

// 3.5 Función recursiva con múltiple retorno
func algoritmoEuclides(a int, b int, paso int) (int, int) {
    if b == 0 {
        return a, paso;
    }
    resMCD, resPasos := algoritmoEuclides(b, a % b, paso + 1);
    return resMCD, resPasos;
}