<?php
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Verificar que el producto pertenezca al usuario
$stmt = $conexion->prepare("DELETE FROM productos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['usuario_id']);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit();
?>