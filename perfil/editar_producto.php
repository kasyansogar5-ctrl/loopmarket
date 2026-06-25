<?php
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] == 'cliente') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Verificar que el producto pertenezca al usuario
$stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['usuario_id']);
$stmt->execute();
$prod = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$prod) {
    header("Location: index.php");
    exit();
}

$error = '';
$exito = '';
$categorias = $conexion->query("SELECT * FROM categorias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $categoria_id = $_POST['categoria_id'];
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $estado = $_POST['estado'];
    $telefono_contacto = trim($_POST['telefono_contacto']);
    
    // Mantener imágenes existentes
    $imagen1 = $prod['imagen1'];
    $imagen2 = $prod['imagen2'];
    $imagen3 = $prod['imagen3'];
    
    $upload_dir = '../assets/uploads/';
    if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
    
    // Procesar nuevas imágenes
    for ($i = 1; $i <= 3; $i++) {
        if (isset($_FILES['imagen' . $i]) && $_FILES['imagen' . $i]['error'] == 0) {
            $ext = pathinfo($_FILES['imagen' . $i]['name'], PATHINFO_EXTENSION);
            $nombre = time() . '_' . $i . '.' . $ext;
            if (move_uploaded_file($_FILES['imagen' . $i]['tmp_name'], $upload_dir . $nombre)) {
                ${'imagen' . $i} = $nombre;
            }
        }
    }
    
    $stmt = $conexion->prepare("UPDATE productos SET categoria_id = ?, titulo = ?, descripcion = ?, precio = ?, estado = ?, imagen1 = ?, imagen2 = ?, imagen3 = ?, telefono_contacto = ? WHERE id = ?");
    $stmt->bind_param("issdsssssi", $categoria_id, $titulo, $descripcion, $precio, $estado, $imagen1, $imagen2, $imagen3, $telefono_contacto, $id);
    
    if ($stmt->execute()) {
        $exito = "Producto actualizado";
        // Actualizar datos locales
        $prod['titulo'] = $titulo;
        $prod['descripcion'] = $descripcion;
        $prod['precio'] = $precio;
        $prod['estado'] = $estado;
        $prod['categoria_id'] = $categoria_id;
        $prod['imagen1'] = $imagen1;
        $prod['imagen2'] = $imagen2;
        $prod['imagen3'] = $imagen3;
        $prod['telefono_contacto'] = $telefono_contacto;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - LoppMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; }
        .navbar-custom { background: white; padding: 12px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo { font-size: 1.5rem; font-weight: 800; color: #1e3b33; text-decoration: none; }
        .logo span { color: #e8a838; }
        .form-card { background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); max-width: 700px; margin: 30px auto; }
        .btn-actualizar { background: #1e3b33; color: white; border: none; padding: 12px; border-radius: 40px; font-weight: 600; width: 100%; }
        .btn-actualizar:hover { background: #0f2c25; color: white; }
        .preview { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
        .preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid #e8ecf0; }
        .current-img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid #1e3b33; }
    </style>
</head>
<body>

<nav class="navbar-custom">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="../index.php" class="logo">Lopp<span>Market</span></a>
            <div>
                <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left"></i> Perfil</a>
                <a href="../logout.php" class="btn btn-danger btn-sm">Salir</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <div class="form-card">
        <h3 class="fw-bold"><i class="fas fa-edit me-2" style="color:#e8a838;"></i>Editar Producto</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($exito): ?>
            <div class="alert alert-success"><?= $exito ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-bold">Título</label>
                <input type="text" class="form-control" name="titulo" value="<?= htmlspecialchars($prod['titulo']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Descripción</label>
                <textarea class="form-control" name="descripcion" rows="4" required><?= htmlspecialchars($prod['descripcion']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Categoría</label>
                    <select class="form-select" name="categoria_id" required>
                        <?php while($cat = $categorias->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $prod['categoria_id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['nombre']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Precio (Bs)</label>
                    <input type="number" class="form-control" name="precio" step="0.01" min="0.01" value="<?= $prod['precio'] ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Estado</label>
                <select class="form-select" name="estado" required>
                    <option value="nuevo" <?= $prod['estado'] == 'nuevo' ? 'selected' : '' ?>>Nuevo</option>
                    <option value="como_nuevo" <?= $prod['estado'] == 'como_nuevo' ? 'selected' : '' ?>>Como Nuevo</option>
                    <option value="buen_estado" <?= $prod['estado'] == 'buen_estado' ? 'selected' : '' ?>>Buen Estado</option>
                    <option value="regular" <?= $prod['estado'] == 'regular' ? 'selected' : '' ?>>Regular</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Teléfono de Contacto</label>
                <input type="text" class="form-control" name="telefono_contacto" value="<?= htmlspecialchars($prod['telefono_contacto'] ?? '') ?>" placeholder="Ej: 71234567">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Imágenes</label>
                <div class="row g-2">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="col-md-4">
                        <p class="small mb-1">Imagen <?= $i ?></p>
                        <?php if (!empty($prod['imagen' . $i])): ?>
                            <img src="../assets/uploads/<?= $prod['imagen' . $i] ?>" class="current-img mb-2">
                        <?php endif; ?>
                        <input type="file" class="form-control" name="imagen<?= $i ?>" accept="image/*">
                        <small class="text-muted">Dejar vacío para mantener la actual</small>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <button type="submit" class="btn-actualizar"><i class="fas fa-save me-2"></i>Actualizar Producto</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>