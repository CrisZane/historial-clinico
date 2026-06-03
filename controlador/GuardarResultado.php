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

// Recoger campos de laboratorio dinámicos (lab_*)
$lab_json = [];
foreach ($_POST as $k => $v) {
    if (strpos($k, 'lab_') === 0 && trim($v) !== '') {
        $lab_json[substr($k, 4)] = trim($v);
    }
}

try {
    $stmt = $db->prepare("INSERT INTO resultados_estudio
        (paciente_id, medico_id, tipo, nombre_estudio, fecha_estudio, institucion,
         resultados_json, resultados_texto, hallazgos, impresion_diagnostica,
         medico_interpreta, interpretacion_medico, conducta)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $paciente_id,
        $medicoSesion,
        trim($_POST['tipo']                  ?? ''),
        trim($_POST['nombre_estudio']        ?? ''),
        trim($_POST['fecha_estudio']         ?? date('Y-m-d')),
        trim($_POST['institucion']           ?? '') ?: null,
        $lab_json ? json_encode($lab_json, JSON_UNESCAPED_UNICODE) : null,
        trim($_POST['resultados_texto']      ?? '') ?: null,
        trim($_POST['hallazgos']             ?? '') ?: null,
        trim($_POST['impresion_diagnostica'] ?? '') ?: null,
        trim($_POST['medico_interpreta']     ?? '') ?: null,
        trim($_POST['interpretacion_medico'] ?? '') ?: null,
        trim($_POST['conducta']              ?? '') ?: null,
    ]);

    $_SESSION['flash_ok'] = 'Resultado guardado correctamente.';
} catch (Exception $e) {
    $_SESSION['flash_err'] = 'Error al guardar el resultado: ' . $e->getMessage();
}

header('Location: ../paginas/resultados_estudio.php?paciente_id=' . $paciente_id);
exit;
