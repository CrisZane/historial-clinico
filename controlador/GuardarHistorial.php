<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php'); exit;
}

require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/Paciente.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../paginas/dashboard.php'); exit;
}

$tipo        = trim($_POST['tipo_historial'] ?? '');
$paciente_id = (int)($_POST['paciente_id']   ?? 0);

if (!$tipo || !$paciente_id) {
    $_SESSION['flash_err'] = 'Faltan datos obligatorios (tipo o paciente).';
    header('Location: ../paginas/dashboard.php'); exit;
}

// Verificar que el tipo sea válido
if (!isset(Historial::$tipos[$tipo])) {
    $_SESSION['flash_err'] = 'Tipo de historial no reconocido.';
    header('Location: ../paginas/dashboard.php'); exit;
}

// Verificar pertenencia del paciente
$pacModel     = new Paciente();
$esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
$esSecretaria = ($_SESSION['usuario_rol'] === 'secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
$paciente     = $esAdmin ? $pacModel->obtenerPorId($paciente_id) : $pacModel->obtenerPorIdYMedico($paciente_id, $medicoSesion);

if (!$paciente) {
    $_SESSION['flash_err'] = 'Paciente no encontrado o sin autorización.';
    header('Location: ../paginas/pacientes.php'); exit;
}

// Construir datos: todo el POST excepto campos de control
$datos = $_POST;
unset($datos['tipo_historial']);

// Convertir checkboxes a 0/1 (los checkboxes solo llegan en POST si están marcados)
$campos_bool = [
    'ahf_diabetes','ahf_hipertension','ahf_cancer','ahf_cardiopatia','ahf_nefropatia','ahf_psiquiatrico',
    'apnp_tabaquismo','apnp_alcoholismo','apnp_toxicomanias',
    'app_diabetes','app_hipertension','app_asma','app_transfusiones',
    'ago_dismenorrea','consentimiento_informado','urgente',
    'lactancia_materna','llanto_inmediato','cianosis_neonatal','ictericia_neonatal',
    'cartilla_actualizada','uso_hilo_dental','uso_enjuague',
    'preguntas_resueltas',
];
foreach ($campos_bool as $campo) {
    $datos[$campo] = isset($_POST[$campo]) ? 1 : 0;
}

// El médico que guarda siempre es el de la sesión (o el asignado si es secretaria)
$datos['medico_id'] = $medicoSesion;

// Limpiar strings vacíos a null para no romper columnas numéricas
foreach ($datos as $k => $v) {
    if ($v === '') $datos[$k] = null;
}

try {
    $modelo = new Historial();
    $id = $modelo->guardar($tipo, $datos);
    $_SESSION['flash_ok'] = 'Historial guardado correctamente.';
    header("Location: ../paginas/ver_historial.php?tipo=$tipo&id=$id");
} catch (Exception $e) {
    $_SESSION['flash_err'] = 'Error al guardar: ' . $e->getMessage();
    header("Location: ../paginas/seleccionar_historial.php?paciente_id=$paciente_id");
}
exit;
