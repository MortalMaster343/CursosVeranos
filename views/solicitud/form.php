<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="card p-4">
    <h4 class="mb-3">Solicitud de Curso de Verano</h4>
<div class="text-end mb-3">
    <a href="login.php" class="btn btn-outline-primary">
        Ya tengo folio
    </a>
</div>

<form action="ajax/guardar_solicitud.php" method="POST" onsubmit="return validarFormulario()">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Asignatura</label>
                <input type="text" name="nombre_asignatura" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Clave</label>
                <input type="text" name="clave_asignatura" class="form-control" required>
                <small class="text-muted">
                    La clave aparece al lado de la asignatura en el kardex
                </small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Carrera</label>
                <input type="text" name="carrera" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Turno</label>
                <select name="turno" class="form-control">
                    <option>Matutino</option>
                    <option>Vespertino</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Plan</label>
                <input type="text" name="plan_estudios" class="form-control" required>
                <small class="text-muted">
                    El plan de estudios aparece en el kardex, abajo del nombre de la carrera ejemplo: "ING. EN SISTEMAS COMPUTACIONALES - ISIC-2010_224"
                </small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Horario Inicio</label>
                <input type="time" name="hora_inicio" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Horario Fin</label>
                <input type="time" name="hora_fin" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Motivo</label>
            <textarea name="motivo" class="form-control" required></textarea>
        </div>

        <hr>

        <h5>Responsable</h5>

        <div class="row">
            <div class="col-md-6 mb-3">
                <input type="text" name="responsable" placeholder="Nombre completo" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <input type="text" name="celular" placeholder="Celular" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Contraseña de acceso</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <hr>

        <h5>Alumnos</h5>

        <div id="alumnos"></div>

        <button type="button" class="btn btn-secondary mb-3" onclick="agregarAlumno()">
            Agregar alumno
        </button>

        <br>

        <button class="btn btn-primary">Enviar solicitud</button>
    </form>
</div>

<script src="assets/alumnos.js"></script>

<?php include __DIR__ . '/../layout/footer.php'; ?>