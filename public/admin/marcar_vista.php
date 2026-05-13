<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
verificarAdmin();

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("
        UPDATE notificaciones_admin 
        SET visto = 1 
        WHERE id = ?
    ");
    $stmt->execute([$id]);
}

header("Location: dashboard.php");
exit;