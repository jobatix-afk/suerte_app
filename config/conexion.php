<?php
// config/conexion.php

$host = "localhost";
$usuario = "root";
$clave = ""; 
$bd = "suerte";

$conexion = new mysqli($host, $usuario, $clave, $bd);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Opcional: establecer charset
$conexion->set_charset("utf8");
?>
