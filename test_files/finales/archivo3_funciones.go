// ====================================================
// ARCHIVO 3 - FUNCIONES Y FUNCIONES EMBEBIDAS
// Grading: Punto 3 (3.1 - 3.7) y Punto 4 (4.1 - 4.5)
// Cobertura: Funciones requeridas y funciones embebidas
// NOTA: Se omitio 3.3 (funciones por referencia) ya que los tipos
//       puntero (*int32, *[5]int32) no estan soportados en la gramatica.
// ====================================================

func main() {
	fmt.Println("=== INICIO DE CALIFICACION: FUNCIONES ===")

	fmt.Println("\n--- 3.1 IMPRIMIR ARBOL ---")
	imprimirArbol()

	fmt.Println("\n--- 3.2 CALCULAR VOLUMEN PIRAMIDE ---")
	fmt.Println("Volumen:", calcularVolumenPiramide(10.0, 15.0))

	fmt.Println("\n--- 3.4 DIVISION MULTIPLE RETORNO ---")
	cociente, residuo, valido := division(17, 5)
	if valido {
		fmt.Println("Cociente:", cociente, "Residuo:", residuo)
	}

	fmt.Println("\n--- 3.5 POTENCIA RECURSIVA ---")
	fmt.Println("2^8:", potencia(2, 8))

	fmt.Println("\n--- 3.6 EUCLIDES RECURSIVO ---")
	mcd, pasos := euclides(48, 18)
	fmt.Println("MCD:", mcd, "Pasos:", pasos)

	fmt.Println("\n--- 3.7 HOISTING ---")
	funcionDefinidaDespues()

	fmt.Println("\n--- 4.1 FMT.PRINTLN ---")
	fmt.Println("Impresion directa de texto")

	fmt.Println("\n--- 4.2 LEN ---")
	texto := "Golampi"
	fmt.Println("len(texto):", len(texto))
	arrLen := [4]int32{1, 2, 3, 4}
	fmt.Println("len(arrLen):", len(arrLen))

	fmt.Println("\n--- 4.3 NOW ---")
	fmt.Println("Fecha actual:", now())

	fmt.Println("\n--- 4.4 SUBSTR ---")
	fmt.Println("substr:", substr("Organizacion de Lenguajes", 0, 12))

	fmt.Println("\n--- 4.5 TYPEOF ---")
	fmt.Println("int32:", typeOf(42))
	fmt.Println("float32:", typeOf(3.14))
	fmt.Println("bool:", typeOf(true))
	fmt.Println("string:", typeOf("texto"))

	fmt.Println("\n=== FIN DE CALIFICACION: FUNCIONES ===")
}

func imprimirArbol() {
	fmt.Println("  *")
	fmt.Println(" ***")
	fmt.Println("*****")
}

func calcularVolumenPiramide(base float32, altura float32) float32 {
	return (base * base * altura) / 3.0
}

func division(a int32, b int32) (int32, int32, bool) {
	if b == 0 {
		return 0, 0, false
	}
	return a / b, a % b, true
}

func potencia(base int32, exponente int32) int32 {
	if exponente == 0 {
		return 1
	}
	return base * potencia(base, exponente-1)
}

func euclides(a int32, b int32) (int32, int32) {
	if b == 0 {
		return a, 1
	}
	resultado, pasos := euclides(b, a%b)
	return resultado, pasos + 1
}

func funcionDefinidaDespues() {
	fmt.Println("Funcion ejecutada por hoisting")
}
