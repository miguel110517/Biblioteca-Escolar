<?php
session_start();
include 'config/connexion.php';

// Validar sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario']['id'];

/* =====================================================
   1. SOLICITUDES PENDIENTES, APROBADAS O RECHAZADAS
   ===================================================== */
$solicitudes_query = $conexion->prepare("
    SELECT s.id, l.titulo, s.estado, s.fecha_solicitud 
    FROM solicitudes s
    INNER JOIN libros l ON s.libro_id = l.id
    WHERE s.usuario_id = :id_usuario
    ORDER BY s.fecha_solicitud DESC
");
$solicitudes_query->execute([':id_usuario' => $id_usuario]);
$solicitudes = $solicitudes_query->fetchAll(PDO::FETCH_ASSOC);

/* =====================================================
   2. HISTORIAL DE PRÉSTAMOS (ACTIVOS O DEVUELTOS)
   ===================================================== */
$historial_query = $conexion->prepare("
    SELECT p.id, l.titulo, p.fecha_prestamo, 
           p.fecha_devolucion, p.fecha_devolucion_real, p.estado
    FROM prestamos p
    INNER JOIN libros l ON p.libro_id = l.id
    WHERE p.usuario_id = :id_usuario
    ORDER BY p.fecha_prestamo DESC
");
$historial_query->execute([':id_usuario' => $id_usuario]);
$prestamos = $historial_query->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Préstamos</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Mis Préstamos</h1>

    <!-- MENSAJES -->
    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == "solicitud_enviada"): ?>
        <p class="bg-green-100 text-green-700 p-3 rounded">📚 ¡Solicitud enviada correctamente!</p>
    <?php endif; ?>

    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == "ya_solicitado"): ?>
        <p class="bg-yellow-100 text-yellow-700 p-3 rounded">⚠️ Ya tienes una solicitud pendiente de este libro.</p>
    <?php endif; ?>

    <!-- SOLICITUDES -->
    <h2 class="text-2xl font-semibold mt-6 mb-3">Solicitudes</h2>

    <?php if (count($solicitudes) == 0): ?>
        <p class="text-gray-600">No tienes solicitudes aún.</p>
    <?php else: ?>
        <div class="bg-white shadow rounded p-4">
        <?php foreach ($solicitudes as $s): ?>
            <div class="border-b py-3">
                <p><strong>Libro:</strong> <?= $s['titulo'] ?></p>

                <p><strong>Estado:</strong> 
                    <?php if ($s['estado'] == 'pendiente'): ?>
                        <span class="text-yellow-500">Pendiente</span>
                    <?php elseif ($s['estado'] == 'aprobado'): ?>
                        <span class="text-green-600">Aprobado</span>
                    <?php else: ?>
                        <span class="text-red-600">Rechazado</span>
                    <?php endif; ?>
                </p>

                <p><strong>Fecha:</strong> <?= $s['fecha_solicitud'] ?></p>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>


    <!-- HISTORIAL -->
    <h2 class="text-2xl font-semibold mt-8 mb-3">Historial de Préstamos</h2>

    <?php if (count($prestamos) == 0): ?>
        <p class="text-gray-600">No has realizado ningún préstamo todavía.</p>
    <?php else: ?>
        <div class="bg-white shadow rounded p-4">
        <?php foreach ($prestamos as $p): ?>
            <div class="border-b py-3">
                <p><strong>Libro:</strong> <?= $p['titulo'] ?></p>

                <p><strong>Fecha préstamo:</strong> <?= $p['fecha_prestamo'] ?></p>

                <p><strong>Fecha devolución:</strong> <?= $p['fecha_devolucion'] ?></p>

                <p><strong>Estado:</strong> 
                    <?php if ($p['estado'] == 'activo'): ?>
                        <span class="text-blue-500">Activo</span>
                    <?php elseif ($p['estado'] == 'devuelto'): ?>
                        <span class="text-green-600">Devuelto</span>
                    <?php else: ?>
                        <span class="text-red-600">Anulado</span>
                    <?php endif; ?>
                </p>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
