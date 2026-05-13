<?php

class Solicitud {

    public static function crear($pdo, $data) {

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
            $data['folio'],
            date("Y-m-d"),
            $data['nombre_asignatura'],
            $data['clave_asignatura'],
            $data['carrera'],
            $data['turno'],
            $data['plan_estudios'],
            $data['hora_inicio'],
            $data['hora_fin'],
            $data['motivo'],
            $data['responsable'],
            $data['celular'],
            $data['password_hash']
        ]);

        return $pdo->lastInsertId();
    }

    public static function obtenerPorFolio($pdo, $folio) {

        $stmt = $pdo->prepare("SELECT * FROM solicitudes_verano WHERE folio_dep = ?");
        $stmt->execute([$folio]);

        return $stmt->fetch();
    }

    public static function obtenerPorId($pdo, $id) {

        $stmt = $pdo->prepare("SELECT * FROM solicitudes_verano WHERE id_solicitud = ?");
        $stmt->execute([$id]);

        return $stmt->fetch();
    }
}