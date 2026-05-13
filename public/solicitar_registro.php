<?php
// public/solicitar_registro.php
require_once __DIR__ . '/../config.php';
$id_curso = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $solicitud_id = $_POST['solicitud_id'];
    $nombre = limpiar($_POST['nombre']);
    $no_control = limpiar($_POST['no_control']);

    $sql = "INSERT INTO alumnos (solicitud_id, nombre, no_control, estatus) VALUES (?, ?, ?, 'Pendiente')";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$solicitud_id, $nombre, $no_control])) {
        header("Location: cursos_disponibles.php?msg=solicitud_enviada");
        exit;
    }
}
include __DIR__ . '/../views/layout/header.php';
?>

<div class="container mt-4">
    <div class="col-md-5 mx-auto card p-4">
        <h4>Registro de Interesado</h4>
        <form method="POST">
            <input type="hidden" name="solicitud_id" value="<?= htmlspecialchars($id_curso) ?>">
            <div class="mb-3">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Número de Control</label>
                <input type="text" name="no_control" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Enviar Solicitud</button>
        </form>
    </div>
</div>