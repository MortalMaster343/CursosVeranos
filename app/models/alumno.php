<?php

class Alumno {

    public static function crear($pdo, $id_solicitud, $control, $nombre, $telefono) {

        $stmt = $pdo->prepare("
            INSERT INTO alumnos_verano (id_solicitud, no_control, nombre_completo, telefono)
            VALUES (?, ?, ?, ?)
        ");

        return $stmt->execute([$id_solicitud, $control, $nombre, $telefono]);
    }

    public static function obtenerActivos($pdo, $id_solicitud) {

        $stmt = $pdo->prepare("
            SELECT * FROM alumnos_verano 
            WHERE id_solicitud = ? AND activo = 1
        ");

        $stmt->execute([$id_solicitud]);
        return $stmt->fetchAll();
    }

    public static function existe($pdo, $id_solicitud, $control) {

        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM alumnos_verano 
            WHERE id_solicitud = ? AND no_control = ? AND activo = 1
        ");

        $stmt->execute([$id_solicitud, $control]);
        return $stmt->fetchColumn() > 0;
    }

    public static function desactivar($pdo, $id_alumno) {

        $stmt = $pdo->prepare("
            UPDATE alumnos_verano SET activo = 0 WHERE id_alumno = ?
        ");

        return $stmt->execute([$id_alumno]);
    }

    public static function obtenerPorId($pdo, $id_alumno) {

        $stmt = $pdo->prepare("SELECT * FROM alumnos_verano WHERE id_alumno = ?");
        $stmt->execute([$id_alumno]);

        return $stmt->fetch();
    }
}