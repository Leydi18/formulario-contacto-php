<?php

$servidor = "sql105.infinityfree.com";
$usuario = "if0_40262855";
$clave = "dAjUgZZiNiN"; 
$base_datos = "if0_40262855_contacto_db";


$conexion = new mysqli($servidor, $usuario, $clave, $base_datos);


if ($conexion->connect_error) {
    die(" Error de conexión: " . $conexion->connect_error);
} else {
    echo " Conexión exitosa a la base de datos.";
}
?>
