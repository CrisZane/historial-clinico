<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../index.php'); exit; }

require_once __DIR__ . '/../modelo/Paciente.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../paginas/pacientes.php'); exit;
}

$pacienteId    = (int)($_POST['paciente_id']    ?? 0);
$medicoDestino = (int)($_POST['medico_destino'] ?? 0);
$motivo        = trim($_POST['motivo']          ?? '');

if (!$pacienteId || !$medicoDestino) {
    $_SESSION['flash_err'] = 'Datos incompletos para el traspaso.';
    header('Location: ../paginas/pacientes.php'); exit;
}

// Solo médico asignado o admin puede traspasar
$pacModel     = new Paciente();
$esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
$medicoSesion = $_SESSION['usuario_id'];
$paciente     = $pacModel->obtenerPorId($pacienteId);

if (!$paciente) {
    $_SESSION['flash_err'] = 'Paciente no encontrado.';
    header('Location: ../paginas/pacientes.php'); exit;
}
if (!$esAdmin && (int)$paciente['medico_id'] !== (int)$medicoSesion) {
    $_SESSION['flash_err'] = 'Sin autorización para traspasar este paciente.';
    header('Location: ../paginas/pacientes.php'); exit;
}

$pacModel->traspasar($pacienteId, $medicoDestino, $motivo);
$_SESSION['flash_ok'] = 'Paciente traspasado correctamente.';
header('Location: ../paginas/editar_paciente.php?id=' . $pacienteId);
exit;
