<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../index.php'); exit; }

require_once __DIR__ . '/../modelo/conexion.php';
require_once __DIR__ . '/../modelo/Paciente.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../paginas/pacientes.php'); exit;
}

$paciente_id = (int)($_POST['paciente_id'] ?? 0);
if (!$paciente_id) { header('Location: ../paginas/pacientes.php'); exit; }

// Verificar pertenencia
$pacModel     = new Paciente();
$esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
$esSecretaria = ($_SESSION['usuario_rol'] === 'secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
$paciente     = $esAdmin ? $pacModel->obtenerPorId($paciente_id) : $pacModel->obtenerPorIdYMedico($paciente_id, $medicoSesion);

if (!$paciente) {
    $_SESSION['flash_err'] = 'Paciente no encontrado o sin autorización.';
    header('Location: ../paginas/pacientes.php'); exit;
}

$db = Conexion::getInstance()->getConexion();

// Armar lista de medicamentos como JSON
$meds = [];
foreach (($_POST['medicamentos'] ?? []) as $m) {
    if (!empty($m['nombre'])) $meds[] = $m;
}

// Signos de alarma
$alarmas  = [];
$posibles = ['fiebre','dolor','sangrado','dificultad_respirar','confusion','vomito'];
foreach ($posibles as $a) {
    if (!empty($_POST['alarma_' . $a])) $alarmas[] = str_replace('_', ' ', $a);
}

try {
    $stmt = $db->prepare("INSERT INTO resumen_consulta
        (paciente_id, medico_id, fecha, motivo, hallazgos, diagnostico, medicamentos_json, cuidados, proximos_pasos, signos_alarma)
        VALUES (?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $paciente_id,
        $medicoSesion,
        trim($_POST['fecha']          ?? date('Y-m-d')),
        trim($_POST['motivo']         ?? '') ?: null,
        trim($_POST['hallazgos']      ?? '') ?: null,
        trim($_POST['diagnostico']    ?? '') ?: null,
        $meds    ? json_encode($meds,    JSON_UNESCAPED_UNICODE) : null,
        trim($_POST['cuidados']       ?? '') ?: null,
        trim($_POST['proximos_pasos'] ?? '') ?: null,
        $alarmas ? json_encode($alarmas, JSON_UNESCAPED_UNICODE) : null,
    ]);

    $_SESSION['flash_ok'] = 'Resumen de consulta guardado correctamente.';
} catch (Exception $e) {
    $_SESSION['flash_err'] = 'Error al guardar el resumen: ' . $e->getMessage();
}

header('Location: ../paginas/resumen_consulta.php?paciente_id=' . $paciente_id);
exit;
