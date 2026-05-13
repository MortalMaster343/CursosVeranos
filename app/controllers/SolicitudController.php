<?php
require_once __DIR__ . '/../models/Solicitud.php';
require_once __DIR__ . '/../models/Alumno.php';

class SolicitudController {

    public static function guardar($pdo, $post) {

        if (count($post['no_control']) < 15) {
            throw new Exception("Se requieren mínimo 15 alumnos");
        }

        $folio = "DEP-2026-" . rand(1000,9999);

        $data = [
            'folio' => $folio,
            'nombre_asignatura' => $post['nombre_asignatura'],
            'clave_asignatura' => $post['clave_asignatura'],
            'carrera' => $post['carrera'],
            'turno' => $post['turno'],
            'plan_estudios' => $post['plan_estudios'],
            'hora_inicio' => $post['hora_inicio'],
            'hora_fin' => $post['hora_fin'],
            'motivo' => $post['motivo'],
            'responsable' => $post['responsable'],
            'celular' => $post['celular'],
            'password_hash' => password_hash($post['password'], PASSWORD_DEFAULT)
        ];

        $pdo->beginTransaction();

        try {

            $id_solicitud = Solicitud::crear($pdo, $data);

            foreach ($post['no_control'] as $i => $control) {

                if (empty($control)) continue;

                Alumno::crear(
                    $pdo,
                    $id_solicitud,
                    $control,
                    $post['nombre'][$i],
                    $post['telefono'][$i]
                );
            }

            $pdo->commit();

            return $folio;

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function login($pdo, $folio, $password) {

        $solicitud = Solicitud::obtenerPorFolio($pdo, $folio);

        if ($solicitud && password_verify($password, $solicitud['password_hash'])) {
            return $solicitud;
        }

        return false;
    }
}