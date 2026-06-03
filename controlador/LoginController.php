<?php
session_start();
require_once __DIR__ . '/../modelo/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$modelo  = new Usuario();
$usuario = $modelo->obtenerPorEmail($email);

if ($usuario && $modelo->verificarPassword($password, $usuario['password'])) {
    // Regenerar session ID para prevenir session fixation
    session_regenerate_id(true);

    $_SESSION['usuario_id']        = $usuario['id'];
    $_SESSION['usuario_nombre']    = $usuario['nombre'] . ' ' . $usuario['apellido_paterno'] . (!empty($usuario['apellido_materno']) ? ' ' . $usuario['apellido_materno'] : '');
    $_SESSION['usuario_rol']       = $usuario['rol'];
    $_SESSION['usuario_email']     = $usuario['email'];
    $_SESSION['cedula']            = $usuario['cedula_profesional'] ?? '';
    $_SESSION['especialidad']      = $usuario['especialidad'] ?? '';
    $_SESSION['medico_asignado_id']= $usuario['medico_asignado_id'] ?? null; // columna v4, null si migración no corrida
    $_SESSION['ultimo_acceso']     = time();

    $rol = $usuario['rol'];
    if ($rol === 'admin_supremo') {
        header('Location: ../paginas/dashboard/supremo.php');
    } elseif ($rol === 'admin') {
        header('Location: ../paginas/dashboard/admin.php');
    } elseif ($rol === 'paciente') {
        header('Location: ../paginas/dashboard/paciente.php');
    } elseif ($rol === 'secretaria') {
        header('Location: ../paginas/dashboard/secretaria.php');
    } else {
        header('Location: ../paginas/dashboard/medico.php');
    }
} else {
    $_SESSION['flash_error'] = 'Credenciales incorrectas o cuenta pendiente de aprobación.';
    header('Location: ../index.php');
}
exit;
