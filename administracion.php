<?php require_once 'config.php';

if (!estaAutenticado() || !esAdmin()) {
    header("Location: index.php");
    exit();
}

// Estadísticas
$total_usuarios = $conexion->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$total_productos = $conexion->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$total_compras = $conexion->query("SELECT COUNT(*) as total FROM compras")->fetch_assoc()['total'];

// Eliminar usuario
if (isset($_GET['eliminar_user']) && is_numeric($_GET['eliminar_user'])) {
    $id = (int)$_GET['eliminar_user'];
    if ($id != $_SESSION['usuario_id']) {
        $conexion->query("DELETE FROM productos WHERE usuario_id = $id");
        $conexion->query("DELETE FROM compras WHERE comprador_id = $id");
        $conexion->query("DELETE FROM usuarios WHERE id = $id");
    }
    header("Location: admin.php");
    exit();
}

// Cambiar rol
if (isset($_GET['cambiar_rol']) && isset($_GET['rol'])) {
    $id = (int)$_GET['cambiar_rol'];
    $rol = $_GET['rol'];
    if ($id != $_SESSION['usuario_id']) {
        $conexion->query("UPDATE usuarios SET rol = '$rol' WHERE id = $id");
    }
    header("Location: admin.php");
    exit();
}

$usuarios = obtenerTodosUsuarios();
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin</title><link rel="stylesheet" href="style.css"></head>
<body>
    <nav class="navbar">
        <div class="logo">🛒 <span>Lopp</span>Market</div>
        <div class="nav-links">
            <a href="index.php">Inicio</a>
            <a href="perfil.php">Perfil</a>
            <a href="logout.php">Salir</a>
        </div>
    </nav>
    
    <div class="container">
        <h2>Panel de Administración</h2>
        
        <div class="stats">
            <div class="stat-card"><div class="num"><?= $total_usuarios ?></div><div class="label">👥 Usuarios</div></div>
            <div class="stat-card"><div class="num"><?= $total_productos ?></div><div class="label">📦 Productos</div></div>
            <div class="stat-card"><div class="num"><?= $total_compras ?></div><div class="label">🛒 Compras</div></div>
        </div>
        
        <h3>Gestión de Usuarios</h3>
        <table class="admin-table">
            <thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php while($u = $usuarios->fetch_assoc()): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <span class="estado-badge" style="background:<?= $u['rol'] == 'admin' ? '#28a745' : ($u['rol'] == 'vendedor' ? '#17a2b8' : '#6c757d') ?>">
                            <?= ucfirst($u['rol']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                            <a href="admin.php?cambiar_rol=<?= $u['id'] ?>&rol=admin" class="btn btn-warning" style="font-size:0.7rem;">Admin</a>
                            <a href="admin.php?cambiar_rol=<?= $u['id'] ?>&rol=vendedor" class="btn btn-primary" style="font-size:0.7rem;">Vendedor</a>
                            <a href="admin.php?cambiar_rol=<?= $u['id'] ?>&rol=cliente" class="btn btn-outline" style="font-size:0.7rem;">Cliente</a>
                            <a href="admin.php?eliminar_user=<?= $u['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar usuario?')" style="font-size:0.7rem;">🗑️</a>
                        <?php else: ?>
                            <span style="color:#666;">(Tú)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>