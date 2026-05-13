<?php
require '../../config.php';
session_start();

header('Content-Type: application/json');

$id = $_POST['id_solicitud'] ?? null;

$stmt = $pdo->prepare("SELECT folio_dep FROM solicitudes_verano WHERE id_solicitud = ?");
$stmt->execute([$id]);
$solicitud = $stmt->fetch();

$folio = $solicitud['folio_dep'] ?? 'SIN-FOLIO';

if (!$id) {
    echo json_encode(["status" => "error", "msg" => "ID inválido"]);
    exit;
}

// 🔥 validar arrays
if (!isset($_POST['no_control']) || !is_array($_POST['no_control'])) {
    echo json_encode(["status" => "error", "msg" => "Datos incompletos"]);
    exit;
}

$pdo->beginTransaction();

try {

    // 🔹 actualizar solicitud
    $stmt = $pdo->prepare("
        UPDATE solicitudes_verano SET
        nombre_asignatura = ?,
        clave_asignatura = ?,
        carrera = ?,
        actualizado_en = NOW()
        WHERE id_solicitud = ?
    ");

    $stmt->execute([
        $_POST['nombre_asignatura'],
        $_POST['clave_asignatura'],
        $_POST['carrera'],
        $id
    ]);

    // 🔥 detectar nuevos alumnos
    $nuevos = [];

    foreach ($_POST['no_control'] as $i => $control) {

        $id_alumno = $_POST['id_alumno'][$i] ?? null;

        if (!empty($id_alumno)) {

            // UPDATE
            $stmt = $pdo->prepare("
                UPDATE alumnos_verano
                SET no_control=?, nombre_completo=?, telefono=?
                WHERE id_alumno=?
            ");

            $stmt->execute([
                $control,
                $_POST['nombre'][$i],
                $_POST['telefono'][$i],
                $id_alumno
            ]);

        } else {

            // INSERT
            $stmt = $pdo->prepare("
                INSERT INTO alumnos_verano 
                (id_solicitud, no_control, nombre_completo, telefono, activo)
                VALUES (?, ?, ?, ?, 1)
            ");

            $stmt->execute([
                $id,
                $control,
                $_POST['nombre'][$i],
                $_POST['telefono'][$i]
            ]);

            // 🟢 guardar ID del nuevo alumno
            $nuevos[] = $pdo->lastInsertId();
        }
    }

    // 🔥 guardar nuevos en sesión (para highlight)
    $_SESSION['nuevos_alumnos'] = $nuevos;

    // 🔔 NOTIFICACIÓN
    $stmt = $pdo->prepare("
        INSERT INTO notificaciones_admin (id_solicitud, mensaje)
        VALUES (?, ?)
    ");

    $stmt->execute([
        $id,
"Se actualizó la solicitud con folio: $folio"
    ]);

    $pdo->commit();

    echo json_encode([
        "status" => "ok",
        "msg" => "Solicitud actualizada correctamente"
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