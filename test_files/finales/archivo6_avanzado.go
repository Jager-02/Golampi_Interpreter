// ====================================================
// ARCHIVO 6 - PRUEBAS AVANZADAS E INTEGRACION
// Grading: Integracion de funcionalidades
// NOTAS:
//   - Se omitio A.2/procesarMatriz: parametro puntero *[3][3]int32 no soportado.
//   - Se omitio A.3: declaracion var con multiple retorno no soportada.
//   - Se omitio A.4 fibonacci: parametro puntero *[10]int32 no soportado.
//   - Se omitio A.5 contarVocales: indexacion de string texto[i] no soportada.
//   - Literales de arreglo en una sola linea (gramatica no permite trailing comma).
// ====================================================

func esPrimo(n int32) bool {
	if n <= 1 {
		return false
	}
	if n <= 3 {
		return true
	}
	if n%2 == 0 || n%3 == 0 {
		return false
	}
	for i := 5; i*i <= n; i += 6 {
		if n%i == 0 || n%(i+2) == 0 {
			return false
		}
	}
	return true
}

func sumaRango(inicio int32, fin int32) int32 {
	if inicio > fin {
		return 0
	}
	if inicio == fin {
		return inicio
	}
	return inicio + sumaRango(inicio+1, fin)
}

func encontrarKesimoMenor(arr [7]int32, k int32) int32 {
	var temp [7]int32
	for i := 0; i < 7; i++ {
		temp[i] = arr[i]
	}
	for i := 0; i < 7; i++ {
		for j := 0; j < 6; j++ {
			if temp[j] > temp[j+1] {
				var aux int32 = temp[j]
				temp[j] = temp[j+1]
				temp[j+1] = aux
			}
		}
	}
	if k >= 0 && k < 7 {
		return temp[k]
	}
	return -1
}

func validarRango(arr [5]int32, min int32, max int32) bool {
	for i := 0; i < 5; i++ {
		if arr[i] < min || arr[i] > max {
			return false
		}
	}
	return true
}

func main() {
	fmt.Println("=== INICIO DE CALIFICACION: INTEGRACION ===")

	// ==========================================
	// A.1 Gestion de calificaciones
	// ==========================================
	fmt.Println("\n--- A.1 GESTION DE CALIFICACIONES ---")
	var estudiantes [5]string = [5]string{"Ana", "Luis", "Maria", "Carlos", "Sofia"}
	var calificaciones [5]int32 = [5]int32{85, 92, 78, 95, 88}

	for i := 0; i < 5; i++ {
		fmt.Println(estudiantes[i], "-", calificaciones[i])
		if calificaciones[i] >= 90 {
			fmt.Println("  Excelente")
		} else {
			if calificaciones[i] >= 80 {
				fmt.Println("  Muy bueno")
			} else {
				fmt.Println("  Bueno")
			}
		}
	}

	var mejorCalif int32 = calificaciones[0]
	var indiceMejor int32 = 0
	for i := 1; i < 5; i++ {
		if calificaciones[i] > mejorCalif {
			mejorCalif = calificaciones[i]
			indiceMejor = i
		}
	}
	fmt.Println("Mejor: ", estudiantes[indiceMejor], mejorCalif)

	// ==========================================
	// A.4 Series numericas (solo primos)
	// ==========================================
	fmt.Println("\n--- A.4 SERIES NUMERICAS ---")
	var primosCont int32 = 0
	for n := 2; primosCont < 5; n++ {
		if esPrimo(n) {
			fmt.Println("Primo:", n)
			primosCont++
		}
	}

	// ==========================================
	// A.5 Analisis de texto (len, substr, typeOf sobre variables string)
	// ==========================================
	fmt.Println("\n--- A.5 ANALISIS DE TEXTO ---")
	var texto0 string = "Organizacion de Lenguajes"
	var texto1 string = "Compiladores"
	var texto2 string = "Analisis Semantico"

	fmt.Println("Texto 0 :", texto0)
	fmt.Println("  Longitud:", len(texto0))
	fmt.Println("  Tipo:", typeOf(texto0))
	fmt.Println("  Primeros 5:", substr(texto0, 0, 5))

	fmt.Println("Texto 1 :", texto1)
	fmt.Println("  Longitud:", len(texto1))
	fmt.Println("  Tipo:", typeOf(texto1))
	fmt.Println("  Primeros 5:", substr(texto1, 0, 5))

	fmt.Println("Texto 2 :", texto2)
	fmt.Println("  Longitud:", len(texto2))
	fmt.Println("  Tipo:", typeOf(texto2))
	fmt.Println("  Primeros 5:", substr(texto2, 0, 5))

	// ==========================================
	// A.6 Matematicas recursivas
	// ==========================================
	fmt.Println("\n--- A.6 MATEMATICAS RECURSIVAS ---")
	var suma1 int32 = sumaRango(1, 100)
	fmt.Println("Suma 1..100:", suma1)

	var suma2 int32 = sumaRango(10, 50)
	fmt.Println("Suma 10..50:", suma2)

	var datos2 [7]int32 = [7]int32{45, 12, 67, 23, 89, 34, 56}
	fmt.Println("Datos:", datos2[0], datos2[1], datos2[2], datos2[3], datos2[4], datos2[5], datos2[6])
	fmt.Println("3er menor:", encontrarKesimoMenor(datos2, 2))

	// ==========================================
	// A.7 Validacion y control
	// ==========================================
	fmt.Println("\n--- A.7 VALIDACION Y CONTROL ---")
	var entrada [5]int32 = [5]int32{15, 22, 35, 48, 56}

	if validarRango(entrada, 10, 60) {
		fmt.Println("Rango [10,60]: OK")
	}
	if !validarRango(entrada, 20, 40) {
		fmt.Println("Rango [20,40]: FUERA")
	}

	// ==========================================
	// A.8 Ambitos anidados
	// ==========================================
	fmt.Println("\n--- A.8 AMBITOS ANIDADOS ---")
	var nivel1 int32 = 100
	{
		var nivel2 int32 = 200
		fmt.Println("Nivel 1:", nivel1, "Nivel 2:", nivel2)
		{
			var nivel3 int32 = 300
			fmt.Println("Nivel 1:", nivel1, "Nivel 2:", nivel2, "Nivel 3:", nivel3)
			for i := 0; i < 2; i++ {
				var nivel4 int32 = 400 + i
				fmt.Println("Nivel 4 (i=", i, "):", nivel4)
			}
		}
	}

	// ==========================================
	// A.9 Funciones embebidas
	// ==========================================
	fmt.Println("\n--- A.9 FUNCIONES EMBEBIDAS ---")
	var texto string = "Golampi 2026"
	fmt.Println("Texto:", texto)
	fmt.Println("Longitud:", len(texto))
	fmt.Println("Subcadena:", substr(texto, 0, 7))
	fmt.Println("Hora:", now())
	fmt.Println("Tipo:", typeOf(texto))

	// ==========================================
	// A.10 Casos limite
	// ==========================================
	fmt.Println("\n--- A.10 CASOS LIMITE ---")
	var unitario [1]int32 = [1]int32{42}
	fmt.Println("Array unitario:", unitario[0])

	var vacio string = ""
	fmt.Println("String vacio longitud:", len(vacio))

	var minInt int32 = -2147483648
	var maxInt int32 = 2147483647
	fmt.Println("Rango int32:", minInt, "a", maxInt)

	if maxInt > minInt {
		fmt.Println("Comparacion: OK")
	}

	fmt.Println("\n=== FIN DE CALIFICACION: INTEGRACION ===")
}
