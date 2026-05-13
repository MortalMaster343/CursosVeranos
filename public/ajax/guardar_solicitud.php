<?php
require '../../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $pdo->beginTransaction();

        // 🔹 Generar folio
        $folio = "DEP-2026-" . rand(1000,9999);

        // 🔐 Validar campos básicos (evita notices)
        $password = $_POST['password'] ?? '';
        if (empty($password)) {
            throw new Exception("La contraseña es obligatoria");
        }

        // 🔐 Hash contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // 🔹 Insertar solicitud
        $stmt = $pdo->prepare("
            INSERT INTO solicitudes_verano (
                folio_dep,
                fecha_solicitud,
                nombre_asignatura,
                clave_asignatura,
                carrera,
                turno,
                plan_estudios,
                horario_inicio,
                horario_fin,
                motivo_apertura,
                alumno_responsable,
                celular_responsable,
                password_hash
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $folio,
            date("Y-m-d"),
            $_POST['nombre_asignatura'] ?? '',
            $_POST['clave_asignatura'] ?? '',
            $_POST['carrera'] ?? '',
            $_POST['turno'] ?? '',
            $_POST['plan_estudios'] ?? '',
            $_POST['hora_inicio'] ?? '',
            $_POST['hora_fin'] ?? '',
            $_POST['motivo'] ?? '',
            $_POST['responsable'] ?? '',
            $_POST['celular'] ?? '',
            $password_hash
        ]);

        $id_solicitud = $pdo->lastInsertId();

        // 👥 Insertar alumnos (si existen)
        if (!empty($_POST['no_control']) && is_array($_POST['no_control'])) {

            $stmtAlumno = $pdo->prepare("
                INSERT INTO alumnos_verano (id_solicitud, no_control, nombre_completo, telefono)
                VALUES (?, ?, ?, ?)
            ");

            foreach ($_POST['no_control'] as $i => $control) {

                if (empty($control)) continue;

                $stmtAlumno->execute([
                    $id_solicitud,
                    $control,
                    $_POST['nombre'][$i] ?? '',
                    $_POST['telefono'][$i] ?? ''
                ]);
            }
        }

        $pdo->commit();

        // ✅ RESPUESTA CORRECTA
        echo json_encode([
            "status" => "ok",
            "folio" => $folio
        ]);
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        echo json_encode([
            "status" => "error",
            "msg" => $e->getMessage()
        ]);
        exit;
    }

} else {

    // ❌ Método no permitido
    echo json_encode([
        "status" => "error",
        "msg" => "Método no permitido"
    ]);
    exit;
}