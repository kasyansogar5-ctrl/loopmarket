<?php
session_start();
require_once 'conexion.php';
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conexion->prepare("SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ? AND activo = 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        if ($password === $usuario['password'] || password_verify($password, $usuario['password'])) {            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            header("Location: " . ($usuario['rol'] == 'admin' ? 'admin/index.php' : 'index.php'));
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - LoppMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #e8edf2, #dce3e9);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        }
        .login-card .logo {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 800;
            color: #1e3b33;
        }
        .login-card .logo span { color: #e8a838; }
        .login-card .subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 25px;
        }
        .login-card .form-control {
            border-radius: 10px;
            padding: 10px 14px;
        }
        .login-card .form-control:focus {
            border-color: #1e3b33;
            box-shadow: 0 0 0 3px rgba(30,59,51,0.1);
        }
        .btn-login {
            background: #1e3b33;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 40px;
            font-weight: 600;
            width: 100%;
        }
        .btn-login:hover { background: #0f2c25; color: white; }
        .alert-error {
            background: #ffe8e6;
            color: #c7362b;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .demo-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 12px;
            margin-top: 15px;
            font-size: 0.8rem;
            color: #6c757d;
        }
        .demo-info strong { color: #1e3b33; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">Lopp<span>Market</span></div>
        <div class="subtitle">Inicia sesión para comprar y vender</div>

        <?php if ($error): ?>
            <div class="alert-error"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Correo Electrónico</label>
                <input type="email" class="form-control" name="email" placeholder="ejemplo@correo.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Contraseña</label>
                <input type="password" class="form-control" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión</button>
        </form>

        <p class="text-center mt-3">¿No tienes cuenta? <a href="registro.php" class="fw-bold" style="color:#1e3b33;">Regístrate</a></p>

        
    </div>
</body>
</html>