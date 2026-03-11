// ==========================================
// PRUEBA DE ESTADO: ARREGLOS Y MATRICES (SECCIÓN 5)
// ==========================================

func main() {
    fmt.Println("=== Iniciando Pruebas de Arreglos ===");

    // 5.1 y 5.2 - Declaración de arreglos (1D)
    var arrVacio [3]int;
    var arrLleno [3]int = [3]int{10, 20, 30};

    // 5.3 - Modificación y Acceso
    arrVacio[0] = 5;
    arrVacio[1] = 15;
    arrVacio[2] = 25;
    fmt.Println("Arreglo 1D modificado:", arrVacio[0], arrVacio[1], arrVacio[2]);

    // 5.4 - Multidimensionales
    var matriz2x2 [2][2]int;
    var matrizIniciada [2][2]int = [2][2]int{
        [2]int{1, 2},
        [2]int{3, 4}
    };

    // 5.5 - Modificación Multidimensional
    matriz2x2[0][0] = 9;
    matriz2x2[1][1] = 99;
    fmt.Println("Matriz 2x2 acceso:", matriz2x2[0][0], matriz2x2[1][1]);
    fmt.Println("Matriz Iniciada:", matrizIniciada[0][0], matrizIniciada[1][1]);

    // 5.6 - Indice de Inestabilidad
    fmt.Println("--- Evaluando Indice de Inestabilidad ---");
    var inestabilidad int = indiceInestabilidad(matrizIniciada);
    fmt.Println("Indice calculado:", inestabilidad);

    // 5.7 - Regla de Cramer (Matriz 2x2 y Arreglo)
    var coeficientes [2][2]float32 = [2][2]float32{
        [2]float32{2.0, 1.0},
        [2]float32{1.0, -1.0}
    };
    var terminos [2]float32 = [2]float32{5.0, 1.0};
    fmt.Println("--- Evaluando Regla de Cramer (2x2) ---");
    reglaCramer(coeficientes, terminos);

    // 5.8 - Promedio de Capas (Cubo 2x2x2)
    var cubo [2][2][2]int;
    // Capa 0
    cubo[0][0][0] = 2; cubo[0][0][1] = 4;
    cubo[0][1][0] = 6; cubo[0][1][1] = 8;
    // Capa 1
    cubo[1][0][0] = 10; cubo[1][0][1] = 20;
    cubo[1][1][0] = 30; cubo[1][1][1] = 40;
    fmt.Println("--- Evaluando Promedio de Capas (Cubo) ---");
    promedioCapas(cubo);

    // 5.9 - Función Softmax (Retorno de Matriz)
    fmt.Println("--- Evaluando Pseudo-Softmax ---");
    var res [2][2]float32 = pseudoSoftmax(coeficientes);
    fmt.Println("Softmax [0][0]:", res[0][0]);
    fmt.Println("Softmax [1][1]:", res[1][1]);
}

// ---------------------------------------------------------
// FUNCIONES REQUERIDAS POR LA RÚBRICA (SECCIÓN 5.6 A 5.9)
// ---------------------------------------------------------

// 5.6 Función de Índice de Inestabilidad (Simulación con Diferencia Absoluta)
func indiceInestabilidad(m [2][2]int) int {
    var diff int = m[0][0] - m[0][1];
    if diff < 0 {
        diff = diff * -1;
    }
    return diff;
}

// 5.7 Regla de Cramer (Resuelve sistema de ecuaciones lineales 2x2)
func reglaCramer(matriz [2][2]float32, b [2]float32) {
    var detPrincipal float32 = (matriz[0][0] * matriz[1][1]) - (matriz[0][1] * matriz[1][0]);

    if detPrincipal == 0.0 {
        fmt.Println("El sistema no tiene solucion unica.");
        return;
    }

    var detX float32 = (b[0] * matriz[1][1]) - (matriz[0][1] * b[1]);
    var x float32 = detX / detPrincipal;

    var detY float32 = (matriz[0][0] * b[1]) - (b[0] * matriz[1][0]);
    var y float32 = detY / detPrincipal;

    fmt.Println("Solucion X:", x);
    fmt.Println("Solucion Y:", y);
}

// 5.8 Promedio de Capas en un Cubo 3D
func promedioCapas(cubo [2][2][2]int) {
    var sumaZ0 int = cubo[0][0][0] + cubo[0][0][1] + cubo[0][1][0] + cubo[0][1][1];
    var promZ0 int = sumaZ0 / 4;
    fmt.Println("Promedio Capa 0:", promZ0);

    var sumaZ1 int = cubo[1][0][0] + cubo[1][0][1] + cubo[1][1][0] + cubo[1][1][1];
    var promZ1 int = sumaZ1 / 4;
    fmt.Println("Promedio Capa 1:", promZ1);
}

// 5.9 Función Softmax (Normalización Lineal y Retorno de Estructura Completa)
func pseudoSoftmax(m [2][2]float32) [2][2]float32 {
    var suma float32 = m[0][0] + m[0][1] + m[1][0] + m[1][1];
    var resultado [2][2]float32;

    resultado[0][0] = m[0][0] / suma;
    resultado[0][1] = m[0][1] / suma;
    resultado[1][0] = m[1][0] / suma;
    resultado[1][1] = m[1][1] / suma;

    return resultado;
}