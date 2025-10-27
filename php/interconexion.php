<?php
include 'conexion.php';

if (isset($_POST['nombre']) && isset($_POST['correo']) && isset($_POST['telefono']) && isset($_POST['solicitud'])) {

   
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $solicitud = $_POST['solicitud'];

    
    echo "<h2>Datos recibidos:</h2>";
    echo "Nombre del cliente: $nombre <br>";
    echo "Correo: $correo <br>";
    echo "Teléfono: $telefono <br>";
    echo "Solicitud: $solicitud <br><br>";

    
    $sql = "INSERT INTO contactos (nombre, correo, telefono, solicitud)
            VALUES ('$nombre', '$correo', '$telefono', '$solicitud')";

    
    if ($conexion->query($sql) === TRUE) {
        echo "<h3> Registro guardado correctamente en la base de datos.</h3>";
        echo "<a href='contacto.html'>Volver al formulario</a>";
    } else {
        echo "<p style='color:red;'> Error al guardar los datos: " . $conexion->error . "</p>";
    }

} else {
    echo "<p style='color:red;'>No se recibieron datos del formulario.</p>";
}
?>
