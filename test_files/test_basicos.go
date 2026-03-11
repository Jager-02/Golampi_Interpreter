// ==========================================
// PRUEBA DE ESTADO: SECCIONES 1, 2 Y 4
// ==========================================

func main() {
    fmt.Println("=== SECCION 1: BASICAS ===");
    
    // 1.6 Declaracion multiple y 1.15 Operadores de asignacion
    var a, b int = 10, 20;
    a += 5;
    b -= 5;
    fmt.Println("Asignacion compuesta (a=15, b=15):", a, b);

    // 1.14 Restriccion de corto circuito
    // Si el corto circuito falla, el motor evaluara 10/0 y detonara un panic
    var cortoCircuito bool = true || (10 / 0 == 1);
    fmt.Println("Prueba de corto circuito superada:", cortoCircuito);


    fmt.Println("=== SECCION 4: FUNCIONES EMBEBIDAS ===");
    
    var cadena string = "Ingenieria";
    var arreglo [5]int;
    
    // 4.2 len()
    fmt.Println("Longitud de cadena (10):", len(cadena));
    fmt.Println("Longitud de arreglo (5):", len(arreglo));
    
    // 4.4 substr()
    fmt.Println("Subcadena (Ing):", substr(cadena, 0, 3));
    
    // 4.5 typeOf()
    fmt.Println("Tipo de dato (string):", typeOf(cadena));
    
    // 4.3 now()
    fmt.Println("Timestamp actual:", now());


    fmt.Println("=== SECCION 2: INTERMEDIAS ===");
    
    // 2.4 Switch / Case / Default
    var estado int = 2;
    switch estado {
        case 1:
            fmt.Println("Fallo de Switch: Entro a 1");
        case 2:
            fmt.Println("Switch: Entro a caso 2 (Correcto)");
        default:
            fmt.Println("Fallo de Switch: Entro a default");
    }

    // 2.6 For condicional y 2.8/2.9 Break/Continue
    fmt.Println("Prueba Break/Continue (Debe imprimir solo 1 y 3):");
    var i int = 0;
    for i < 5 {
        i++;
        if i == 2 {
            continue; // Salta el 2
        }
        if i == 4 {
            break;    // Aborta antes del 4 y 5
        }
        fmt.Println("Iteracion:", i);
    }

    // 2.7 For infinito
    var limite int = 0;
    fmt.Println("Prueba For Infinito:");
    for {
        limite++;
        if limite == 2 {
            fmt.Println("Escape exitoso del for infinito");
            break;
        }
    }
}