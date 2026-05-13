<?php include '../views/layout/header.php'; ?>
<div class="card p-4">
    <h4>Editar Solicitud</h4>
  <div class="col-md-2">
   <a href="dashboard.php" class="btn btn-secondary">Regresar</a> 
  <a href="logout.php" class="btn btn-danger">Cerrar Sesión </a>
  </div>

    <!-- 👇 IMPORTANTE: sin action ni method -->
    <form id="formEditar">

        <input type="hidden" name="id_solicitud" value="<?= $solicitud['id_solicitud'] ?>">

        <input name="nombre_asignatura" class="form-control mb-2"
            placeholder="Asignatura"
            value="<?= $solicitud['nombre_asignatura'] ?>" required>

        <input name="clave_asignatura" class="form-control mb-2"
            placeholder="Clave"
            value="<?= $solicitud['clave_asignatura'] ?>" required>

        <input name="carrera" class="form-control mb-2"
            placeholder="Carrera"
            value="<?= $solicitud['carrera'] ?>" required>

        <hr>

        <h5>Alumnos</h5>

        <div id="alumnos">

            <?php foreach ($alumnos as $i => $al): ?>
                <div class="row mb-2">

                    <input type="hidden" name="id_alumno[]" value="<?= $al['id_alumno'] ?>">

                    <div class="col-md-3">
                        <input name="no_control[]" class="form-control"
                            placeholder="No. Control"
                            value="<?= $al['no_control'] ?>" required>
                    </div>

                    <div class="col-md-4">
                        <input name="nombre[]" class="form-control"
                            placeholder="Nombre completo"
                            value="<?= $al['nombre_completo'] ?>" required>
                    </div>

                    <div class="col-md-3">
                        <input name="telefono[]" class="form-control"
                            placeholder="Teléfono"
                            value="<?= $al['telefono'] ?>" required>
                    </div>

                    <div class="col-md-2">
<button type="button" class="btn btn-danger"
    onclick="eliminarAlumno(this)">
    X
</button>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>

        <button type="button" onclick="agregarAlumno()" class="btn btn-secondary">
            Agregar alumno
        </button>

        <p id="contador" class="mt-2 text-danger"></p>

        <br>

        <button class="btn btn-primary">Guardar cambios</button>

    </form>
</div>

<script src="../public/assets/js/alumnos.js"></script>


<?php include __DIR__ . '/../layout/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", () => {

    actualizarContador();

    document.getElementById("formEditar").addEventListener("submit", function(e) {
        e.preventDefault();

        let total = document.querySelectorAll("#alumnos .row").length;

        if (total < 15) {
            alert("Se requieren mínimo 15 alumnos");
            return;
        }

        let formData = new FormData(this);

        fetch("../public/ajax/actualizar_solicitud.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {

            if (data.status === "ok") {
                alert(data.msg);
                window.location.href = "../public/dashboard.php";
            } else {
                alert(data.msg);
            }

        })
        .catch(() => {
            alert("Error inesperado");
        });
    });

});


</script>
