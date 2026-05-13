<?php
// public/cursos_disponibles.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/models/solicitud.php';

// Obtenemos solo las solicitudes que tienen menos de 30 alumnos aceptados
$sql = "SELECT s.id, s.asignatura, s.periodo, 
               (SELECT COUNT(*) FROM alumnos WHERE solicitud_id = s.id AND estatus = 'Aceptado') as total 
        FROM solicitudes s 
        HAVING total < 30";
$stmt = $pdo->query($sql);
$cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../views/layout/header.php';
?>

<div class="container mt-4">
    <h3>Cursos de Verano Disponibles</h3>
    <p class="text-muted">Selecciona un curso para solicitar tu inscripción.</p>
    <div class="row">
        <?php foreach ($cursos as $curso): ?>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($curso['asignatura']) ?></h5>
                        <p class="badge bg-primary"><?= $curso['total'] ?> / 30 Alumnos</p>
                        <hr>
                        <a href="solicitar_registro.php?id=<?= $curso['id'] ?>" class="btn btn-outline-success w-100">Solicitar Unirme</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include __DIR__ . '/../views/layout/footer.php'; ?>