<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../app/controllers/SolicitudController.php';
require __DIR__ . '/../app/helpers/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $folio = $_POST['folio'];
    $password = $_POST['password'];

    $solicitud = SolicitudController::login($pdo, $folio, $password);

    if ($solicitud) {
        iniciarSesionUsuario($solicitud); // 👈 CORRECTO
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Folio o contraseña incorrectos";
    }
}
?>

<?php include '../views/layout/header.php'; ?>

<div class="card p-4 col-md-6 mx-auto">
    <h4>Acceso al curso</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input name="folio" class="form-control mb-3" placeholder="Folio" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

        <button class="btn btn-primary">Ingresar</button>
    </form>
</div>

<?php include '../views/layout/footer.php'; ?>