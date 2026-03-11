# Manual de Usuario: Golampi Interpreter

Bienvenido a Golampi IDE, un entorno de desarrollo integrado diseñado para compilar, analizar y ejecutar código escrito en el lenguaje Golampi. Este manual te guiará a través de la instalación, el uso de la interfaz y la interpretación de los reportes generados.

---

## 1. Requisitos Previos e Instalación

Para ejecutar Golampi IDE en un entorno local, tu sistema debe cumplir con los siguientes requerimientos:
* **PHP 8.0 o superior** (Configurado en las variables de entorno).
* **Composer** (Gestor de dependencias de PHP).
* Un navegador web moderno (Chrome, Firefox, Edge).

### Pasos de despliegue:
1. Clona o descarga el repositorio en tu máquina local.
2. Abre una terminal en la carpeta raíz del proyecto.
3. Instala las dependencias del motor ejecutando: `composer install`
4. Levanta el servidor local de PHP ejecutando el siguiente comando:
   ```bash
   php -S localhost:8000
5. Abre tu navegador e ingresa a `http://localhost:8000/index.html`.

---

## 2. Descripción de la Interfaz
La interfaz de Golampi IDE está dividida en paneles funcionales para facilitar la trazabilidad del código.

![...](images/ide.png)

**Barra de Herramientas:** Controles principales para cargar archivos, limpiar el entorno, ejecutar el código y descargar reportes.

**Editor de Código:** Panel superior izquierdo. Permite la escritura y edición de código fuente Golampi.

**Visor del AST:** Panel superior derecho. Renderiza de forma gráfica el Árbol de Sintaxis Abstracta generado por el código. Soporta zoom y desplazamiento.

**Terminal de Salida:** Panel inferior izquierdo. Muestra las impresiones (fmt.Print, fmt.Println) y los pánicos o mensajes de aborto del motor.

**Tabla de Símbolos:** Panel inferior derecho. Muestra el estado de la memoria en tiempo real, indicando el ID, tipo, valor, ámbito y mutabilidad de cada variable o constante.

---

## 3. Operatoria Básica
### 3.1 Cargar y Editar Código
Puedes escribir código directamente en el editor o cargar un script existente:

![...](images/editor.png)

Haz clic en el botón `📁 Cargar Archivo`.

Selecciona un archivo con extensión .go desde tu sistema operativo.

El contenido se reflejará inmediatamente en el editor.

### 3.2 Ejecutar el Análisis
Una vez que el código esté en el editor:

Presiona el botón azul `▶ Ejecutar / Analizar` (o usa el atajo Ctrl + Enter).

El IDE enviará el código al motor backend.

Si el código es correcto, verás la salida en la terminal, el árbol en el panel del AST y las variables en la Tabla de Símbolos.

![...](images/example_code.png)

### 3.3 Limpiar el Entorno
Para iniciar una nueva prueba de cero, presiona el botón `🧹 Limpiar`. Esto purgará el editor, la consola, la memoria y el lienzo del AST.

---

## 4. Interpretación y Descarga de Reportes
Golampi IDE permite exportar auditorías del proceso de compilación, cruciales para la depuración estructurada. Para usar estas opciones, ejecuta tu código primero y luego utiliza los botones de la sección "Reportes:" en la barra superior.

![...](images/reports.png)

### 4.1 Reporte de Errores (⚠️ Errores)
Si tu código contiene fallas léxicas (caracteres no reconocidos), sintácticas (estructura gramatical errónea) o semánticas (ej. división por cero, variable no declarada), la ejecución se abortará.

Al hacer clic en `⚠️ Errores`, se descargará un archivo reporte_errores.txt.

![...](images/report_example.png)

**Interpretación:** El archivo contiene una tabla que detalla el `TIPO, LÍNEA, COLUMNA y DESCRIPCIÓN` exacta del fallo, permitiéndote ir directamente a la línea problemática en el editor.

### 4.2 Tabla de Símbolos (🧮 Símbolos)
Exporta el estado final de la memoria del programa.

Descarga un archivo `tabla_simbolos.txt`.

**Interpretación:** Útil para verificar si las variables globales y locales terminaron con los valores esperados tras la ejecución, y si las constantes (const) mantuvieron su estado inmutable.

### 4.3 Resultados de Consola (📄 Consola)
Exporta un archivo de texto plano con todo lo que se imprimió en la terminal de salida, útil para registrar la ejecución de pruebas.

### 4.4 Código del AST (🔗 AST)
Descarga la representación del Árbol de Sintaxis Abstracta en formato .dot (Graphviz). Puede ser utilizado en visores externos para un análisis más profundo de los nodos recorridos.