<?php
session_start();
require_once '../verificar_permisos.php';
verificar_rol('admin');

require_once '../conexion.php';
// Estadísticas
$total_usuarios = $conexion->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$total_productos = $conexion->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - LoppMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1e3b33; --accent: #e8a838; }
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; }
        .navbar-custom { background: white; padding: 12px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-decoration: none; }
        .logo span { color: var(--accent); }
        .admin-header { background: var(--primary); color: white; padding: 20px 0; border-radius: 0 0 20px 20px; margin-bottom: 24px; }
        .stat-card { background: white; border-radius: 16px; padding: 20px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .stat-card .number { font-size: 2rem; font-weight: 800; color: var(--primary); }
        .stat-card .label { color: #6c757d; font-size: 0.85rem; }
        .sidebar-menu { background: white; border-radius: 16px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); position: sticky; top: 20px; }
        .sidebar-menu a { display: block; padding: 10px 16px; color: #4a5568; text-decoration: none; border-radius: 8px; font-weight: 500; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: var(--primary); color: white; }
        .sidebar-menu a i { width: 24px; }
        .panel-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .panel-card h5 { font-weight: 700; color: var(--primary); }
        .table-item { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f2f5; }
        .table-item:last-child { border-bottom: none; }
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
        <h4><i class="fas fa-cog me-2"></i>Panel de Administración</h4>
        <p class="mb-0 opacity-75">Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-3">
            <div class="sidebar-menu">
                <a href="index.php" class="active"><i class="fas fa-chart-pie"></i> Dashboard</a>
                <a href="productos.php"><i class="fas fa-box"></i> Productos</a>
                <a href="usuarios.php"><i class="fas fa-users"></i> Usuarios</a>
                <hr>
                <a href="../index.php"><i class="fas fa-arrow-left"></i> Volver al sitio</a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="number"><?= $total_productos ?></div>
                        <div class="label">Productos Activos</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="number"><?= $total_usuarios ?></div>
                        <div class="label">Usuarios Registrados</div>
                    </div>
                </div>
                
            </div>

            <div class="panel-card">
                <h5><i class="fas fa-clock me-2"></i>Últimos Productos</h5>
                <?php
                $productos = $conexion->query("SELECT p.*, u.nombre as vendedor FROM productos p JOIN usuarios u ON p.usuario_id = u.id ORDER BY p.fecha_publicacion DESC LIMIT 5");
                while($p = $productos->fetch_assoc()):
                ?>
                <div class="table-item">
                    <div>
                        <strong><?= htmlspecialchars($p['titulo']) ?></strong>
                        <br><small class="text-muted">$<?= number_format($p['precio'], 2) ?> | <?= htmlspecialchars($p['vendedor']) ?></small>
                    </div>
                    <span class="badge <?= $p['vendido'] ? 'bg-success' : 'bg-secondary' ?>"><?= $p['vendido'] ? 'Vendido' : 'Activo' ?></span>
                </div>
                <?php endwhile; ?>
            </div>

            <!-- Últimos usuarios -->
            <div class="panel-card">
                <h5><i class="fas fa-user-plus me-2"></i>Últimos Usuarios</h5>
                <?php
                $usuarios = $conexion->query("SELECT * FROM usuarios ORDER BY fecha_registro DESC LIMIT 5");
                while($u = $usuarios->fetch_assoc()):
                ?>
                <div class="table-item">
                    <div>
                        <strong><?= htmlspecialchars($u['nombre']) ?></strong>
                        <br><small class="text-muted"><?= htmlspecialchars($u['email']) ?></small>
                    </div>
                    <span class="badge bg-secondary"><?= ucfirst($u['rol']) ?></span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>