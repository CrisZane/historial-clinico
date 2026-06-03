<?php
/**
 * API PDF — SIHC
 * GET  /api/pdf.php?tipo=historia_clinica_general&id=5&paciente_id=2
 * Devuelve metadata + URL del visor PDF, o genera descarga directa con ?download=1
 */
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/conexion.php';

$tipo        = trim($_GET['tipo']        ?? '');
$id          = (int)($_GET['id']         ?? 0);
$paciente_id = (int)($_GET['paciente_id']?? 0);
$download    = !empty($_GET['download']);

if (!$tipo || !$id || !$paciente_id) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Parámetros incompletos.']);
    exit;
}

$db       = Conexion::getInstance()->getConexion();
$pacModel = new Paciente();
$paciente = $pacModel->obtenerPorId($paciente_id);

if (!$paciente) {
    http_response_code(404);
    echo json_encode(['ok'=>false,'error'=>'Paciente no encontrado.']);
    exit;
}

// Verificar pertenencia al médico
$esAdmin      = tieneRol('admin','admin_supremo');
$esSecretaria = tieneRol('secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
if (!$esAdmin && (int)$paciente['medico_id'] !== (int)$medicoSesion) {
    http_response_code(403);
    echo json_encode(['ok'=>false,'error'=>'Sin autorización.']);
    exit;
}

$histModel = new Historial();
$datos     = $histModel->obtenerPorId($tipo, $id);
if (!$datos) {
    http_response_code(404);
    echo json_encode(['ok'=>false,'error'=>'Historial no encontrado.']);
    exit;
}

$stmtM = $db->prepare("SELECT nombre, apellido_paterno, apellido_materno, cedula_profesional, especialidad, nombre_clinica, numero_consultorio, direccion_clinica FROM usuarios WHERE id=?");
$stmtM->execute([$datos['medico_id'] ?? 0]);
$medico = $stmtM->fetch() ?: [];

$nac  = new DateTime($paciente['fecha_nacimiento']);
$edad = $nac->diff(new DateTime())->y;

$nombrePaciente = trim($paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno']??''));
$nombreMedico   = trim(($medico['nombre']??'').' '.($medico['apellido_paterno']??''));
$tituloDoc      = Historial::$tipos[$tipo]['nombre'] ?? ucfirst(str_replace('_',' ',$tipo));

if ($download) {
    // Incluir el controlador DescargarPDF directamente como HTML imprimible
    include __DIR__ . '/../controlador/DescargarPDF.php';
    exit;
}

// Modo JSON: devolver metadata y URL
$urlBase  = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
$pathBase = rtrim(dirname($_SERVER['SCRIPT_NAME'], 2), '/');
$urlVisor = $urlBase . $pathBase . '/controlador/DescargarPDF.php'
          . '?tipo=' . urlencode($tipo)
          . '&id=' . $id
          . '&paciente_id=' . $paciente_id;

header('Content-Type: application/json');
echo json_encode([
    'ok'  => true,
    'url' => $urlVisor,
    'meta'=> [
        'paciente'   => $nombrePaciente,
        'expediente' => $paciente['numero_expediente'],
        'medico'     => 'Dr. ' . $nombreMedico,
        'tipo'       => $tituloDoc,
        'fecha'      => date('d/m/Y H:i'),
    ]
]);
