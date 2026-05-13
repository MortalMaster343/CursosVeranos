<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['ver_cursos'])) {

        header("Location: cursos_disponibles.php");
        exit;
    }

    if (isset($_POST['solicitar'])) {

        header("Location: form.php");
        exit;
    }
}

include '../views/layout/header.php';
?>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">
            Sistema de Cursos de Verano
        </h1>

        <p class="text-muted">
            Selecciona una opción para continuar
        </p>
    </div>

    <form method="POST">

        <div class="row justify-content-center g-4">

            <!-- VER CURSOS -->
            <div class="col-md-5">

                <div class="card shadow-sm h-100 border-0">

                    <div class="card-body text-center p-5">

                        <div class="display-3 mb-3">
                            📚
                        </div>

                        <h4 class="mb-3">
                            Ver Cursos Disponibles
                        </h4>

                        <p class="text-muted">
                            Consulta los cursos de verano abiertos y disponibles.
                        </p>

                        <button
                            type="submit"
                            name="ver_cursos"
                            class="btn btn-primary btn-lg">
                            Ver cursos
                        </button>

                    </div>

                </div>

            </div>

            <!-- SOLICITAR -->
            <div class="col-md-5">

                <div class="card shadow-sm h-100 border-0">

                    <div class="card-body text-center p-5">

                        <div class="display-3 mb-3">
                            ➕
                        </div>

                        <h4 class="mb-3">
                            Solicitar Apertura
                        </h4>

                        <p class="text-muted">
                            Registra una nueva solicitud para apertura de curso.
                        </p>

                        <button
                            type="submit"
                            name="solicitar"
                            class="btn btn-success btn-lg">
                            Solicitar curso
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<?php include '../views/layout/footer.php'; ?>