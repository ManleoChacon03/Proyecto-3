<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "pizzeria_db";

$conexion = new mysqli($servidor, $usuario, $contrasena, $basedatos);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Asegurar que la conexión use UTF-8
$conexion->set_charset("utf8mb4");
?>