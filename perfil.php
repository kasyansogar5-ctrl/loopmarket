<?php require_once 'config.php';

if (!estaAutenticado()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['usuario_id'];
$mis_productos = obtenerMisProductos($user_id);
$mis_compras = obtenerCompras($user_id);
$mis_ventas = obtenerVentas($user_id);

// Datos del usuario
$r = $conexion->query("SELECT * FROM usuarios WHERE id = $user_id");
$usuario = $r->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Mi Perfil</title><link rel="stylesheet" href="style.css"></head>
<body>
    <nav class="navbar">
        <div class="logo">🛒 <span>Lopp</span>Market</div>
        <div class="nav-links">
            <a href="index.php">Inicio</a>
            <?php if (esAdmin()): ?><a href="admin.php">Admin</a><?php endif; ?>
            <a href="publicar.php" class="btn-publicar">+ Publicar</a>
            <a href="logout.php">Salir</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="perfil-header">
            <div class="avatar">👤</div>
            <h2><?= htmlspecialchars($usuario['nombre']) ?></h2>
            <p><?= htmlspecialchars($usuario['email']) ?></p>
            <span class="rol-badge"><?= ucfirst($usuario['rol']) ?></span>
            <p style="color:#666;">Miembro desde: <?= date('d/m/Y', strtotime($usuario['fecha_registro'])) ?></p>
        </div>
        
        <!-- Estadísticas -->
        <div class="stats">
            <div class="stat-card"><div class="num"><?= $mis_productos->num_rows ?></div><div class="label">📦 Productos</div></div>
            <div class="stat-card"><div class="num"><?= $mis_compras->num_rows ?></div><div class="label">🛒 Compras</div></div>
            <div class="stat-card"><div class="num"><?= $mis_ventas->num_rows ?></div><div class="label">💰 Ventas</div></div>
        </div>
        
        <!-- Mis Productos -->
        <h3>Mis Productos</h3>
        <div class="productos-grid" style="margin-bottom:2rem;">
            <?php if ($mis_productos->num_rows > 0): ?>
                <?php while($p = $mis_productos->fetch_assoc()): ?>
                    <div class="producto-card">
                        <img src="uploads/productos/<?= $p['imagen'] ?? 'default.jpg' ?>" class="imagen" onerror="this.src='uploads/productos/default.jpg'">
                        <div class="info">
                            <div class="titulo"><?= htmlspecialchars($p['titulo']) ?></div>
                            <div class="precio"><?= formatearPrecio($p['precio']) ?></div>
                            <span class="estado-badge" style="background:<?= getEstadoBadge($p['estado']) ?>"><?= getEstadoLabel($p['estado']) ?></span>
                        </div>
                        <div class="acciones">
                            <a href="index.php?ver=<?= $p['id'] ?>" class="btn btn-primary">Ver</a>
                            <a href="publicar.php?editar=<?= $p['id'] ?>" class="btn btn-warning">✏️</a>
                            <a href="publicar.php?eliminar=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar?')">🗑️</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column:1/-1;">
                    <div class="icon">📭</div>
                    <h3>No has publicado productos</h3>
                    <a href="publicar.php" class="btn btn-primary">Publicar ahora</a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Historial de Compras -->
        <h3>Historial de Compras</h3>
        <table class="admin-table">
            <thead><tr><th>Producto</th><th>Vendedor</th><th>Precio</th><th>Fecha</th></tr></thead>
            <tbody>
                <?php if ($mis_compras->num_rows > 0): ?>
                    <?php while($c = $mis_compras->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['producto']) ?></td>
                            <td><?= htmlspecialchars($c['vendedor']) ?></td>
                            <td><?= formatearPrecio($c['precio_compra']) ?></td>
                            <td><?= date('d/m/Y', strtotime($c['fecha_compra'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;padding:2rem;color:#666;">No has comprado nada</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>