<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Verano</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">

        <span class="navbar-brand">Cursos de Verano</span>

        <ul class="navbar-nav ms-auto d-flex flex-row align-items-center">

            <li class="nav-item dropdown">

                <a class="nav-link position-relative text-white" href="#" data-bs-toggle="dropdown">
                    🔔

                    <?php if (!empty($total_notificaciones)): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $total_notificaciones ?>
                        </span>
                    <?php endif; ?>
                </a>

                <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 300px;">

                    <?php if ($notificaciones): ?>
                        <?php foreach ($notificaciones as $n): ?>
                            <li class="mb-2">
                                <div class="small">
                                    <?= $n['mensaje'] ?>
                                </div>

                                <a href="marcar_vista.php?id=<?= $n['id'] ?>" 
                                   class="btn btn-sm btn-success mt-1">
                                    Marcar como vista
                                </a>
                            </li>
                            <hr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="text-muted">Sin notificaciones</li>
                    <?php endif; ?>

                </ul>
            </li>

        </ul>

    </div>
</nav>