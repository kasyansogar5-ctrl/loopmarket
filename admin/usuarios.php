<?php
session_start();
require_once '../verificar_permisos.php';
verificar_rol('admin');

require_once '../conexion.php';

// Cambiar rol
if (isset($_GET['cambiar_rol'])) {
    $id = $_GET['cambiar_rol'];
    $nuevo_rol = $_GET['rol'] ?? 'cliente';
    $stmt = $conexion->prepare("UPDATE usuarios SET rol = ? WHERE id = ?");
    $stmt->bind_param("si", $nuevo_rol, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: usuarios.php");
    exit();
}

// Desactivar/Activar usuario
if (isset($_GET['toggle_activo'])) {
    $id = $_GET['toggle_activo'];
    $stmt = $conexion->prepare("UPDATE usuarios SET activo = NOT activo WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: usuarios.php");
    exit();
}

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ? AND rol != 'admin'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: usuarios.php");
    exit();
}

$usuarios = $conexion->query("SELECT * FROM usuarios ORDER BY fecha_registro DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body 
        {background: #f4f6f9; }
        .navbar-custom 
        { background: white; padding: 12px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo 
        { font-size: 1.5rem; font-weight: 800; color: #1e3b33; text-decoration: none; }
        .logo span 
        { color: #e8a838; }
        .admin-header 
        { background: #1e3b33; color: white; padding: 20px 0; border-radius: 0 0 20px 20px; margin-bottom: 24px; }
        .panel-card 
        { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .sidebar-menu 
        { background: white; border-radius: 16px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); position: sticky; top: 20px; }
        .sidebar-menu a 
        { display: block; padding: 10px 16px; color: #4a5568; text-decoration: none; border-radius: 8px; font-weight: 500; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #1e3b33; color: white; }
        .sidebar-menu a i 
        { width: 24px; }
        .badge-role-admin 
        { background: #dc3545; color: white; padding: 4px 12px; border-radius: 20px; }
        .badge-role-vendedor 
        { background: #e8a838; color: white; padding: 4px 12px; border-radius: 20px; }
        .badge-role-cliente 
        { background: #6c757d; color: white; padding: 4px 12px; border-radius: 20px; }
        .table .btn-sm 
        { padding: 4px 8px; font-size: 0.7rem; }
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
        <h4><i class="fas fa-users me-2"></i>Gestión de Usuarios</h4>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-lg-3">
            <div class="sidebar-menu">
                <a href="index.php"><i class="fas fa-chart-pie"></i> Dashboard</a>
                <a href="productos.php"><i class="fas fa-box"></i> Productos</a>
                <a href="usuarios.php" class="active"><i class="fas fa-users"></i> Usuarios</a>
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
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($u = $usuarios->fetch_assoc()): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['nombre']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td>
                                    <span class="badge-role-<?= $u['rol'] ?>"><?= ucfirst($u['rol']) ?></span>
                                </td>
                                <td>
                                    <span class="badge <?= $u['activo'] ? 'bg-success' : 'bg-danger' ?>">
                                        <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Rol</button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="usuarios.php?cambiar_rol=<?= $u['id'] ?>&rol=admin">Admin</a></li>
                                            <li><a class="dropdown-item" href="usuarios.php?cambiar_rol=<?= $u['id'] ?>&rol=vendedor">Vendedor</a></li>
                                            <li><a class="dropdown-item" href="usuarios.php?cambiar_rol=<?= $u['id'] ?>&rol=cliente">Cliente</a></li>
                                        </ul>
                                    </div>
                                    <a href="usuarios.php?toggle_activo=<?= $u['id'] ?>" class="btn btn-sm <?= $u['activo'] ? 'btn-warning' : 'btn-success' ?>">
                                        <?= $u['activo'] ? 'Desactivar' : 'Activar' ?>
                                    </a>
                                    <?php if ($u['rol'] != 'admin'): ?>
                                        <a href="usuarios.php?eliminar=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                                    <?php endif; ?>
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