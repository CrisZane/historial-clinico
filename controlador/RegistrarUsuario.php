<?php
require_once __DIR__ . '/../modelo/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../paginas/registro.php');
    exit;
}

// Recoger campos
$nombre             = trim($_POST['nombre']             ?? '');
$apellido_paterno   = trim($_POST['apellido_paterno']   ?? '');
$apellido_materno   = trim($_POST['apellido_materno']   ?? '');
$telefono           = trim($_POST['telefono']           ?? '');
$email              = trim($_POST['email']              ?? '');
$rol                = trim($_POST['rol']                ?? '');
$password           = $_POST['password']                ?? '';
$password_confirmar = $_POST['password_confirmar']      ?? '';

// Solo para personal de salud
$especialidad       = trim($_POST['especialidad']       ?? '');
$cedula_profesional = trim($_POST['cedula_profesional'] ?? '');
$tipo_personal      = trim($_POST['tipo_personal']      ?? '');

// Campos base obligatorios para todos los roles
if (empty($nombre) || empty($apellido_paterno) || empty($email) || empty($rol) || empty($password) || empty($password_confirmar)) {
    header('Location: ../paginas/registro.php?error=campos&rol='.urlencode($rol));
    exit;
}

// Campos obligatorios SOLO para personal de salud
if (in_array($rol, ['medico','enfermera','recepcionista','laboratorista'])) {
    if (empty($cedula_profesional)) {
        header('Location: ../paginas/registro.php?error=campos&rol='.urlencode($rol));
        exit;
    }
}

// Validar contraseñas
if ($password !== $password_confirmar) {
    header('Location: ../paginas/registro.php?error=password&rol='.urlencode($rol));
    exit;
}

if (strlen($password) < 8) {
    header('Location: ../paginas/registro.php?error=corto&rol='.urlencode($rol));
    exit;
}

try {
    $db = Conexion::getInstance()->getConexion();
} catch (Exception $e) {
    header('Location: ../paginas/registro.php?error=db&rol='.urlencode($rol));
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Determinar el rol real en la BD según lo que seleccionó
// El formulario solo acepta 'salud' y 'admin' — 'paciente' bloqueado
if ($rol === 'paciente') {
    header('Location: ../paginas/registro.php?error=campos&rol=salud');
    exit;
}
$rol_bd = $rol;
if ($rol === 'salud') {
    // El tipo de personal define el rol real
    $roles_validos = ['medico','enfermera','recepcionista','laboratorista'];
    $rol_bd = in_array($tipo_personal, $roles_validos) ? $tipo_personal : 'medico';
}

try {
    $db->beginTransaction();

    // Verificar email duplicado (dentro de transaccion para evitar race condition)
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $db->rollBack();
        header('Location: ../paginas/registro.php?error=email&rol='.urlencode($rol));
        exit;
    }

    // Verificar cédula duplicada (solo si se proporcionó)
    if (!empty($cedula_profesional)) {
        $stmt2 = $db->prepare("SELECT id FROM usuarios WHERE cedula_profesional = ?");
        $stmt2->execute([$cedula_profesional]);
        if ($stmt2->fetch()) {
            $db->rollBack();
            header('Location: ../paginas/registro.php?error=cedula&rol='.urlencode($rol));
            exit;
        }
    }

    // Calcular siguiente ID manualmente para evitar 'Duplicate entry 0'
    $maxId = (int)$db->query("SELECT IFNULL(MAX(id), 0) FROM usuarios")->fetchColumn();
    $nextId = $maxId + 1;

    $guardar = $db->prepare("
        INSERT INTO usuarios
            (id, nombre, apellido_paterno, apellido_materno, email, password,
             telefono, rol, especialidad, cedula_profesional, activo, verificado)
        VALUES
            (:id, :nombre, :apellido_paterno, :apellido_materno, :email, :password,
             :telefono, :rol, :especialidad, :cedula_profesional, 0, 0)
    ");

    $guardar->execute([
        ':id'                 => $nextId,
        ':nombre'             => $nombre,
        ':apellido_paterno'   => $apellido_paterno,
        ':apellido_materno'   => $apellido_materno ?: null,
        ':email'              => $email,
        ':password'           => $password_hash,
        ':telefono'           => $telefono ?: null,
        ':rol'                => $rol_bd,
        ':especialidad'       => $especialidad ?: null,
        ':cedula_profesional' => $cedula_profesional ?: null,
    ]);

    $db->commit();
} catch (Exception $e) {
    if ($db->inTransaction()) $db->rollBack();
    header('Location: ../paginas/registro.php?error=db&rol='.urlencode($rol));
    exit;
}

header('Location: ../index.php?registro=ok');
exit;
