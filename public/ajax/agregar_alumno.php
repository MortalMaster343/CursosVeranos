<?php
require '../../config.php';
session_start();

if (!isset($_SESSION['id_solicitud'])) {
    exit("No autorizado");
}

$id = $_SESSION['id_solicitud'];

$control = $_POST['no_control'];
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];

// Validación básica
if (!$control || !$nombre || !$telefono) {
    exit("Datos incompletos");
}

// Verificar duplicado
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM alumnos_verano 
    WHERE id_solicitud = ? AND no_control = ? AND activo = 1
");
$stmt->execute([$id, $control]);

if ($stmt->fetchColumn() > 0) {
    exit("Alumno ya registrado");
}

// Insertar
$stmt = $pdo->prepare("
    INSERT INTO alumnos_verano (id_solicitud, no_control, nombre_completo, telefono)
    VALUES (?, ?, ?, ?)
");

$stmt->execute([$id, $control, $nombre, $telefono]);

echo "ok";