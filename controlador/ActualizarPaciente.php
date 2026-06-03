<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../index.php'); exit; }

require_once __DIR__ . '/../modelo/Paciente.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../paginas/pacientes.php'); exit;
}

$id = (int)($_POST['id'] ?? 0);
if (!$id) { header('Location: ../paginas/pacientes.php'); exit; }

// Verificar pertenencia antes de actualizar
$pacModel     = new Paciente();
$esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
$esSecretaria = ($_SESSION['usuario_rol'] === 'secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
$paciente     = $pacModel->obtenerPorId($id);

if (!$paciente) {
    $_SESSION['flash_err'] = 'Paciente no encontrado.';
    header('Location: ../paginas/pacientes.php'); exit;
}
if (!$esAdmin && (int)$paciente['medico_id'] !== (int)$medicoSesion) {
    $_SESSION['flash_err'] = 'Sin autorización para editar este paciente.';
    header('Location: ../paginas/pacientes.php'); exit;
}

// Campos permitidos — coinciden exactamente con columnas de la tabla `pacientes`
$campos = [
    'nombre','apellido_paterno','apellido_materno',
    'fecha_nacimiento','sexo','estado_civil',
    'curp','nss',
    'escolaridad','ocupacion','religion','grupo_etnico',
    'lugar_nacimiento','nacionalidad',
    'calle','numero_exterior','numero_interior',
    'colonia','municipio','estado','cp',
    'telefono_casa','telefono_celular','email',
    'contacto_emergencia_nombre','contacto_emergencia_parentesco','contacto_emergencia_telefono',
    'derechohabiencia','numero_derechohabiencia',
];

$datos = [];
foreach ($campos as $campo) {
    if (array_key_exists($campo, $_POST)) {
        $datos[$campo] = trim($_POST[$campo]);
    }
}

$pacModel->actualizar($id, $datos);
$_SESSION['flash_ok'] = 'Datos del paciente actualizados correctamente.';
header('Location: ../paginas/editar_paciente.php?id=' . $id);
exit;
