
<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../app/helpers/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuario]);

    $user = $stmt->fetch();

    if ($user && password_verify($clave, $user['clave'])) {

        // 🔐 usar tu sistema de sesión
        iniciarSesionAdmin($user);

        header("Location: admin/dashboard.php");
        exit;

    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto">
        <h4 class="mb-3 text-center">Iniciar Sesión</h4>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input name="usuario" class="form-control mb-2" placeholder="Usuario" required>
            <input type="password" name="clave" class="form-control mb-3" placeholder="Contraseña" required>

            <button class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</div>

</body>
</html>