function agregarAlumno() {

    const contenedor = document.getElementById("alumnos");

    if (!contenedor) return;

    let total = contenedor.querySelectorAll(".row").length;

    if (total >= 30) {
        alert("Máximo 30 alumnos");
        return;
    }

    let div = document.createElement("div");
    div.className = "row mb-2";

    div.innerHTML = `
        <div class="col-md-3">
            <input name="no_control[]" class="form-control" placeholder="No. Control" required>
        </div>
        <div class="col-md-4">
            <input name="nombre[]" class="form-control" placeholder="Nombre completo" required>
        </div>
        <div class="col-md-3">
            <input name="telefono[]" class="form-control" placeholder="Teléfono" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger"
                onclick="eliminarAlumno(this)">
                X
            </button>
        </div>
    `;

    contenedor.appendChild(div);

    actualizarContador();
}

// 🔥 eliminar alumno (más limpio)
function eliminarAlumno(btn) {
    btn.closest(".row").remove();
    actualizarContador();
}

// 🔥 contador SIEMPRE actualizado
function actualizarContador() {
    let total = document.querySelectorAll("#alumnos .row").length;
    const contador = document.getElementById("contador");

    if (!contador) return;

    // 🔁 cambio dinámico de mensaje
    if (total < 15) {
        contador.innerText = `Alumnos: ${total} / 15 mínimo`;
        contador.classList.remove("text-success");
        contador.classList.add("text-danger");
    } else {
        contador.innerText = `Alumnos: ${total} / 30 máximo`;
        contador.classList.remove("text-danger");
        contador.classList.add("text-success");
    }
}

// 🔥 contar alumnos (por si lo usas en submit)
function contarAlumnos() {
    return document.querySelectorAll("#alumnos .row").length;
}
function eliminarAlumno(btn) {
    const fila = btn.closest(".row");

    if (fila) {
        fila.remove();
        actualizarContador();
    }
}