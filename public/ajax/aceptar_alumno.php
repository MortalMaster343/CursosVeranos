<?php

require '../../config.php';
require '../../app/helpers/auth.php';

verificarSesionUsuario();

$id = $_POST['id'] ?? null;

if (!$id) {
    exit("ID inválido");
}

$stmt = $pdo->prepare("
    UPDATE alumnos_verano
    SET estatus='Aceptado'
    WHERE id_alumno=?
");

$stmt->execute([$id]);

echo "ok";