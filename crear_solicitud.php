<?php
session_start();
include 'config/connexion.php';

// 1. Validar login
if (!isset($_SESSION['usuario']['id'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario']['id'];

// 2. Validar que venga un libro
if (!isset($_GET['id_libro']) || empty($_GET['id_libro'])) {
    header("Location: index.php?mensaje=error");
    exit;
}

$id_libro = intval($_GET['id_libro']);

// 3. Verificar si el usuario ya tiene una solicitud pendiente del mismo libro
$stmt = $conexion->prepare("
    SELECT id FROM solicitudes 
    WHERE usuario_id = :usuario_id 
      AND libro_id = :libro_id 
      AND estado = 'pendiente'
    LIMIT 1
");
$stmt->execute([
    ':usuario_id' => $id_usuario,
    ':libro_id' => $id_libro
]);

if ($stmt->fetch()) {
    header("Location: mis-prestamos.php?mensaje=ya_solicitado");
    exit;
}

// 4. Insertar nueva solicitud
$stmt = $conexion->prepare("
    INSERT INTO solicitudes (usuario_id, libro_id, observaciones, estado, fecha_solicitud)
    VALUES (:usuario_id, :libro_id, '', 'pendiente', NOW())
");

$stmt->execute([
    ':usuario_id' => $id_usuario,
    ':libro_id' => $id_libro
]);

// 5. Redirigir con mensaje
header("Location: mis-prestamos.php?mensaje=solicitud_enviada");
exit;

?>
