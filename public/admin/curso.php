<?php
require '../../config.php';
require '../../app/helpers/auth.php';

// 🔐 seguridad
verificarAdmin();

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID inválido");
}

// 🔹 obtener curso
$stmt = $pdo->prepare("SELECT * FROM solicitudes_verano WHERE id_solicitud=?");
$stmt->execute([$id]);
$solicitud = $stmt->fetch();

// 🔹 alumnos activos
$stmt = $pdo->prepare("
    SELECT * FROM alumnos_verano 
    WHERE id_solicitud=? AND activo=1
");
$stmt->execute([$id]);
$alumnos = $stmt->fetchAll();

// 🔹 historial de bajas
$stmt = $pdo->prepare("
    SELECT b.*, a.nombre_completo, a.no_control
    FROM bajas_alumnos b
    JOIN alumnos_verano a ON a.id_alumno = b.id_alumno
    WHERE b.id_solicitud = ?
    ORDER BY b.fecha DESC
");
$stmt->execute([$id]);
$bajas = $stmt->fetchAll();

// 🔔 detectar cambios recientes
$reciente = false;

if (!empty($solicitud['actualizado_en'])) {
    $ultima = strtotime($solicitud['actualizado_en']);
    $ahora = time();

    if (($ahora - $ultima) <= 300) {
        $reciente = true;
    }
}

// 🟢 alumnos nuevos (highlight)
$nuevos = $_SESSION['nuevos_alumnos'] ?? [];
unset($_SESSION['nuevos_alumnos']);
?>

<?php include '../../views/layout/header.php'; ?>

<h4 class="mb-3">Vista del Curso (Administrador)</h4>

<?php if ($reciente): ?>
    <div class="alert alert-warning">
        ⚠️ Este curso fue modificado recientemente
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between mb-3">
    <div>
        <strong>Folio:</strong> <?= $solicitud['folio_dep'] ?>
    </div>

    <div class="d-flex gap-2">
        <a href="dashboard.php" class="btn btn-secondary btn-sm">← Regresar</a>

        <a href="../generar_doc.php?id=<?= $id ?>" class="btn btn-success btn-sm">
            ⬇ Descargar
        </a>
    </div>
</div>

<!-- INFO -->
<div class="card p-4 mb-4 <?= $reciente ? 'border-warning bg-light' : '' ?>">
    <h5>Información del Curso</h5>

    <div class="row">
        <div class="col-md-4">
            <label><strong>Asignatura</strong></label>
            <input class="form-control" value="<?= $solicitud['nombre_asignatura'] ?>" disabled>
        </div>

        <div class="col-md-4">
            <label><strong>Clave</strong></label>
            <input class="form-control" value="<?= $solicitud['clave_asignatura'] ?>" disabled>
        </div>

        <div class="col-md-4">
            <label><strong>Carrera</strong></label>
            <input class="form-control" value="<?= $solicitud['carrera'] ?>" disabled>
        </div>

        <div class="col-md-6 mt-2">
            <label><strong>Responsable</strong></label>
            <input class="form-control" value="<?= $solicitud['alumno_responsable'] ?>" disabled>
        </div>

        <div class="col-md-6 mt-2">
            <label><strong>Celular</strong></label>
            <input class="form-control" value="<?= $solicitud['celular_responsable'] ?>" disabled>
        </div>
    </div>
</div>

<!-- ALUMNOS -->
<div class="card p-3">
    <h5>Alumnos registrados</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>No. Control</th>
                <th>Nombre</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <tbody>

        <?php if (!empty($alumnos)): ?>
            <?php foreach ($alumnos as $i => $al): ?>
                <tr class="<?= in_array($al['id_alumno'], $nuevos) ? 'table-success' : '' ?>">
                    <td><?= $i + 1 ?></td>
                    <td><?= $al['no_control'] ?></td>
                    <td><?= $al['nombre_completo'] ?></td>
                    <td><?= $al['telefono'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">No hay alumnos registrados</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>
</div>

<!-- HISTORIAL -->
<div class="card p-3 mt-4">
    <h5>Historial de bajas</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>No. Control</th>
                <th>Nombre</th>
                <th>Motivo</th>
                <th>Fecha</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>

        <?php if (!empty($bajas)): ?>
            <?php foreach ($bajas as $i => $b): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $b['no_control'] ?></td>
                    <td><?= $b['nombre_completo'] ?></td>
                    <td><?= $b['motivo'] ?></td>
                    <td><?= $b['fecha'] ?></td>
                    <td>
                        <button class="btn btn-success btn-sm"
                            onclick="restaurarAlumno(<?= $b['id_alumno'] ?>)">
                            Restaurar
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">No hay bajas</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>
</div>

<script>
function restaurarAlumno(id) {

    if (!confirm("¿Restaurar alumno?")) return;

    fetch("/CursosVerano/public/ajax/restaurar_alumno.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id_alumno=" + id
    })
    .then(res => res.text())
    .then(res => {
        if (res.trim() === "ok") {
            alert("Alumno restaurado");
            location.reload();
        } else {
            alert(res);
        }
    })
    .catch(() => alert("Error inesperado"));
}
</script>

<?php include '../../views/layout/footer.php'; ?>