<?php
session_start();
require_once 'conexion.php';

if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar_password'];
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $rol = $_POST['rol'] ?? 'cliente';
    
    if (empty($nombre) || empty($email) || empty($password)) {
        $error = "Todos los campos obligatorios deben ser llenados";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Correo electrónico no válido";
    } elseif ($password !== $confirmar) {
        $error = "Las contraseñas no coinciden";
    } elseif (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } else {
        // Verificar email
        $check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        
        if ($check->num_rows > 0) {
            $error = "El email ya está registrado";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password, telefono, direccion, rol) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nombre, $email, $hash, $telefono, $direccion, $rol);
            
            if ($stmt->execute()) {
                $exito = "¡Registro exitoso! Ya puedes iniciar sesión.";
            } else {
                $error = "Error al registrar";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - LoppMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-card { background: white; border-radius: 20px; padding: 40px; max-width: 450px; width: 100%; box-shadow: 0 20px 60px rgba(0,0,0,0.1); }
        .register-card .logo { text-align: center; font-size: 1.8rem; font-weight: 800; color: #1e3b33; }
        .register-card .logo span { color: #e8a838; }
        .register-card .subtitle { text-align: center; color: #6c757d; margin-bottom: 24px; }
        .btn-register { background: #1e3b33; color: white; border: none; padding: 12px; border-radius: 40px; font-weight: 600; width: 100%; }
        .btn-register:hover { background: #0f2c25; color: white; }
        .alert-error { background: #ffe8e6; color: #c7362b; padding: 10px; border-radius: 10px; font-size: 0.85rem; border-left: 3px solid #c7362b; margin-bottom: 16px; }
        .alert-success { background: #e3f5ec; color: #1e6f3f; padding: 10px; border-radius: 10px; font-size: 0.85rem; border-left: 3px solid #1e6f3f; margin-bottom: 16px; }
        .role-hint { font-size: 0.75rem; color: #888; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="logo">Lopp<span>Market</span></div>
        <div class="subtitle">Crea tu cuenta para empezar a comprar y vender</div>

        <?php if ($error): ?>
            <div class="alert-error"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>
        <?php if ($exito): ?>
            <div class="alert-success"><i class="fas fa-check-circle me-2"></i><?= $exito ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-2">
                <label class="form-label fw-bold">Nombre Completo</label>
                <input type="text" class="form-control rounded-pill" name="nombre" required>
            </div>
            <div class="mb-2">
                <label class="form-label fw-bold">Correo Electrónico</label>
                <input type="email" class="form-control rounded-pill" name="email" required>
            </div>
            <div class="mb-2">
                <label class="form-label fw-bold">Teléfono (opcional)</label>
                <input type="text" class="form-control rounded-pill" name="telefono">
            </div>
            <div class="mb-2">
                <label class="form-label fw-bold">Dirección (opcional)</label>
                <input type="text" class="form-control rounded-pill" name="direccion">
            </div>
            <div class="mb-2">
                <label class="form-label fw-bold">Tipo de Cuenta</label>
                <select class="form-select rounded-pill" name="rol">
                    <option value="cliente">👤 Cliente (solo compras)</option>
                    <option value="vendedor">🏷️ Vendedor (compras y ventas)</option>
                </select>
                <div class="role-hint">Como vendedor podrás publicar tus propios artículos.</div>
            </div>
            <div class="mb-2">
                <label class="form-label fw-bold">Contraseña</label>
                <input type="password" class="form-control rounded-pill" name="password" placeholder="Mínimo 6 caracteres" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Confirmar Contraseña</label>
                <input type="password" class="form-control rounded-pill" name="confirmar_password" required>
            </div>
            <button type="submit" class="btn-register"><i class="fas fa-user-plus me-2"></i>Registrarse</button>
        </form>

        <p class="text-center mt-3">¿Ya tienes cuenta? <a href="login.php" class="fw-bold" style="color:#1e3b33;">Inicia sesión</a></p>
    </div>
</body>
</html>