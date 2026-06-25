<?php
session_start();
require_once '../conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] == 'cliente') {
    header("Location: ../index.php");
    exit();
}

$error = '';
$exito = '';

// Obtener categorías
$categorias = $conexion->query("SELECT * FROM categorias ORDER BY nombre");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $categoria_id = $_POST['categoria_id'];
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $estado = $_POST['estado'];
    $telefono_contacto = trim($_POST['telefono_contacto']);
    
    if (empty($titulo) || empty($descripcion) || $precio <= 0) {
        $error = "Todos los campos son obligatorios y el precio debe ser mayor a 0";
    } else {
        // Procesar imágenes
        $imagenes = [];
        $upload_dir = '../assets/uploads/';
        if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
        
        for ($i = 1; $i <= 3; $i++) {
            if (isset($_FILES['imagen' . $i]) && $_FILES['imagen' . $i]['error'] == 0) {
                $ext = pathinfo($_FILES['imagen' . $i]['name'], PATHINFO_EXTENSION);
                $nombre = time() . '_' . $i . '.' . $ext;
                if (move_uploaded_file($_FILES['imagen' . $i]['tmp_name'], $upload_dir . $nombre)) {
                    $imagenes[] = $nombre;
                }
            }
        }
        
        // Asegurar al menos una imagen
        while (count($imagenes) < 3) $imagenes[] = null;
        
        $stmt = $conexion->prepare("INSERT INTO productos (usuario_id, categoria_id, titulo, descripcion, precio, estado, imagen1, imagen2, imagen3, telefono_contacto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissdsssss", $_SESSION['usuario_id'], $categoria_id, $titulo, $descripcion, $precio, $estado, $imagenes[0], $imagenes[1], $imagenes[2], $telefono_contacto);
        
        if ($stmt->execute()) {
            $exito = "¡Producto publicado exitosamente!";
        } else {
            $error = "Error al publicar";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar Producto - LoppMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; }
        .navbar-custom { background: white; padding: 12px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .logo { font-size: 1.5rem; font-weight: 800; color: #1e3b33; text-decoration: none; }
        .logo span { color: #e8a838; }
        .form-card { background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); max-width: 700px; margin: 30px auto; }
        .btn-publicar { background: #1e3b33; color: white; border: none; padding: 12px; border-radius: 40px; font-weight: 600; width: 100%; }
        .btn-publicar:hover { background: #0f2c25; color: white; }
        .upload-area { border: 2px dashed #dce3e9; border-radius: 12px; padding: 15px; text-align: center; cursor: pointer; }
        .upload-area:hover { border-color: #1e3b33; }
        .preview { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
        .preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid #e8ecf0; }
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
        <h3 class="fw-bold"><i class="fas fa-plus-circle me-2" style="color:#e8a838;"></i>Publicar Producto</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($exito): ?>
            <div class="alert alert-success"><?= $exito ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-bold">Título</label>
                <input type="text" class="form-control" name="titulo" placeholder="Ej: Laptop HP Pavilion" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Descripción</label>
                <textarea class="form-control" name="descripcion" rows="4" placeholder="Describe tu producto..." required></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Categoría</label>
                    <select class="form-select" name="categoria_id" required>
                        <option value="">Seleccionar</option>
                        <?php while($cat = $categorias->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Precio (Bs)</label>
                    <input type="number" class="form-control" name="precio" step="0.01" min="0.01" placeholder="0.00" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Estado</label>
                <select class="form-select" name="estado" required>
                    <option value="nuevo">Nuevo</option>
                    <option value="como_nuevo" selected>Como Nuevo</option>
                    <option value="buen_estado">Buen Estado</option>
                    <option value="regular">Regular</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Teléfono de Contacto</label>
                <input type="text" class="form-control" name="telefono_contacto" placeholder="Ej: 71234567" value="<?= $_SESSION['usuario_telefono'] ?? '' ?>">
                <small class="text-muted">Este número aparecerá en el producto para que los compradores te contacten.</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Imágenes</label>
                <div class="row g-2">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="col-md-4">
                        <div class="upload-area" onclick="document.getElementById('imagen<?= $i ?>').click()">
                            <i class="fas fa-image" style="font-size:1.5rem;"></i>
                            <p class="mb-0 small">Imagen <?= $i ?></p>
                            <input type="file" id="imagen<?= $i ?>" name="imagen<?= $i ?>" accept="image/*" style="display:none" onchange="previewImage(this, 'preview<?= $i ?>')">
                            <div id="preview<?= $i ?>" class="preview"></div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
                <small class="text-muted">Sube hasta 3 imágenes (JPG, PNG)</small>
            </div>

            <button type="submit" class="btn-publicar"><i class="fas fa-cloud-upload-alt me-2"></i>Publicar Producto</button>
        </form>
    </div>
</div>

<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            preview.appendChild(img);
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>