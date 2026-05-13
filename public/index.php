<?php include '../views/layout/header.php'; ?>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">
            Sistema de Cursos de Verano
        </h1>

        <p class="text-muted">
            Selecciona una opción para continuar
        </p>
    </div>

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

                    <a href="cursos.php" class="btn btn-primary">
                        Ver cursos
                    </a>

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

                    <a href="solicitud.php" class="btn btn-success">
                        Solicitar curso
                    </a>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include '../views/layout/footer.php'; ?>