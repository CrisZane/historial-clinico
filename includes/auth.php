<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Timeout de inactividad: 30 minutos
$timeout = 1800;
if (isset($_SESSION['ultimo_acceso']) && (time() - $_SESSION['ultimo_acceso']) > $timeout) {
    session_unset();
    session_destroy();
    header('Location: ' . str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/', strlen($_SERVER['DOCUMENT_ROOT'])) - 1) . 'index.php?error=timeout');
    exit;
}
if (isset($_SESSION['usuario_id'])) {
    $_SESSION['ultimo_acceso'] = time();
}

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/', strlen($_SERVER['DOCUMENT_ROOT'])) - 1) . 'index.php');
    exit;
}

function requiereRol(...$roles) {
    if (!in_array($_SESSION['usuario_rol'], $roles)) {
        header('Location: ../index.php?error=acceso');
        exit;
    }
}

function tieneRol(...$roles): bool {
    return in_array($_SESSION['usuario_rol'], $roles);
}
