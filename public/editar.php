<?php
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../config.php';
require '../app/models/Solicitud.php';
require '../app/models/Alumno.php';

verificarSesionUsuario();

$id = $_GET['id'];

// 🔹 obtener datos
$solicitud = Solicitud::obtenerPorId($pdo, $id);
$alumnos = Alumno::obtenerActivos($pdo, $id);

// 🔹 enviar a vista
require '../views/solicitud/editar.php';