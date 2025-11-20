<?php
session_start();
include '../../config/connexion.php';

// Validar admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'administrador') {
    header("Location: ../../index.php");
    exit;
}

$id = $_GET['id'] ?? null;
$accion = $_GET['accion'] ?? null;

// Validación
if (!$id || !in_array($accion, ['aprobar', 'rechazar'])) {
    header('Location: index.php');
    exit;
}

$id = intval($id);

// Buscar solicitud
$stmt = $conexion->prepare("
    SELECT usuario_id, libro_id 
    FROM solicitudes 
    WHERE id = :id
");
$stmt->execute([':id' => $id]);
$solicitud = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$solicitud) {
    header("Location: index.php?error=no_encontrado");
    exit;
}

$usuario_id = $solicitud['usuario_id'];
$libro_id = $solicitud['libro_id'];

// Estado final
$estado = ($accion === 'aprobar') ? 'aprobado' : 'rechazado';

// Actualizar solicitud
$conexion->prepare("
    UPDATE solicitudes SET estado = :estado WHERE id = :id
")->execute([
    ':estado' => $estado,
    ':id'     => $id
]);

// Si se aprueba, crear préstamo y descontar stock
if ($accion === 'aprobar') {

    // Crear préstamo real
    $conexion->prepare("
        INSERT INTO prestamos (usuario_id, libro_id, fecha_prestamo, fecha_devolucion, estado)
        VALUES (:usuario_id, :libro_id, NOW(), DATE_ADD(NOW(), INTERVAL 15 DAY), 'activo')
    ")->execute([
        ':usuario_id' => $usuario_id,
        ':libro_id'   => $libro_id
    ]);

    // Descontar stock
    $conexion->prepare("
        UPDATE libros 
        SET cantidad_disponible = cantidad_disponible - 1
        WHERE id = :libro_id
    ")->execute([':libro_id' => $libro_id]);
}

header("Location: index.php?msg=ok");
exit;
?>
