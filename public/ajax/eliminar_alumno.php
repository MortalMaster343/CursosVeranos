<?php
require '../../config.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['id_solicitud'])) {
    echo json_encode(["status" => "error", "msg" => "No autorizado"]);
    exit;
}

$id_alumno = $_POST['id_alumno'] ?? null;
$motivo = trim($_POST['motivo'] ?? '');

if (!$id_alumno || empty($motivo)) {
    echo json_encode(["status" => "error", "msg" => "Datos incompletos"]);
    exit;
}

// Obtener alumno
$stmt = $pdo->prepare("SELECT * FROM alumnos_verano WHERE id_alumno = ?");
$stmt->execute([$id_alumno]);

$alumno = $stmt->fetch();

if (!$alumno) {
    echo json_encode(["status" => "error", "msg" => "Alumno no encontrado"]);
    exit;
}

$pdo->beginTransaction();

try {

    // Guardar historial
    $stmt = $pdo->prepare("
        INSERT INTO bajas_alumnos (id_alumno, id_solicitud, motivo)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $id_alumno,
        $alumno['id_solicitud'],
        $motivo
    ]);

    // Marcar como inactivo
    $stmt = $pdo->prepare("
        UPDATE alumnos_verano SET activo = 0 WHERE id_alumno = ?
    ");

    $stmt->execute([$id_alumno]);

    $pdo->commit();

    echo json_encode([
        "status" => "ok",
        "msg" => "Alumno dado de baja correctamente"
    ]);
    exit;

} catch (Exception $e) {

    $pdo->rollBack();

    echo json_encode([
        "status" => "error",
        "msg" => $e->getMessage()
    ]);
    exit;
}