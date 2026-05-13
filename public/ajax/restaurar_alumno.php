<?php
require '../../config.php';
session_start();

if (!isset($_SESSION['id_solicitud'])) {
    exit("No autorizado");
}

$id = $_POST['id_alumno'] ?? null;

if (!$id) exit("ID inválido");

$pdo->beginTransaction();

try {

    // activar alumno
    $stmt = $pdo->prepare("
        UPDATE alumnos_verano SET activo = 1 WHERE id_alumno = ?
    ");
    $stmt->execute([$id]);

    // eliminar registro de baja
    $stmt = $pdo->prepare("
        DELETE FROM bajas_alumnos WHERE id_alumno = ?
    ");
    $stmt->execute([$id]);

    $pdo->commit();

    echo "ok";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "error";
}