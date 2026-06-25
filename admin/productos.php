<?php
session_start();
require_once '../verificar_permisos.php';
verificar_rol('admin');

require_once '../conexion.php';

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: productos.php");
    exit();
}

$productos = $conexion->query("SELECT p.*, u.nombre as vendedor, c.nombre as categoria_nombre 
                               FROM productos p 
                               JOIN usuarios u ON p.usuario_id = u.id 
                               JOIN categorias c ON p.categoria_id = c.id 
                               ORDER BY p.fecha_publicacion DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; }
        .navbar-custom { background: white; padding: 12px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo { font-size: 1.5rem; font-weight: 800; color: #1e3b33; text-decoration: none; }
        .logo span { color: #e8a838; }
        .admin-header { background: #1e3b33; color: white; padding: 20px 0; border-radius: 0 0 20px 20px; margin-bottom: 24px; }
        .panel-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .sidebar-menu { background: white; border-radius: 16px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); position: sticky; top: 20px; }
        .sidebar-menu a { display: block; padding: 10px 16px; color: #4a5568; text-decoration: none; border-radius: 8px; font-weight: 500; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #1e3b33; color: white; }
        .sidebar-menu a i { width: 24px; }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

<nav class="navbar-custom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="../index.php" class="logo">Lopp<span>Market</span></a>
            <div>
                <span class="badge bg-danger me-2"><i class="fas fa-shield-alt"></i> Admin</span>
                <a href="../logout.php" class="btn btn-danger btn-sm">Salir</a>
            </div>
        </div>
    </div>
</nav>

<div class="admin-header">
    <div class="container">
        <h4><i class="fas fa-box me-2"></i>Gestión de Productos</h4>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-3">
            <div class="sidebar-menu">
                <a href="index.php"><i class="fas fa-chart-pie"></i> Dashboard</a>
                <a href="productos.php" class="active"><i class="fas fa-box"></i> Productos</a>
                <a href="usuarios.php"><i class="fas fa-users"></i> Usuarios</a>
                <hr>
                <a href="../index.php"><i class="fas fa-arrow-left"></i> Volver al sitio</a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="panel-card">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Título</th>
                                <th>Vendedor</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($p = $productos->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <img src="<?= !empty($p['imagen1']) ? '../assets/uploads/' . $p['imagen1'] : 'https://via.placeholder.com/50x50/e8ecf0/888?text=No' ?>" class="product-img">
                                </td>
                                <td><?= htmlspecialchars($p['titulo']) ?></td>
                                <td><?= htmlspecialchars($p['vendedor']) ?></td>
                                <td><?= htmlspecialchars($p['categoria_nombre']) ?></td>
                                <td>$<?= number_format($p['precio'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $p['vendido'] ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= $p['vendido'] ? 'Vendido' : 'Activo' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="productos.php?eliminar=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>