<?php
session_start();

$conexion = new mysqli('localhost', 'root', '', 'loppmarket');
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}


function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

function esAdmin() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
}

function esVendedor() {
    return isset($_SESSION['usuario_rol']) && ($_SESSION['usuario_rol'] === 'vendedor' || $_SESSION['usuario_rol'] === 'admin');
}

function formatearPrecio($p) {
    return '$' . number_format($p, 2);
}

function getEstadoLabel($e) {
    $estados = ['nuevo'=>'Nuevo', 'como_nuevo'=>'Como Nuevo', 'buen_estado'=>'Buen Estado', 'aceptable'=>'Aceptable'];
    return $estados[$e] ?? $e;
}

function getEstadoBadge($e) {
    $badges = ['nuevo'=>'#28a745', 'como_nuevo'=>'#17a2b8', 'buen_estado'=>'#ffc107', 'aceptable'=>'#dc3545'];
    return $badges[$e] ?? '#6c757d';
}

function obtenerCategorias() {
    global $conexion;
    return $conexion->query("SELECT * FROM categorias ORDER BY nombre");
}

function obtenerProductos($filtros = []) {
    global $conexion;
    $sql = "SELECT p.*, u.nombre as vendedor, c.nombre as cat_nombre 
            FROM productos p 
            JOIN usuarios u ON p.usuario_id = u.id 
            JOIN categorias c ON p.categoria_id = c.id 
            WHERE 1=1";
    
    if (!empty($filtros['categoria'])) $sql .= " AND p.categoria_id = " . (int)$filtros['categoria'];
    if (!empty($filtros['estado'])) $sql .= " AND p.estado = '" . $conexion->real_escape_string($filtros['estado']) . "'";
    if (!empty($filtros['precio_min'])) $sql .= " AND p.precio >= " . (float)$filtros['precio_min'];
    if (!empty($filtros['precio_max'])) $sql .= " AND p.precio <= " . (float)$filtros['precio_max'];
    if (!empty($filtros['busqueda'])) {
        $bus = $conexion->real_escape_string($filtros['busqueda']);
        $sql .= " AND (p.titulo LIKE '%$bus%' OR p.descripcion LIKE '%$bus%')";
    }
    
    return $conexion->query($sql . " ORDER BY p.fecha_publicacion DESC");
}

function obtenerProducto($id) {
    global $conexion;
    $id = (int)$id;
    $r = $conexion->query("SELECT p.*, u.nombre as vendedor, u.email as email_vendedor 
                           FROM productos p JOIN usuarios u ON p.usuario_id = u.id 
                           WHERE p.id = $id");
    return $r->fetch_assoc();
}

function obtenerMisProductos($user_id) {
    global $conexion;
    $user_id = (int)$user_id;
    return $conexion->query("SELECT p.*, c.nombre as cat_nombre 
                            FROM productos p JOIN categorias c ON p.categoria_id = c.id 
                            WHERE p.usuario_id = $user_id ORDER BY p.fecha_publicacion DESC");
}

function obtenerCompras($user_id) {
    global $conexion;
    $user_id = (int)$user_id;
    return $conexion->query("SELECT c.*, p.titulo as producto, u.nombre as vendedor 
                            FROM compras c 
                            JOIN productos p ON c.producto_id = p.id 
                            JOIN usuarios u ON p.usuario_id = u.id 
                            WHERE c.comprador_id = $user_id 
                            ORDER BY c.fecha_compra DESC");
}

function obtenerVentas($user_id) {
    global $conexion;
    $user_id = (int)$user_id;
    return $conexion->query("SELECT c.*, p.titulo as producto, u.nombre as comprador 
                            FROM compras c 
                            JOIN productos p ON c.producto_id = p.id 
                            JOIN usuarios u ON c.comprador_id = u.id 
                            WHERE p.usuario_id = $user_id 
                            ORDER BY c.fecha_compra DESC");
}

function obtenerTodosUsuarios() {
    global $conexion;
    return $conexion->query("SELECT * FROM usuarios ORDER BY fecha_registro DESC");
}
?>