<?php
session_start();
require_once 'conexion.php';

$categorias = $conexion->query("SELECT * FROM categorias ORDER BY nombre");

$where = "WHERE p.activo = 1 AND p.vendido = 0";
$params = [];

if (isset($_GET['categoria']) && !empty($_GET['categoria'])) {
    $where .= " AND p.categoria_id = ?";
    $params[] = $_GET['categoria'];
}
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    $where .= " AND (p.titulo LIKE ? OR p.descripcion LIKE ?)";
    $busqueda = "%" . $_GET['busqueda'] . "%";
    $params[] = $busqueda;
    $params[] = $busqueda;
}
if (isset($_GET['precio_min']) && !empty($_GET['precio_min'])) {
    $where .= " AND p.precio >= ?";
    $params[] = $_GET['precio_min'];
}
if (isset($_GET['precio_max']) && !empty($_GET['precio_max'])) {
    $where .= " AND p.precio <= ?";
    $params[] = $_GET['precio_max'];
}

$sql = "SELECT p.*, u.nombre as vendedor, c.nombre as categoria_nombre 
        FROM productos p 
        JOIN usuarios u ON p.usuario_id = u.id 
        JOIN categorias c ON p.categoria_id = c.id 
        $where 
        ORDER BY p.fecha_publicacion DESC";

$stmt = $conexion->prepare($sql);
if (!empty($params)) {
    $tipos = str_repeat('s', count($params));
    $stmt->bind_param($tipos, ...$params);
}
$stmt->execute();
$productos = $stmt->get_result();
$stmt->close();

