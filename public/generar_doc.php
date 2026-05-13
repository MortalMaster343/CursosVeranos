
<?php
require '../config.php';
require '../vendor/autoload.php';

session_start();

if (!isset($_SESSION['id_solicitud'])) {
    die("Acceso no autorizado");
}

if ($_GET['id'] != $_SESSION['id_solicitud']) {
    die("Acceso denegado");
}

use PhpOffice\PhpWord\TemplateProcessor;

$id = $_GET['id'];

// 🔹 obtener datos
$stmt = $pdo->prepare("SELECT * FROM solicitudes_verano WHERE id_solicitud=?");
$stmt->execute([$id]);
$solicitud = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM alumnos_verano WHERE id_solicitud=? AND activo=1");
$stmt->execute([$id]);
$alumnos = $stmt->fetchAll();

// 🔥 cargar plantilla
$template = new TemplateProcessor('../plantillas/verano.docx');

// 🔹 llenar datos generales
$template->setValue('folio', $solicitud['folio_dep']);
$template->setValue('asignatura', $solicitud['nombre_asignatura']);
$template->setValue('clave', $solicitud['clave_asignatura']);
$template->setValue('carrera', $solicitud['carrera']);
$template->setValue('turno', $solicitud['turno']);
$template->setValue('plan', $solicitud['plan_estudios']);
$template->setValue('hora_inicio', $solicitud['horario_inicio']);
$template->setValue('hora_fin', $solicitud['horario_fin']);
$template->setValue('motivo', $solicitud['motivo_apertura']);
$template->setValue('responsable', $solicitud['alumno_responsable']);
$template->setValue('celular', $solicitud['celular_responsable']);

// 🔥 llenar alumnos
for ($i = 1; $i <= 30; $i++) {

    if (isset($alumnos[$i - 1])) {

        $al = $alumnos[$i - 1];

        $template->setValue("no_$i", $i);
        $template->setValue("control_$i", $al['no_control']);
        $template->setValue("nombre_$i", $al['nombre_completo']);
        $template->setValue("telefono_$i", $al['telefono']);

    } else {

        $template->setValue("no_$i", $i);
        $template->setValue("control_$i", "");
        $template->setValue("nombre_$i", "");
        $template->setValue("telefono_$i", "");
    }
}

// 🔥 generar archivo
$nombreArchivo = "Solicitud_" . $solicitud['folio_dep'] . ".docx";

header("Content-Disposition: attachment; filename=$nombreArchivo");

$template->saveAs("php://output");
exit;