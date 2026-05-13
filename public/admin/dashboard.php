<?php
require '../../config.php';
require '../../app/helpers/auth.php';
verificarAdmin();

// 🔹 cursos
$stmt = $pdo->query("
    SELECT * FROM solicitudes_verano
    ORDER BY creado_en DESC
");
$cursos = $stmt->fetchAll();

// 🔔 contador
$total_notificaciones = $pdo->query("
    SELECT COUNT(*) 
    FROM notificaciones_admin 
    WHERE visto = 0
")->fetchColumn();

// 🔔 lista (dropdown)
$notificaciones = $pdo->query("
    SELECT * FROM notificaciones_admin
    WHERE visto = 0
    ORDER BY creado_en DESC
    LIMIT 10
")->fetchAll();

include '../../views/layout/header.php';
?>



<h4>Panel Administrador</h4>


<!-- 📚 LISTA DE CURSOS -->
<div class="card p-3">
    <h5>Cursos registrados</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Folio</th>
                <th>Asignatura</th>
                <th>Carrera</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($cursos as $c): ?>
            <tr>
                <td><?= $c['folio_dep'] ?></td>
                <td><?= $c['nombre_asignatura'] ?></td>
                <td><?= $c['carrera'] ?></td>
                <td>
                    <span class="badge bg-info">Activo</span>
                </td>
                <td>
                    <a href="curso.php?id=<?= $c['id_solicitud'] ?>" class="btn btn-primary btn-sm">
                        Ver
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../views/layout/footer.php'; ?>