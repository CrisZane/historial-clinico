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

function nullIfEmpty($v) { $v = trim($v ?? ''); return $v !== '' ? $v : null; }

try {
    $stmt = $db->prepare("INSERT INTO evolucion_signos
        (paciente_id, medico_id, fecha, ta_sistolica, ta_diastolica, fc, fr, temperatura, spo2, glucosa, peso, escala_dolor)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $paciente_id,
        $medicoSesion,
        nullIfEmpty($_POST['fecha'] ?? '') ?? date('Y-m-d'),
        nullIfEmpty($_POST['ta_sistolica']  ?? ''),
        nullIfEmpty($_POST['ta_diastolica'] ?? ''),
        nullIfEmpty($_POST['fc']            ?? ''),
        nullIfEmpty($_POST['fr']            ?? ''),
        nullIfEmpty($_POST['temperatura']   ?? ''),
        nullIfEmpty($_POST['spo2']          ?? ''),
        nullIfEmpty($_POST['glucosa']       ?? ''),
        nullIfEmpty($_POST['peso']          ?? ''),
        nullIfEmpty($_POST['escala_dolor']  ?? ''),
    ]);

    $_SESSION['flash_ok'] = 'Signos vitales registrados correctamente.';
} catch (Exception $e) {
    $_SESSION['flash_err'] = 'Error al guardar los signos vitales: ' . $e->getMessage();
}

header('Location: ../paginas/evolucion.php?paciente_id=' . $paciente_id);
exit;
