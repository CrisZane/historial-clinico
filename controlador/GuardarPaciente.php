<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../index.php'); exit; }

require_once __DIR__ . '/../modelo/Paciente.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../paginas/pacientes.php'); exit;
}

// Whitelist exacta según columnas reales de la tabla `pacientes` en la BD
$camposPermitidos = [
    'nombre', 'apellido_paterno', 'apellido_materno',
    'fecha_nacimiento', 'sexo', 'estado_civil',
    'curp', 'nss',
    'escolaridad', 'ocupacion', 'religion', 'grupo_etnico',
    'lugar_nacimiento',   // ← columna real en BD (no estado_nacimiento)
    'nacionalidad',
    'calle', 'numero_exterior', 'numero_interior',
    'colonia', 'municipio', 'estado', 'cp',
    'telefono_casa', 'telefono_celular', 'email',
    'contacto_emergencia_nombre', 'contacto_emergencia_parentesco', 'contacto_emergencia_telefono',
    'derechohabiencia', 'numero_derechohabiencia',
    'medico_id'
];

// El campo del formulario usa 'numero_seguro_social' pero en BD es 'nss'
if (!empty($_POST['numero_seguro_social'])) {
    $_POST['nss'] = trim($_POST['numero_seguro_social']);
}

$datos = [];
foreach ($camposPermitidos as $campo) {
    if (array_key_exists($campo, $_POST)) {
        $val = trim($_POST[$campo]);
        $datos[$campo] = ($val !== '') ? $val : null;
    }
}

// El campo del formulario se llama estado_nacimiento pero en BD es lugar_nacimiento
if (!empty($_POST['estado_nacimiento'])) {
    // Convertir código de estado (AS, BC...) a nombre completo si es necesario
    $estadosCodigo = [
        'AS'=>'Aguascalientes','BC'=>'Baja California','BS'=>'Baja California Sur',
        'CC'=>'Campeche','CS'=>'Chiapas','CH'=>'Chihuahua','DF'=>'Ciudad de México',
        'CO'=>'Coahuila','CL'=>'Colima','DG'=>'Durango','MC'=>'Estado de México',
        'GT'=>'Guanajuato','GR'=>'Guerrero','HG'=>'Hidalgo','JC'=>'Jalisco',
        'MN'=>'Michoacán','MS'=>'Morelos','NT'=>'Nayarit','NL'=>'Nuevo León',
        'OC'=>'Oaxaca','PL'=>'Puebla','QT'=>'Querétaro','QR'=>'Quintana Roo',
        'SP'=>'San Luis Potosí','SL'=>'Sinaloa','SR'=>'Sonora','TC'=>'Tabasco',
        'TS'=>'Tamaulipas','TL'=>'Tlaxcala','VZ'=>'Veracruz','YN'=>'Yucatán',
        'ZS'=>'Zacatecas','NE'=>'Nacido en el extranjero'
    ];
    $codigo = trim($_POST['estado_nacimiento']);
    $datos['lugar_nacimiento'] = $estadosCodigo[$codigo] ?? $codigo;
}

// Asignar médico
$rolActual = $_SESSION['usuario_rol'];
if ($rolActual === 'secretaria') {
    $datos['medico_id'] = $_SESSION['medico_asignado_id'] ?? $_SESSION['usuario_id'];
} else {
    $datos['medico_id'] = $_SESSION['usuario_id'];
}

try {
    $modelo = new Paciente();
    $id     = $modelo->crear($datos);
    $_SESSION['flash_ok'] = 'Paciente registrado correctamente.';
    header("Location: ../paginas/paciente.php?id=$id");
} catch (Exception $e) {
    $_SESSION['flash_err'] = 'Error al guardar el paciente: ' . $e->getMessage();
    header("Location: ../paginas/nuevo_paciente.php");
}
exit;
