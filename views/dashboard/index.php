<?php include __DIR__ . '/../layout/header.php'; 
iniciarSesionUsuario($solicitud);
?>



<h4 class="mb-3">Panel del Curso</h4>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <strong>Folio:</strong> <?= $solicitud['folio_dep'] ?>
    </div>

    <div>
        <a href="editar.php?id=<?= $id ?>" class="btn btn-warning btn-sm">
            ✏️ Editar
        </a>

        <a href="generar_doc.php?id=<?= $id ?>" class="btn btn-success btn-sm">
            ⬇️ Descargar
        </a>

        <a href="logout.php" class="btn btn-danger btn-sm">
            🚪 Salir
        </a>
    </div>
</div>

<div class="card p-4 mb-4">
    <h5>Información del Curso</h5>

    <div class="row">
        <div class="col-md-4">
            <strong>Asignatura:</strong><br>
            <?= $solicitud['nombre_asignatura'] ?>
        </div>

        <div class="col-md-4">
            <strong>Clave:</strong><br>
            <?= $solicitud['clave_asignatura'] ?>
        </div>

        <div class="col-md-4">
            <strong>Carrera:</strong><br>
            <?= $solicitud['carrera'] ?>
        </div>

        <div class="col-md-4 mt-2">
            <strong>Turno:</strong><br>
            <?= $solicitud['turno'] ?>
        </div>

        <div class="col-md-4 mt-2">
            <strong>Plan:</strong><br>
            <?= $solicitud['plan_estudios'] ?>
        </div>

        <div class="col-md-4 mt-2">
            <strong>Horario:</strong><br>
            <?= $solicitud['horario_inicio'] ?> - <?= $solicitud['horario_fin'] ?>
        </div>

        <div class="col-md-12 mt-2">
            <strong>Motivo:</strong><br>
            <?= $solicitud['motivo_apertura'] ?>
        </div>

        <div class="col-md-6 mt-2">
            <strong>Responsable:</strong><br>
            <?= $solicitud['alumno_responsable'] ?>
        </div>

        <div class="col-md-6 mt-2">
            <strong>Celular:</strong><br>
            <?= $solicitud['celular_responsable'] ?>
        </div>
    </div>
</div>

<div class="card p-3">
    <h5>Alumnos registrados</h5>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>No. Control</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>

    <?php if (!empty($alumnos)): ?>
        <?php foreach ($alumnos as $i => $al): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $al['no_control'] ?></td>
                <td><?= $al['nombre_completo'] ?></td>
                <td><?= $al['telefono'] ?></td>
                <td>
                    <button class="btn btn-danger btn-sm" onclick="mostrarModal(<?= $al['id_alumno'] ?>)">
                        Dar de baja
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" class="text-center">No hay alumnos registrados</td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>
</div>

<div class="modal fade" id="modalBaja" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content p-3">
            <h5>Motivo de baja</h5>

            <input type="hidden" id="id_alumno">

            <textarea id="motivo" class="form-control mb-3" placeholder="Escribe el motivo..." required></textarea>

            <button class="btn btn-danger" onclick="confirmarBaja()">
                Confirmar
            </button>
        </div>
    </div>
</div>

<script>
function mostrarModal(id) {
    document.getElementById("id_alumno").value = id;

    let modal = new bootstrap.Modal(document.getElementById('modalBaja'));
    modal.show();
}

function confirmarBaja() {

    let id = document.getElementById("id_alumno").value;
    let motivo = document.getElementById("motivo").value;

    if (!motivo.trim()) {
        alert("Debes escribir un motivo");
        return;
    }

    fetch("../public/ajax/eliminar_alumno.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `id_alumno=${id}&motivo=${encodeURIComponent(motivo)}`
    })
.then(res => res.text())
.then(data => {
    console.log(data);
    alert(data);
})
    .then(data => {
        if (data.status === "ok") {
            alert("Alumno dado de baja");
            location.reload();
        } else {
            alert("Error: " + data.msg);
        }
    })
    .catch(() => {
        alert("Error inesperado");
    });
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>