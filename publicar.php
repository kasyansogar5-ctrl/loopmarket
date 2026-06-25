<?php require_once 'config.php';

if (!estaAutenticado()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['usuario_id'];
$error = $exito = '';
$producto = null;

// ELIMINAR PRODUCTO
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $conexion->query("DELETE FROM productos WHERE id = $id AND usuario_id = $user_id");
    header("Location: perfil.php");
    exit();
}

// EDITAR - Obtener datos
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $r = $conexion->query("SELECT * FROM productos WHERE id = $id AND usuario_id = $user_id");
    $producto = $r->fetch_assoc();
    if (!$producto) {
        header("Location: perfil.php");
        exit();
    }
}

// GUARDAR (Crear o Editar)
if ($_POST) {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $categoria = (int)($_POST['categoria'] ?? 0);
    $estado = $_POST['estado'] ?? 'buen_estado';
    $id_editar = (int)($_POST['id_editar'] ?? 0);
    
    if (!$titulo || $precio <= 0 || $categoria <= 0) {
        $error = "Completa todos los campos obligatorios";
    } else {
        $imagen = $producto['imagen'] ?? 'default.jpg';
        
        // Subir imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nombre_img = time() . '.' . $ext;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], "uploads/productos/$nombre_img")) {
                if ($imagen && $imagen != 'default.jpg') @unlink("uploads/productos/$imagen");
                $imagen = $nombre_img;
            }
        }
        
        if ($id_editar > 0) {
            // Editar
            $conexion->query("UPDATE productos SET 
                titulo='$titulo', descripcion='$descripcion', precio=$precio, 
                categoria_id=$categoria, estado='$estado', imagen='$imagen' 
                WHERE id = $id_editar AND usuario_id = $user_id");
            $exito = "Producto actualizado";
            $producto = null;
        } else {
            // Crear nuevo
            $conexion->query("INSERT INTO productos (usuario_id, titulo, descripcion, precio, categoria_id, estado, imagen) 
                             VALUES ($user_id, '$titulo', '$descripcion', $precio, $categoria, '$estado', '$imagen')");
            $exito = "¡Producto publicado!";
        }
    }
}

$categorias = obtenerCategorias();
$es_edicion = $producto !== null;
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Publicar</title><link rel="stylesheet" href="style.css"></head>
<body>
    <nav class="navbar">
        <div class="logo">🛒 <span>Lopp</span>Market</div>
        <div class="nav-links">
            <a href="index.php">Inicio</a>
            <a href="perfil.php">Mi Perfil</a>
            <a href="logout.php">Salir</a>
        </div>
    </nav>
    
    <div class="container">
        <div class="form-publicar">
            <h2><?= $es_edicion ? '✏️ Editar Producto' : '📦 Publicar Producto' ?></h2>
            
            <?php if($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
            <?php if($exito): ?><div class="alert alert-success"><?= $exito ?></div><?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <?php if($es_edicion): ?>
                    <input type="hidden" name="id_editar" value="<?= $producto['id'] ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Título *</label>
                    <input type="text" name="titulo" value="<?= htmlspecialchars($producto['titulo'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="4"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Precio (Bs) *</label>
                    <input type="number" name="precio" step="0.01" value="<?= $producto['precio'] ?? '' ?>" required>
                </div>
                <div class="form-group">
                    <label>Categoría *</label>
                    <select name="categoria" required>
                        <option value="">Selecciona</option>
                        <?php while($c = $categorias->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>" <?= isset($producto['categoria_id']) && $producto['categoria_id'] == $c['id'] ? 'selected' : '' ?>>
                                <?= $c['icono'] ?> <?= $c['nombre'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado">
                        <option value="nuevo" <?= isset($producto['estado']) && $producto['estado'] == 'nuevo' ? 'selected' : '' ?>>Nuevo</option>
                        <option value="como_nuevo" <?= isset($producto['estado']) && $producto['estado'] == 'como_nuevo' ? 'selected' : '' ?>>Como Nuevo</option>
                        <option value="buen_estado" <?= isset($producto['estado']) && $producto['estado'] == 'buen_estado' ? 'selected' : '' ?>>Buen Estado</option>
                        <option value="aceptable" <?= isset($producto['estado']) && $producto['estado'] == 'aceptable' ? 'selected' : '' ?>>Aceptable</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Imagen</label>
                    <?php if($es_edicion && ($producto['imagen'] ?? '') && $producto['imagen'] != 'default.jpg'): ?>
                        <p style="font-size:0.8rem;">Imagen actual: <?= $producto['imagen'] ?></p>
                    <?php endif; ?>
                    <input type="file" name="imagen" accept="image/*">
                </div>
                <button type="submit" class="btn-submit" style="width:100%;">
                    <?= $es_edicion ? '💾 Actualizar' : '📤 Publicar' ?>
                </button>
            </form>
        </div>
    </div>
</body>
</html>