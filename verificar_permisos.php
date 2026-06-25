<?php
function verificar_rol($rol_requerido) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: ../login.php");
        exit();
    }
    // Permitir admin para cualquier rol
    if ($_SESSION['usuario_rol'] !== $rol_requerido && $_SESSION['usuario_rol'] !== 'admin') {
        header("Location: ../index.php");
        exit();
    }
}
?>