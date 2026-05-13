<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="card p-4">
    <h4 class="mb-3">Solicitud de Curso de Verano</h4>

    <div class="text-end mb-3">
        <a href="login.php" class="btn btn-outline-primary">
            Ya tengo folio
        </a>
    </div>

    <form id="formSolicitud" action="ajax/guardar_solicitud.php" method="POST">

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
                <select name="carrera" id="carrera" class="form-control" required>
                    <option value="">Selecciona una carrera</option>

                    <option value="LIC. EN ADMINISTRACION">LIC. ADMINISTRACION</option>
                    <option value="ING. EN GESTION EMPRESARIAL">ING. EN GESTION EMPRESARIAL</option>
                    <option value="ING. EN SISTEMAS COMPUTACIONALES">ING. EN SISTEMAS COMPUTACIONALES</option>
                    <option value="ING CIVIL">ING. CIVIL</option>
                    <option value="ING. MECATRONICA">ING. MECATRONICA</option>
                    <option value="ING. ELECTROMECANICA">ING. ELECTROMECANICA</option>
                    <option value="ING. EN ADMINISTRACION">ING. EN ADMINISTRACION</option>
                    <option value="CONTADOR PUBLICO">CONTADOR PUBLICO</option>
                    <option value="LIC. TURISMO">LIC. TURISMO</option>
                    <option value="ING. FERROVIARIA">ING. FERROVIARIA</option>
                </select>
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
                <input type="text" name="plan_estudios" id="plan" class="form-control" required readonly>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Sugerencia de Horario Inicio</label>
                <input type="time" name="hora_inicio" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Sugerencia de Horario Fin</label>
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

        <button type="submit" class="btn btn-primary">Enviar solicitud</button>
    </form>
</div>

<script src="assets/alumnos.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {

    const carreraSelect = document.getElementById("carrera");
    const planInput = document.getElementById("plan");
    const form = document.getElementById("formSolicitud");

    const planes = {
        "LIC. EN ADMINISTRACION": "LADM-2010-234",
        "ING. EN GESTION EMPRESARIAL": "IGEM-2009-201",
        "ING. EN SISTEMAS COMPUTACIONALES": "ISIC-2010-224",
        "ING CIVIL": "ICIV-2010-208",
        "ING. MECATRONICA": "IMCT-2010-229",
        "ING. ELECTROMECANICA": "IEME-2010-210",
        "ING. EN ADMINISTRACION": "IADM-2010-213",
        "CONTADOR PUBLICO": "COPU-2010-205",
        "ING. FERROVIARIA": "IFER-2023-244",
        "LIC. TURISMO": "LTUR-2013-237"
    };

    // ✅ Autocompletar plan
    carreraSelect.addEventListener("change", () => {
        const carrera = carreraSelect.value;
        planInput.value = planes[carrera] || "";
    });

    // ✅ Enviar formulario
    form.addEventListener("submit", function(e) {

        e.preventDefault();

        const data = new FormData(form);
        const btn = form.querySelector("button[type='submit']");

        btn.disabled = true;
        btn.innerText = "Enviando...";

        fetch("ajax/guardar_solicitud.php", {
            method: "POST",
            body: data
        })
        .then(res => res.json())
        .then(res => {

            if (res.status === "ok") {

                // 🧼 limpiar formulario
                form.reset();
                planInput.value = "";
                document.getElementById("alumnos").innerHTML = "";

                // 🎉 crear mensaje
                const mensaje = document.createElement("div");

                mensaje.className = "alert alert-success mt-3 text-center";

                mensaje.innerHTML = `
                    <h5>✅ Solicitud enviada correctamente</h5>

                    <p>Tu folio es:</p>

                    <h4 class="text-primary">${res.folio}</h4>

                    <button 
                        type="button"
                        class="btn btn-outline-secondary mt-2"
                        onclick="navigator.clipboard.writeText('${res.folio}')">
                        📋 Copiar folio
                    </button>

                    <br><br>

                    <button 
                        type="button"
                        class="btn btn-success"
                        onclick="window.location.reload()">
                        Aceptar
                    </button>
                `;

                // 🔝 mostrar arriba del formulario
                form.prepend(mensaje);

                btn.disabled = false;
                btn.innerText = "Enviar solicitud";

            } else {

                btn.disabled = false;
                btn.innerText = "Enviar solicitud";

                alert("❌ Error: " + res.msg);
            }

        })
        .catch(err => {

            btn.disabled = false;
            btn.innerText = "Enviar solicitud";

            alert("❌ Error inesperado");

            console.error(err);

        });

    });

});
</script>
<?php include __DIR__ . '/../layout/footer.php'; ?>