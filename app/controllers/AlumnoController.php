<?php
require_once __DIR__ . '/../models/Alumno.php';

class AlumnoController {

    public static function agregar($pdo, $id_solicitud, $control, $nombre, $telefono) {

        if (Alumno::existe($pdo, $id_solicitud, $control)) {
            throw new Exception("Alumno ya registrado");
        }

        return Alumno::crear($pdo, $id_solicitud, $control, $nombre, $telefono);
    }

    public static function eliminar($pdo, $id_alumno, $motivo) {

        if (empty($motivo)) {
            throw new Exception("Motivo requerido");
        }

        $alumno = Alumno::obtenerPorId($pdo, $id_alumno);

        if (!$alumno) {
            throw new Exception("Alumno no encontrado");
        }

        $pdo->beginTransaction();

        try {

            // Historial
            $stmt = $pdo->prepare("
                INSERT INTO bajas_alumnos (id_alumno, id_solicitud, motivo)
                VALUES (?, ?, ?)
            ");

            $stmt->execute([
                $id_alumno,
                $alumno['id_solicitud'],
                $motivo
            ]);

            // Desactivar
            Alumno::desactivar($pdo, $id_alumno);

            $pdo->commit();

            return true;

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}