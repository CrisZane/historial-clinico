<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
requiereRol('admin', 'admin_supremo');
require_once __DIR__ . '/../modelo/Usuario.php';

$accion = $_GET['accion'] ?? 'aprobar';
$id     = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: ../paginas/dashboard/admin.php');
    exit;
}

$modelo  = new Usuario();
$adminId = $_SESSION['usuario_id'];

if ($accion === 'aprobar') {
    $resultado = $modelo->aprobar($id, $adminId);
    if ($resultado) {
        $_SESSION['flash_ok'] = 'Cuenta aprobada correctamente.';
    } else {
        $_SESSION['flash_err'] = 'Error al aprobar la cuenta. Verifica que el usuario exista.';
    }
} elseif ($accion === 'denegar') {
    $resultado = $modelo->denegar($id);
    if ($resultado) {
        $_SESSION['flash_ok'] = 'Solicitud denegada y eliminada.';
    } else {
        $_SESSION['flash_err'] = 'Error al denegar la solicitud.';
    }
}

$redirect = $_GET['redirect'] ?? 'admin';
if ($redirect === 'medicos') {
    header('Location: ../paginas/dashboard/medicos.php');
} else {
    header('Location: ../paginas/dashboard/admin.php');
}
exit;
