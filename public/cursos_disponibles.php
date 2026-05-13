<?php
// public/cursos_disponibles.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/models/Solicitud.php';

// 🔹 Obtener cursos con menos de 30 alumnos aceptados
$sql = "
    SELECT 
        s.id_solicitud,
        s.nombre_asignatura,
        s.carrera,
        s.turno,
        s.horario_inicio,
        s.horario_fin,

        (
            SELECT COUNT(*)
            FROM alumnos_verano a
            WHERE a.id_solicitud = s.id_solicitud
            AND a.estatus = 'Aceptado'
        ) AS total

    FROM solicitudes_verano s

    HAVING total < 30

    ORDER BY total ASC
";

$stmt = $pdo->query($sql);
$cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../views/layout/header.php';
?>

<div class="container mt-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold">
            Cursos de Verano Disponibles
        </h2>

        <p class="text-muted">
            Selecciona un curso para solicitar tu inscripción.
        </p>
    </div>

    <div class="row">

        <?php if (!empty($cursos)): ?>

            <?php foreach ($cursos as $curso): ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow-sm border-0 h-100">

                        <div class="card-body">

                            <h5 class="card-title fw-bold">
                                <?= htmlspecialchars($curso['nombre_asignatura']) ?>
                            </h5>

                            <p class="mb-1">
                                <strong>Carrera:</strong>
                                <?= htmlspecialchars($curso['carrera']) ?>
                            </p>

                            <p class="mb-1">
                                <strong>Turno:</strong>
                                <?= htmlspecialchars($curso['turno']) ?>
                            </p>

                            <p class="mb-2">
                                <strong>Horario:</strong>
                                <?= htmlspecialchars($curso['horario_inicio']) ?>
                                -
                                <?= htmlspecialchars($curso['horario_fin']) ?>
                            </p>

                            <p>
                                <span class="badge bg-primary">
                                    <?= $curso['total'] ?> / 30 alumnos
                                </span>
                            </p>

                            <hr>

                            <a href="solicitar_registro.php?id=<?= $curso['id_solicitud'] ?>"
                               class="btn btn-outline-success w-100">

                                Solicitar Unirme

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="alert alert-warning text-center">

                    No hay cursos disponibles actualmente.

                </div>

            </div>

        <?php endif; ?>

    </div>

    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-secondary">
            ← Regresar
        </a>
    </div>

</div>

<?php include __DIR__ . '/../views/layout/footer.php'; ?>