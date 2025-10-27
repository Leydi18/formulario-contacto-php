<?php
include 'conexion.php'; 

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$solicitud = $_POST['solicitud'];

$sql = "INSERT INTO contactos (nombre, correo, telefono, solicitud)
        VALUES ('$nombre', '$correo', '$telefono', '$solicitud')";

if ($conexion->query($sql) === TRUE) {
    echo "<h2>Registro exitoso</h2>";
    echo "<p>Gracias, $nombre. Tus datos fueron enviados correctamente.</p>";
    echo "<a href='contacto.html'>Volver al formulario</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close();
?>
