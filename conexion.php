<?php

$servidor = "localhost";
$usuario = "a0100294_Parcial";
$contrasena = "T51r85z1415xx@@";
$basedatos = "a0100294_Parcial";

// Crear conexión
$conn = new mysqli(
    $servidor,
    $usuario,
    $contrasena,
    $basedatos
);

// Comprobar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Configurar caracteres
$conn->set_charset("utf8mb4");

?>