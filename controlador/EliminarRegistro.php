<?php
session_start();
require_once __DIR__.'/../includes/auth.php';
requiereRol('admin','admin_supremo', 'medico');
require_once __DIR__.'/../modelo/Paciente.php';
require_once __DIR__.'/../modelo/Usuario.php';

$accion   = $_GET['accion']   ?? '';
$id       = (int)($_GET['id'] ?? 0);
$redirect = $_GET['redirect'] ?? '';

$esAdmin = tieneRol('admin', 'admin_supremo');

if (!$id || !$accion) {
    if ($esAdmin) {
        $_SESSION['flash_ok'] = 'Parámetros inválidos.';
        header('Location: ../paginas/papelera.php'); exit;
    } else {
        header('Location: ../paginas/pacientes.php'); exit;
    }
}

$pacModel = new Paciente();
$usuModel = new Usuario();

switch ($accion) {
    case 'mover_papelera_paciente':
        if (!$esAdmin) {
            $paciente = $pacModel->obtenerPorId($id);
            if (!$paciente || (int)$paciente['medico_id'] !== (int)$_SESSION['usuario_id']) {
                header('Location: ../index.php?error=acceso'); exit;
            }
        }
        $pacModel->moverAPapelera($id);
        $_SESSION['flash_ok'] = 'Paciente movido a papelera. Se eliminará en 15 días si no lo restauras.';
        break;
    case 'mover_papelera_usuario':
        if (!$esAdmin) { header('Location: ../index.php?error=acceso'); exit; }
        $usuModel->moverAPapelera($id);
        $_SESSION['flash_ok'] = 'Usuario movido a papelera. Se eliminará en 15 días si no lo restauras.';
        break;
    case 'restaurar_paciente_archivo':
        if (!$esAdmin) { header('Location: ../index.php?error=acceso'); exit; }
        $pacModel->desarchivar($id);
        $_SESSION['flash_ok'] = 'Paciente restaurado correctamente.';
        break;
    case 'restaurar_paciente_papelera':
        if (!$esAdmin) { header('Location: ../index.php?error=acceso'); exit; }
        $pacModel->restaurarDePapelera($id);
        $_SESSION['flash_ok'] = 'Paciente restaurado desde papelera.';
        break;
    case 'restaurar_usuario_archivo':
        if (!$esAdmin) { header('Location: ../index.php?error=acceso'); exit; }
        $usuModel->desarchivarUsuario($id);
        $_SESSION['flash_ok'] = 'Usuario restaurado correctamente.';
        break;
    case 'restaurar_usuario_papelera':
        if (!$esAdmin) { header('Location: ../index.php?error=acceso'); exit; }
        $usuModel->restaurarDePapelera($id);
        $_SESSION['flash_ok'] = 'Usuario restaurado desde papelera.';
        break;
    default:
        $_SESSION['flash_ok'] = 'Acción no reconocida.';
}

if ($redirect === 'pacientes') {
    header('Location: ../paginas/pacientes.php'); exit;
} elseif ($redirect === 'medicos') {
    header('Location: ../paginas/dashboard/medicos.php'); exit;
}

if ($esAdmin) {
    header('Location: ../paginas/papelera.php'); exit;
} else {
    header('Location: ../paginas/pacientes.php'); exit;
}
