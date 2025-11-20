<?php
session_start();
include '../../config/connexion.php';

// Validar administrador
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo_usuario'] !== 'administrador') {
    header("Location: ../../index.php");
    exit;
}

// Obtener solicitudes desde la tabla correcta: solicitudes
$stmt = $conexion->prepare("
    SELECT s.id,
           u.nombre AS usuario,
           l.titulo AS libro,
           s.estado,
           s.fecha_solicitud
    FROM solicitudes s
    JOIN usuarios u ON s.usuario_id = u.id
    JOIN libros l ON s.libro_id = l.id
    ORDER BY s.fecha_solicitud DESC
");

$stmt->execute();
$solicitudes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include __DIR__ . '/../../includes/header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Solicitudes de préstamos</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

  <h1 class="text-2xl font-bold mb-4">Solicitudes de préstamos</h1>

  <table class="w-full bg-white rounded shadow">
    <tr class="bg-blue-600 text-white text-left">
      <th class="p-3">Usuario</th>
      <th class="p-3">Libro</th>
      <th class="p-3">Fecha</th>
      <th class="p-3">Estado</th>
      <th class="p-3">Acciones</th>
    </tr>

    <?php foreach ($solicitudes as $s): ?>
      <tr class="border-b">
        <td class="p-3"><?= htmlspecialchars($s['usuario']) ?></td>
        <td class="p-3"><?= htmlspecialchars($s['libro']) ?></td>
        <td class="p-3"><?= $s['fecha_solicitud'] ?></td>
        <td class="p-3 capitalize"><?= htmlspecialchars($s['estado']) ?></td>

        <td class="p-3">
          <?php if ($s['estado'] === 'pendiente'): ?>
            <a href="procesar.php?id=<?= $s['id'] ?>&accion=aprobar" class="text-green-600 font-bold">Aprobar</a> |
            <a href="procesar.php?id=<?= $s['id'] ?>&accion=rechazar" class="text-red-600 font-bold">Rechazar</a>
          <?php else: ?>
            —
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>

  </table>

</body>
</html>
