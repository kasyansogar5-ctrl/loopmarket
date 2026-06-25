<?php
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Obtener datos del usuario
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Obtener productos del usuario
$stmt = $conexion->prepare("SELECT p.*, c.nombre as categoria_nombre FROM productos p JOIN categorias c ON p.categoria_id = c.id WHERE p.usuario_id = ? ORDER BY p.fecha_publicacion DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$mis_productos = $stmt->get_result();
$stmt->close();


// Actualizar perfil
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_perfil'])) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    
    $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ?, direccion = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nombre, $email, $telefono, $direccion, $usuario_id);
    if ($stmt->execute()) {
        $_SESSION['usuario_nombre'] = $nombre;
        $mensaje = "Perfil actualizado";
        $user['nombre'] = $nombre;
        $user['email'] = $email;
        $user['telefono'] = $telefono;
        $user['direccion'] = $direccion;
    }
    $stmt->close();
}

// Cambiar contraseña
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_password'])) {
    $actual = $_POST['password_actual'];
    $nueva = $_POST['nueva_password'];
    $confirmar = $_POST['confirmar_password'];
    
    // Verificar contraseña actual
    $stmt = $conexion->prepare("SELECT password FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $hash = $stmt->get_result()->fetch_assoc()['password'];
    $stmt->close();
    
    if (password_verify($actual, $hash)) {
        if ($nueva === $confirmar && strlen($nueva) >= 6) {
            $nuevo_hash = password_hash($nueva, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $nuevo_hash, $usuario_id);
            if ($stmt->execute()) {
                $mensaje = "Contraseña actualizada";
            }
            $stmt->close();
        } else {
            $error = "Las contraseñas no coinciden o son muy cortas";
        }
    } else {
        $error = "Contraseña actual incorrecta";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - LoppMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1e3b33; --accent: #e8a838; }
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; }
        .navbar-custom { background: white; padding: 12px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-decoration: none; }
        .logo span { color: var(--accent); }
        .profile-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .profile-card h5 { font-weight: 700; color: var(--primary); }
        .btn-primary-custom { background: var(--primary); color: white; border: none; padding: 8px 20px; border-radius: 40px; font-weight: 600; }
        .btn-primary-custom:hover { background: #0f2c25; color: white; }
        .avatar { width: 60px; height: 60px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; }
        .badge-role-admin { background: #dc3545; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
        .badge-role-vendedor { background: var(--accent); color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
        .badge-role-cliente { background: #6c757d; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; }
        .producto-item { display: flex; align-items: center; padding: 10px 0; border-bottom: 1px solid #f0f2f5; }
        .producto-item:last-child { border-bottom: none; }
        .producto-item img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; margin-right: 16px; }
        .producto-item .info { flex: 1; }
        .producto-item .info .titulo { font-weight: 600; font-size: 0.9rem; }
        .producto-item .info .precio { color: var(--primary); font-weight: 700; }
    </style>
</head>
<body>

<nav class="navbar-custom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="../index.php" class="logo">Lopp<span>Market</span></a>
            <div>
                <a href="../index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
                <a href="../logout.php" class="btn btn-danger btn-sm">Salir</a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-4">
    <?php if (isset($mensaje)): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <!-- Header -->
    <div class="profile-card">
        <div class="row align-items-center">
            <div class="col-auto">
                <div class="avatar"><?= strtoupper(substr($user['nombre'], 0, 1)) ?></div>
            </div>
            <div class="col">
                <h4 class="mb-0"><?= htmlspecialchars($user['nombre']) ?></h4>
                <p class="text-muted mb-0"><?= htmlspecialchars($user['email']) ?></p>
                <span class="badge-role-<?= $user['rol'] ?>"><?= ucfirst($user['rol']) ?></span>
            </div>
            <div class="col-auto">
                <?php if ($user['rol'] == 'vendedor' || $user['rol'] == 'admin'): ?>
                    <a href="crear_producto.php" class="btn btn-primary-custom"><i class="fas fa-plus me-2"></i>Publicar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Editar Perfil -->
        <div class="col-lg-6">
            <div class="profile-card">
                <h5><i class="fas fa-user-edit me-2"></i>Editar Perfil</h5>
                <form method="POST">
                    <div class="mb-2">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Teléfono</label>
                        <input type="text" class="form-control" name="telefono" value="<?= htmlspecialchars($user['telefono'] ?? '') ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Dirección</label>
                        <input type="text" class="form-control" name="direccion" value="<?= htmlspecialchars($user['direccion'] ?? '') ?>">
                    </div>
                    <button type="submit" name="actualizar_perfil" class="btn btn-primary-custom">Actualizar</button>
                </form>
            </div>
        </div>

        <!-- Cambiar Contraseña -->
        <div class="col-lg-6">
            <div class="profile-card">
                <h5><i class="fas fa-key me-2"></i>Cambiar Contraseña</h5>
                <form method="POST">
                    <div class="mb-2">
                        <label class="form-label">Contraseña Actual</label>
                        <input type="password" class="form-control" name="password_actual" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nueva Contraseña</label>
                        <input type="password" class="form-control" name="nueva_password" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Confirmar</label>
                        <input type="password" class="form-control" name="confirmar_password" required>
                    </div>
                    <button type="submit" name="cambiar_password" class="btn btn-primary-custom">Cambiar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mis Productos -->
    <?php if ($user['rol'] == 'vendedor' || $user['rol'] == 'admin'): ?>
    <div class="profile-card">
        <div class="d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-box me-2"></i>Mis Productos</h5>
            <a href="crear_producto.php" class="btn btn-primary-custom btn-sm"><i class="fas fa-plus"></i> Nuevo</a>
        </div>
        <?php if ($mis_productos->num_rows > 0): ?>
            <?php while($p = $mis_productos->fetch_assoc()): ?>
            <div class="producto-item">
                <img src="<?= !empty($p['imagen1']) ? '../assets/uploads/' . $p['imagen1'] : 'https://via.placeholder.com/60x60/e8ecf0/888?text=No' ?>" alt="">
                <div class="info">
                    <div class="titulo"><?= htmlspecialchars($p['titulo']) ?></div>
                    <div class="precio">$<?= number_format($p['precio'], 2) ?></div>
                    <small class="text-muted"><?= htmlspecialchars($p['categoria_nombre']) ?></small>
                    <?php if ($p['vendido']): ?>
                        <span class="badge bg-success ms-2">VENDIDO</span>
                    <?php endif; ?>
                </div>
                <div>
                    <a href="editar_producto.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                    <a href="eliminar_producto.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')"><i class="fas fa-trash"></i></a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted text-center py-3">No has publicado ningún producto.</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<!-- Opción para marcar como vendido -->
<?php if ($user['rol'] == 'vendedor' || $user['rol'] == 'admin'): ?>
<div class="profile-card mt-3">
    <h5><i class="fas fa-tag me-2"></i>Gestión de Productos</h5>
    <div class="row">
        <div class="col-md-6">
            <a href="marcar_vendido.php" class="btn btn-outline-primary w-100">
                <i class="fas fa-check-circle me-2"></i>Marcar Productos como Vendidos
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>