$destacados = $conexion->query("SELECT p.*, u.nombre as vendedor, c.nombre as categoria_nombre 
                                FROM productos p 
                                JOIN usuarios u ON p.usuario_id = u.id 
                                JOIN categorias c ON p.categoria_id = c.id 
                                WHERE p.activo = 1 AND p.vendido = 0 
                                ORDER BY p.fecha_publicacion DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoppMarket - Tienda de Segunda Mano</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root 
            { --primary: #1e3b33; --accent: #e8a838; }
        body 
            { font-family: 'Inter', sans-serif; background: #f4f6f9; }
        .navbar-custom 
            { background: white; padding: 12px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo 
            { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-decoration: none; }
        .logo span 
            {color: var(--accent); }
        .btn-primary-custom 
            { background: var(--primary); color: white; border: none; padding: 8px 20px; border-radius: 50px; font-weight: 600; }
        .btn-primary-custom:hover
             { background: #0f2c25; color: white; }
        .hero 
            { background: linear-gradient(135deg, var(--primary), #2a5247); color: white; padding: 40px 0; border-radius: 0 0 30px 30px; margin-bottom: 20px; }
        .hero h1 
            { font-weight: 800; }
        .hero h1 span
            { color: var(--accent); }
        .product-card 
             { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); transition: 0.3s; text-decoration: none; color: inherit; display: block; height: 100%; }
        .product-card:hover 
            { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
        .product-card img 
            { width: 100%; height: 200px; object-fit: cover; }
        .product-card .body 
            { padding: 16px; }
        .product-card .title 
            { font-weight: 600; font-size: 0.95rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-card .price
            { font-size: 1.2rem; font-weight: 700; color: var(--primary); }
        .product-card .meta 
            { font-size: 0.75rem; color: #888; display: flex; justify-content: space-between; margin-top: 8px; }
        .filters-sidebar 
            { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); position: sticky; top: 20px; }
        .filters-sidebar .filter-group 
            { margin-bottom: 16px; }
        .filters-sidebar label 
            { font-weight: 600; font-size: 0.85rem; display: block; margin-bottom: 4px; }
        .filters-sidebar select, .filters-sidebar input 
            { width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px; }
        .btn-filter 
        { background: var(--primary); color: white; border: none; padding: 10px; border-radius: 8px; width: 100%; font-weight: 600; }
        .btn-filter:hover 
        { background: #0f2c25; color: white; }
        .category-card 
        { background: white; border-radius: 12px; padding: 16px; text-align: center; text-decoration: none; color: #333; box-shadow: 0 2px 8px rgba(0,0,0,0.06); transition: 0.3s; display: block; }
        .category-card:hover 
        { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,0.1); color: var(--primary); }
        .category-card .icon 
        { font-size: 1.8rem; color: var(--primary); }
        .category-card .name 
        { font-weight: 600; font-size: 0.85rem; margin-top: 4px; }
        .footer 
        { background: var(--primary); color: rgba(255,255,255,0.8); padding: 30px 0 15px; margin-top: 30px; }
        .footer a 
        { color: rgba(255,255,255,0.7); text-decoration: none; display: block; }
        .footer a:hover 
        { color: white; }
        .estado-badge 
        { padding: 2px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 500; }
        .estado-nuevo 
        { background: #d4edda; color: #155724; }
        .estado-como_nuevo 
        { background: #cce5ff; color: #004085; }
        .estado-buen_estado 
        { background: #fff3cd; color: #856404; }
        .estado-regular 
        { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
<nav class="navbar-custom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 col-6">
                <a href="index.php" class="logo">Lopp<span>Market</span></a>
            </div>
            <div class="col-md-5 col-12 order-md-2 order-3 mt-2 mt-md-0">
                <form method="GET" class="d-flex">
                    <input type="text" class="form-control rounded-pill me-2" name="busqueda" placeholder="Buscar..." value="<?= $_GET['busqueda'] ?? '' ?>">
                    <button class="btn btn-primary-custom rounded-pill" type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="col-md-4 col-6 order-md-3 order-2 text-end">
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="perfil/index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-user"></i></a>
                    <?php if ($_SESSION['usuario_rol'] == 'admin'): ?>
                        <a href="admin/index.php" class="btn btn-danger btn-sm"><i class="fas fa-cog"></i></a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-sm btn-outline-danger">Salir</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-secondary btn-sm">Ingresar</a>
                    <a href="registro.php" class="btn btn-primary-custom btn-sm">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1>Encuentra lo que <span>buscas</span> al mejor precio</h1>
                <p class="opacity-75">Compra y vende artículos de segunda mano. Muebles, tecnología, ropa y más.</p>
            </div>
            <div class="col-md-5 text-center">
                <i class="fas fa-handshake" style="font-size:4rem; color:var(--accent);"></i>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row">
        <!-- Filtros -->
        <div class="col-lg-3">
            <div class="filters-sidebar">
                <h5 class="fw-bold"><i class="fas fa-sliders-h me-2"></i>Filtros</h5>
                <form method="GET">
                    <input type="hidden" name="busqueda" value="<?= $_GET['busqueda'] ?? '' ?>">
                    <div class="filter-group">
                        <label>Categoría</label>
                        <select name="categoria">
                            <option value="">Todas</option>
                            <?php 
                            $cats = $conexion->query("SELECT * FROM categorias ORDER BY nombre");
                            while($c = $cats->fetch_assoc()): 
                            ?>
                                <option value="<?= $c['id'] ?>" <?= (isset($_GET['categoria']) && $_GET['categoria'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Precio</label>
                        <div class="row g-1">
                            <div class="col-6"><input type="number" name="precio_min" placeholder="Min" class="form-control form-control-sm" value="<?= $_GET['precio_min'] ?? '' ?>"></div>
                            <div class="col-6"><input type="number" name="precio_max" placeholder="Max" class="form-control form-control-sm" value="<?= $_GET['precio_max'] ?? '' ?>"></div>
                        </div>
                    </div>
                    <button type="submit" class="btn-filter">Aplicar Filtros</button>
                    <a href="index.php" class="btn btn-link btn-sm d-block mt-2">Limpiar</a>
                </form>
            </div>
        </div>

        <!-- Lista de productos -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold"><?= isset($_GET['busqueda']) ? 'Resultados' : 'Productos Recientes' ?></h5>
                <span class="text-muted small"><?= $productos->num_rows ?> productos</span>
            </div>

            <?php if ($productos->num_rows > 0): ?>
            <div class="row g-3">
                <?php while($p = $productos->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6">
                    <a href="producto_detalle.php?id=<?= $p['id'] ?>" class="product-card">
                        <img src="imagenes/laptop.jpg" alt="Descripción de la imagen">
                        
                        <div class="body">


                            <div class="title"><?= htmlspecialchars($p['titulo']) ?></div>
                            <div class="price">$<?= number_format($p['precio'], 2) ?></div>
                            <div class="meta">
                                <span><?= htmlspecialchars($p['categoria_nombre']) ?></span>
                                <span class="estado-badge estado-<?= str_replace('_', '', $p['estado']) ?>"><?= str_replace('_', ' ', $p['estado']) ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-search" style="font-size:3rem; color:#ccc;"></i>
                <h5 class="mt-3">No se encontraron productos</h5>
                <p class="text-muted">Prueba con otros filtros</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5 class="fw-bold text-white">Lopp<span style="color:var(--accent)">Market</span></h5>
                <p>Tu marketplace de confianza para artículos de segunda mano.</p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold text-white">Enlaces</h5>
                <a href="index.php">Inicio</a>
                <a href="login.php">Iniciar Sesión</a>
                <a href="registro.php">Registrarse</a>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold text-white">Contacto</h5>
                <p><i class="fas fa-envelope me-2"></i>info@loppmarket.com</p>
                <p><i class="fas fa-phone me-2"></i>+591 12345678</p>
            </div>
        </div>
        <hr class="border-light opacity-25">
        <p class="text-center small mb-0">&copy; <?= date('Y') ?> LoppMarket - Desarrollado por Raiza Nicole Chayana Salazar</p>
    </div>
</footer>

</body>
</html>