<?php
session_start();
include 'config/connexion.php';

// Verificar que sea estudiante
if (!isset($_SESSION['usuario']['id']) || $_SESSION['usuario']['tipo_usuario'] !== 'estudiante') {
    header('Location: index.php');
    exit;
}

$id_usuario = $_SESSION['usuario']['id'];

// -----------------------------
// 1. Capturar libro desde GET
// -----------------------------
$libro_seleccionado = $_GET['id_libro'] ?? null;

// Traer todos los libros disponibles
$stmt = $conexion->query("SELECT id, titulo FROM libros WHERE estado='activo' AND cantidad_disponible > 0");
$libros = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $libro_id = $_POST['libro_id'];
    $observaciones = trim($_POST['observaciones'] ?? '');

    // Insertar solicitud
    $stmt = $conexion->prepare("
        INSERT INTO solicitudes (usuario_id, libro_id, observaciones, estado, fecha_solicitud)
        VALUES (:usuario_id, :libro_id, :observaciones, 'pendiente', NOW())
    ");
    
    $stmt->execute([
        ':usuario_id' => $id_usuario,
        ':libro_id' => $libro_id,
        ':observaciones' => $observaciones
    ]);

    echo "<script>alert('Solicitud enviada correctamente'); window.location='mis-prestamos.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Solicitar libro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">
  <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-lg font-bold mb-4">Solicitar préstamo de libro</h2>

    <form method="POST">

      <!-- Si llega id_libro desde el botón PRESTAR -->
      <?php if ($libro_seleccionado): ?>

        <label class="block mb-2 font-semibold">Libro seleccionado:</label>

        <select name="libro_id" class="w-full border p-2 mb-4 rounded bg-gray-100 cursor-not-allowed" readonly>
            <?php foreach($libros as $libro): ?>
                <option value="<?= $libro['id'] ?>" <?= ($libro['id'] == $libro_seleccionado ? 'selected' : '') ?>>
                    <?= htmlspecialchars($libro['titulo']) ?>
                </option>
            <?php endforeach; ?>
        </select>

      <?php else: ?>

        <!-- Si el usuario entra sin seleccionar un libro -->
        <label class="block mb-2 font-semibold">Selecciona un libro:</label>
        <select name="libro_id" class="w-full border p-2 mb-4 rounded" required>
            <option value="">Selecciona un libro</option>
            <?php foreach($libros as $libro): ?>
                <option value="<?= $libro['id'] ?>"><?= htmlspecialchars($libro['titulo']) ?></option>
            <?php endforeach; ?>
        </select>

      <?php endif; ?>

      <label class="block mb-2">Observaciones (opcional):</label>
      <textarea name="observaciones" class="w-full border p-2 mb-4 rounded"></textarea>

      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
        Enviar solicitud
      </button>

    </form>
  </div>
</body>
</html>
