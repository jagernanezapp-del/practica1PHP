<!--------------------- EJERCICIO 1 -- CARACTERISTICAS -------------------->

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Características de PHP</title>
    </head>
    <body>

        <h1><?php echo "PHP es"; ?></h1>
        <ol>
            <li>Un lenguaje de programación.</li>
            <li>Opera del lado del servidor.</li>
            <li>Es un lenguaje interpretado.</li>
            <li>Utilizado para crear aplicaciones web dinámicas.</li>
        </ol>

    <!-------------------- EJERCICIO 2 -------------------->
        <?php
            // Dos líneas usando echo con h2 y h3
            echo"<h2>PHP es un lenguaje de programación muy popular.</h2>";
            echo"<h3>Fue diseñado especialmente para desarrollo web.</h3>";
        ?>

        <!-- Breve descripción antes de la lista -->
        <p>
            PHP (Hypertext Preprocessor) es un lenguaje de scripting que se ejecuta del lado del servidor
            y permite crear una página web dinamicas.
        </p>

    <!-------------------- EJERCICIO 3 -- VARIABLES -------------------->
        <?php
            $nombre = "Carlos";
            $edad = 20;
            $altura = 1.75;

            echo "Nombre: \n" . $nombre . "<br>";
            echo "Edad: \n" . $edad . "años<br>";
            echo "Altura: \n" . $altura . "m";
        ?>

    <!-------------------- EJERCICIO 4 -- CONTADOR --------------------->
        <?php
            $contador1 = 1;
            echo "<p>";
            echo "Valor inicial de contador 1: " . $contador1 . "<br>";

            $contador1 = $contador1 + 1;
            echo "Nuevo valor de contador 1: " . $contador1;
            echo "</p>";

            $contador2 = 1;
            echo "<p>";
            echo "Valor inicial de contador 2: " . $contador2 . "<br>";

            $contador2++;
            echo "Nuevo valor de contador 2: " . $contador2;
            echo "</p>";
        ?>

    <!-------------------- EJERCICIO 5 -- -------------------->
        <h1>Ejercicios por resolver en php:</h1>
        <ol>
            <li>Declara variables para tu nombre, apellido y fecha de nacimiento, y muéstralas en una misma línea.</li>
            <li>Declara dos números, súmalos y muestra el resultados.</li>
            <li>Declara dos números, restalos y muestra el resultados.</li>
            <li>Declara dos números, multiplicalos y muestra el resultados.</li>
            <li>Declara dos números, dividelos y muestra el resultados.</li>
        </ol>

        <?php

        echo "<ol>";

        // 1. Nombre, apellido y fecha de nacimiento
        $nombre = "Jager Gabriel";
        $apellido = "Ñañez Herrera";
        $fecha_nacimiento = "13/11/1976";

        echo "<li>Mi nombre completo es: $nombre $apellido, nacido el $fecha_nacimiento.</li>";

        // 2. Suma
        $a = 10;
        $b = 5;
        $suma = $a + $b;
        echo "<li>La suma de $a + $b es: $suma</li>";

        // 3. Resta
        $resta = $a - $b;
        echo "<li>La resta de $a - $b es: $resta</li>";

        // 4. Multiplicación
        $multiplicacion = $a * $b;
        echo "<li>La multiplicación de $a x $b es: $multiplicacion</li>";

        // 5. División (con validación)
        if ($b != 0) {
            $division = $a / $b;
            echo "<li>La división de $a / $b es: $division</li>";
        } else {
            echo "<li>No se puede dividir entre 0</li>";
        }
        echo "</ol>";
        ?>

    <!-------------------- EJERCICIO 6 -- CONDICIONAL -------------------->
    <!-- Ejercicio A -->
        <?php
            $edad = 17;
            if ($edad >=18) {
                echo "Eres mayor de edad";
            } else {
                echo "Eres menor de edad";
            }
        ?>
    <!-- Ejercicio B -->
        <?php
            $nota = 48;
            if ($nota >=18) {
                echo "Excelente.";
            } elseif ($nota >=10) {
                echo "Aprobado.";
            } else {
                echo "Reprobado.";
            }
        ?>

    <!-------------------- EJERCICIO 7 -------------------->
        <h1>Ejercicios para resolver en PHP</h1>
        <ol>
            <li>Dada una variable número, mostrar si es positivo, negativo o cero.</li>
            <li>Dada una variable número, mostrar si es par, impar.</li>
        </ol>

        <?php
        // Valor del número
            $numero = -5;
                echo "<h2>Resultados</h2>";
                echo "<p><strong>Valor del número:</strong> $numero</p>";

        /* EJERCICIO 1: Mostrar si es Positivo, Negativo o Impar */
            if ($numero > 0) {
                echo "<p>El número es <strong>positivo</strong>.</p>";
            } elseif ($numero < 0) {
                echo "<p>El número es <strong>negativo</strong>.</p>";
            } else {
                echo "<p>El número es <strong>cero</strong>.</p>";
            }

        /* EJERCICIO 2: Mostrar Par o Impar */
            if ($numero % 2 == 0) {
                echo "<p>El número es <strong>par</strong>.</p>";
            } else {
                echo "<p>El número es <strong>impar</strong>.</p>";
            }
        ?>

    <!-------------------- EJERCICIO 8 -- CICLOS -------------------->
    <!-- Ejercicio A -->
        <?php
            $numero = 1;
            while ($numero <=5) {
                echo $numero . "<br>";
                $numero = $numero + 1;
            }
        ?>

    <!-------------------- Ejercicio B -------------------->
        <?php
            $numero = 10;
            while ($numero > 5) {
                echo $numero . "<br>";
                $numero = $numero - 1;
            }
        ?>
    
    <!-------------------- Ejercicio C -------------------->
        <?php
            $base = 7;
            for($i = 1; $i <=10; $i++) {
                echo $base . " x " . $i . " = " . ($base * $i) . "<br>";
            }
        ?>

    <!-------------------- EJERCICIO 9 -------------------->
        <H1>Ejercicios para resolver en PHP</H1>
        <ol>
            <li>Sumar los números del 1 al 10.</li>
            <li>Sumar los números del 1 al 100.</li>
            <li>Multiplicar los números del 1 al 10.</li>
        </ol>

        <?php

        echo "<h2>Resultados</h2>";

    /* 1. Sumar los números del 1 al 10 */
        $suma10 = 0;

            for ($i = 1; $i <= 10; $i++) {
                $suma10 += $i;   // equivalente a $suma10 = $suma10 + $i
            }

        echo "<p>La suma de los números del 1 al 10 es: <strong>$suma10</strong></p>";


    /* 2. Sumar los números del 1 al 100 */
        $suma100 = 0;

            for ($i = 1; $i <= 100; $i++) {
                $suma100 += $i;
            }

        echo "<p>La suma de los números del 1 al 100 es: <strong>$suma100</strong></p>";


    /* 3. Multiplicar los números del 1 al 10 */
        $producto = 1;   // Importante: inicia en 1, no en 0

            for ($i = 1; $i <= 10; $i++) {
                $producto *= $i;   // equivalente a $producto = $producto * $i
            }

        echo "<p>El producto (multiplicación) de los números del 1 al 10 es: <strong>$producto</strong></p>";
        ?>

    <!-------------------- EJERCICIO 10 -- ARREGLOS -------------------->
        <?php
            $numeros = array(10, 20, 30, 40, 50);
            for($i = 0; $i < 5; $i++) {
                echo $numeros[$i] . "<br>";
            }
        ?>

    </body>
</html>