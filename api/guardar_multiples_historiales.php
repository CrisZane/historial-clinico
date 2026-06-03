<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/conexion.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$paciente_id = (int)($input['paciente_id'] ?? 0);
$mapeo = $input['mapeo'] ?? [];

if (!$paciente_id || empty($mapeo)) {
    echo json_encode(['ok'=>false, 'error'=>'Faltan datos obligatorios.']);
    exit;
}

$esSecretaria = ($_SESSION['usuario_rol'] === 'secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];

$modelo = new Historial();
$creados = [];

try {
    foreach ($mapeo as $tipo => $datos) {
        // Soporte para resultados_estudio (no está en Historial::$tipos)
        if ($tipo === 'resultados_estudio') {
            $stmt = $db->prepare("INSERT INTO resultados_estudio (paciente_id, medico_id, tipo, nombre_estudio, fecha_estudio, institucion, resultados_texto, impresion_diagnostica) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([
                $paciente_id,
                $medicoSesion,
                $datos['tipo'] ?? 'laboratorio_otro',
                $datos['nombre_estudio'] ?? 'Resultados de Laboratorio AI',
                $datos['fecha_estudio'] ?? date('Y-m-d'),
                $datos['institucion'] ?? null,
                $datos['resultados_texto'] ?? null,
                $datos['impresion_diagnostica'] ?? null
            ]);
            $creados[] = $db->lastInsertId();
            continue;
        }

        if (!isset(Historial::$tipos[$tipo])) continue;
        
        $datos['paciente_id'] = $paciente_id;
        $datos['medico_id'] = $medicoSesion;
        $datos['fecha_elaboracion'] = date('Y-m-d');
        
        // Convertir strings vacíos a null
        foreach ($datos as $k => $v) {
            if ($v === '') $datos[$k] = null;
        }

        $id = $modelo->guardar($tipo, $datos);
        $creados[] = $id;
    }
    echo json_encode(['ok'=>true, 'mensaje'=>'Se guardaron ' . count($creados) . ' historiales correctamente.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false, 'error'=>$e->getMessage()]);
}
