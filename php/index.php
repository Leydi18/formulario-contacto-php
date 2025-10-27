<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Contacto</title>
</head>
<body>
    <h1>¡Hola Mundo desde PHP!</h1>
    <?php
     //variables y tipos de datos 
        $nombre = "Julian";
        $edad = 25;
        $precio = 19.99;
        $esEstudiante = true;
        $direccion = null;

        //Operaciones
        $a = 10;
        $b = 3;
        $suma = $a + $b;
        $multiplicacion = $a * $b;

        //Mostrar resultados
        echo "<p>Hola, $nombre. Tienes $edad años.</p>";
        echo '<p>El precio es $'. $precio. '</p>';
        echo "<p>La suma de $a y $b es: $suma</p>";
        echo "<p>La multiplicación de $a y $b es: $multiplicacion</p>";

        echo "<p>El tipo de variable nombre es: " . gettype($nombre) . "</p>";
        
 ?>
</body>
</html>