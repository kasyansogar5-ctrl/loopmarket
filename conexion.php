<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'loopmarket';

$conexion = new mysqli($host, $username, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
?>