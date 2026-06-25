<?php
session_start();
require_once 'conexion.php';
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$stmt = $conexion->prepare("SELECT p.*, u.nombre as vendedor, u.telefono as vendedor_telefono, u.email as vendedor_email, c.nombre as categoria_nombre 
                            FROM productos p 
                            JOIN usuarios u ON p.usuario_id = u.id 
                            JOIN categorias c ON p.categoria_id = c.id 
                            WHERE p.id = ? AND p.activo = 1");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();
$prod = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$prod) {
    header("Location: index.php");
    exit();
}

// Incrementar visitas
$conexion->query("UPDATE productos SET visitas = visitas + 1 WHERE id = " . $_GET['id']);

// Obtener imágenes
$imagenes = [];
if (!empty($prod['imagen1'])) $imagenes[] = $prod['imagen1'];
if (!empty($prod['imagen2'])) $imagenes[] = $prod['imagen2'];
if (!empty($prod['imagen3'])) $imagenes[] = $prod['imagen3'];

// Número de contacto (prioriza el del producto, sino el del vendedor)
$numero_contacto = !empty($prod['telefono_contacto']) ? $prod['telefono_contacto'] : $prod['vendedor_telefono'];
$whatsapp_url = !empty($numero_contacto) ? "https://wa.me/591" . preg_replace('/[^0-9]/', '', $numero_contacto) . "?text=Hola%2C%20estoy%20interesado%20en%20" . urlencode($prod['titulo']) : '#';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($prod['titulo']) ?> - LoppMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1e3b33; --accent: #e8a838; }
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; }
        .navbar-custom { background: white; padding: 12px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-decoration: none; }
        .logo span { color: var(--accent); }
        .product-card { background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .product-card .price { font-size: 2rem; font-weight: 800; color: var(--primary); }
        .product-card img { width: 100%; max-height: 400px; object-fit: contain; border-radius: 12px; }
        .product-card .thumbnails { display: flex; gap: 10px; margin-top: 10px; }
        .product-card .thumbnails img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; cursor: pointer; border: 2px solid transparent; }
        .product-card .thumbnails img:hover { border-color: var(--primary); }
        .btn-whatsapp { background: #25D366; color: white; border: none; padding: 12px 30px; border-radius: 40px; font-weight: 600; width: 100%; }
        .btn-whatsapp:hover { background: #1da851; color: white; }
        .estado-badge { padding: 4px 16px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .estado-nuevo { background: #d4edda; color: #155724; }
        .estado-como_nuevo { background: #cce5ff; color: #004085; }
        .estado-buen_estado { background: #fff3cd; color: #856404; }
        .estado-regular { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<nav class="navbar-custom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="index.php" class="logo">Lopp<span>Market</span></a>
            <div>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <a href="perfil/index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-user"></i></a>
                    <?php if ($_SESSION['usuario_rol'] == 'admin'): ?>
                        <a href="admin/index.php" class="btn btn-danger btn-sm"><i class="fas fa-cog"></i></a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-sm btn-outline-danger">Salir</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-secondary btn-sm">Ingresar</a>
                    <a href="registro.php" class="btn btn-primary btn-sm">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="product-card">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="index.php?categoria=<?= $prod['categoria_id'] ?>"><?= htmlspecialchars($prod['categoria_nombre']) ?></a></li>
                        <li class="breadcrumb-item active"><?= htmlspecialchars($prod['titulo']) ?></li>
                    </ol>
                </nav>

                
                <img src="imagenes/laptop.jpg" alt="Descripción de la imagen">


                

                <h2 class="mt-3"><?= htmlspecialchars($prod['titulo']) ?></h2>
                <div class="d-flex gap-2 mb-2">
                    <span class="estado-badge estado-<?= str_replace('_', '', $prod['estado']) ?>"><?= str_replace('_', ' ', $prod['estado']) ?></span>
                    <?php if ($prod['vendido']): ?>
                        <span class="estado-badge bg-secondary text-white">VENDIDO</span>
                    <?php endif; ?>
                </div>
                <div class="price">$<?= number_format($prod['precio'], 2) ?></div>
                <hr>
                <h6>Descripción</h6>
                <p><?= nl2br(htmlspecialchars($prod['descripcion'])) ?></p>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p><i class="fas fa-user me-2"></i><strong>Vendedor:</strong> <?= htmlspecialchars($prod['vendedor']) ?></p>
                        <p><i class="fas fa-calendar me-2"></i><strong>Publicado:</strong> <?= date('d/m/Y', strtotime($prod['fecha_publicacion'])) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><i class="fas fa-eye me-2"></i><strong>Visitas:</strong> <?= $prod['visitas'] ?? 0 ?></p>
                        <?php if (!empty($prod['vendedor_telefono'])): ?>
                            <p><i class="fas fa-phone me-2"></i><strong>Teléfono:</strong> <?= htmlspecialchars($prod['vendedor_telefono']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar de contacto -->
        <div class="col-lg-4">
            <div class="product-card">
                <h5><i class="fas fa-phone me-2"></i>Contactar al Vendedor</h5>
                <?php if (!empty($numero_contacto)): ?>
                    <p class="text-muted small">Presiona el botón para contactar por WhatsApp</p>
                    <a href="<?= $whatsapp_url ?>" target="_blank" class="btn-whatsapp">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp
                    </a>
                <?php else: ?>
                    <p class="text-muted">El vendedor no ha registrado un número de contacto.</p>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] != $prod['usuario_id']): ?>
                    <hr>
                    <p class="small text-muted">¿Prefieres enviar un mensaje directo?</p>
                    <a href="mailto:<?= htmlspecialchars($prod['vendedor_email'] ?? '') ?>" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-envelope me-2"></i>Enviar Email
                    </a>
                <?php endif; ?>
            </div>

            <?php if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $prod['usuario_id']): ?>
            <div class="product-card mt-3">
                <p class="text-muted">Este es tu producto.</p>
                <a href="perfil/editar_producto.php?id=<?= $prod['id'] ?>" class="btn btn-outline-primary w-100">Editar producto</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>