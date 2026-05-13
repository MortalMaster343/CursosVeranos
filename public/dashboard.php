<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../app/helpers/auth.php';
require __DIR__ . '/../app/models/Alumno.php';
require __DIR__ . '/../app/models/Solicitud.php';

// 🔐 validar sesión
verificarSesionUsuario();

$id = $_SESSION['id_solicitud'];

// 🔹 obtener datos
$solicitud = Solicitud::obtenerPorId($pdo, $id);

if (!$solicitud) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$alumnos = Alumno::obtenerActivos($pdo, $id);

// 👇 cargar vista
require __DIR__ . '/../views/dashboard/index.php';
