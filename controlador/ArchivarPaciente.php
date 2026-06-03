<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../index.php'); exit; }

require_once __DIR__ . '/../modelo/Paciente.php';

$id     = (int)($_GET['id'] ?? 0);
$motivo = trim($_POST['motivo'] ?? 'Archivado por el médico');

if (!$id) { header('Location: ../paginas/pacientes.php'); exit; }

// Solo médico asignado o admin puede archivar
$pacModel     = new Paciente();
$esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
$medicoSesion = $_SESSION['usuario_id'];
$paciente     = $pacModel->obtenerPorId($id);

if (!$paciente) {
    header('Location: ../paginas/pacientes.php'); exit;
}
if (!$esAdmin && (int)$paciente['medico_id'] !== (int)$medicoSesion) {
    $_SESSION['flash_err'] = 'Sin autorización para archivar este paciente.';
    header('Location: ../paginas/pacientes.php'); exit;
}

$pacModel->archivar($id, $motivo);
$_SESSION['flash_ok'] = 'Expediente archivado correctamente.';
header('Location: ../paginas/pacientes.php');
exit;
