<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../index.php'); exit; }

require_once __DIR__ . '/../modelo/Cita.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../paginas/citas.php');
    exit;
}

// Secretaria puede agendar citas en nombre del médico asignado
$rolActual  = $_SESSION['usuario_rol'];
$medicoId   = ($rolActual === 'secretaria' && !empty($_POST['medico_override_id']))
              ? (int)$_POST['medico_override_id']
              : (int)$_SESSION['usuario_id'];

if ($rolActual === 'secretaria') {
    $medicoAsignado = (int)($_SESSION['medico_asignado_id'] ?? 0);
    if ($medicoId !== $medicoAsignado) {
        $_SESSION['flash_error'] = 'No tienes autorizacion para agendar citas de este medico.';
        header('Location: ../paginas/citas.php'); exit;
    }
}

$pacienteId  = (int)($_POST['paciente_id'] ?? 0);
$fecha       = trim($_POST['fecha']       ?? '');
$hora        = trim($_POST['hora']        ?? '');
$motivo      = trim($_POST['motivo']      ?? '');
$consultorio = trim($_POST['consultorio'] ?? '');
$notas       = trim($_POST['notas_doctor']?? '');

if (!$pacienteId || !$fecha || !$hora) {
    $_SESSION['flash_ok'] = '';
    header('Location: ../paginas/citas.php?error=campos');
    exit;
}

$db   = Conexion::getInstance()->getConexion();
$stmt = $db->prepare("SELECT nombre, apellido_paterno, apellido_materno, nombre_clinica, numero_consultorio, direccion_clinica FROM usuarios WHERE id=?");
$stmt->execute([$medicoId]);
$medico = $stmt->fetch();

$token = bin2hex(random_bytes(16));

$citaModel = new Cita();
$citaId    = $citaModel->crear([
    'paciente_id'        => $pacienteId,
    'medico_id'          => $medicoId,
    'fecha'              => $fecha,
    'hora'               => $hora,
    'motivo'             => $motivo,
    'consultorio'        => $consultorio ?: ($medico['numero_consultorio'] ?? ''),
    'notas_doctor'       => $notas,
    'nombre_clinica'     => $medico['nombre_clinica']     ?? '',
    'direccion_clinica'  => $medico['direccion_clinica']  ?? '',
    'estado'             => 'pendiente',
    'token_confirmacion' => $token,
    'fecha_hora'         => $fecha . ' ' . $hora . ':00',
]);

// Correo al paciente
$pacModel = new Paciente();
$paciente = $pacModel->obtenerPorId($pacienteId);

if ($paciente && !empty($paciente['email'])) {
    $nombreDoc    = 'Dr. ' . $medico['nombre'] . ' ' . $medico['apellido_paterno'];
    $fechaFormato = date('d/m/Y', strtotime($fecha));
    $horaFormato  = substr($hora, 0, 5);
    $urlBase      = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
    $urlConfirmar = $urlBase . '/controlador/ConfirmarCita.php?token=' . $token . '&accion=confirmada';
    $urlCancelar  = $urlBase . '/controlador/ConfirmarCita.php?token=' . $token . '&accion=cancelada';

    $asunto = "Cita médica — $fechaFormato a las $horaFormato";
    $cuerpo = "<html><body style='font-family:Arial,sans-serif;max-width:520px;margin:0 auto;'>
        <div style='background:#1a56db;padding:24px 28px;border-radius:10px 10px 0 0;'>
            <h2 style='color:#fff;margin:0;'>SIHC — Recordatorio de cita</h2>
        </div>
        <div style='background:#f8fafc;padding:24px 28px;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 10px 10px;'>
            <p>Hola <strong>" . htmlspecialchars($paciente['nombre']) . "</strong>, tienes una cita con <strong>$nombreDoc</strong>.</p>
            <p><strong>Fecha:</strong> $fechaFormato &nbsp;|&nbsp; <strong>Hora:</strong> $horaFormato</p>
            " . ($motivo ? "<p><strong>Motivo:</strong> " . htmlspecialchars($motivo) . "</p>" : '') . "
            <div style='margin:20px 0;display:flex;gap:12px;'>
                <a href='$urlConfirmar' style='background:#16a34a;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;'>Confirmar</a>
                <a href='$urlCancelar'  style='background:#dc2626;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;'>Cancelar</a>
            </div>
        </div>
    </body></html>";

    require_once __DIR__ . '/../libs/PHPMailer/Exception.php';
    require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
    try {
        // Configuración del servidor SMTP de Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'cgonzalezzane@gmail.com'; // Tu correo
        $mail->Password   = 'pgbm ylrf amme hbdl';     // Tu App Password
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remitente y destinatario
        $mail->setFrom('cgonzalezzane@gmail.com', 'Clínica SIHC');
        $mail->addAddress($paciente['email'], $paciente['nombre']);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpo;

        $mail->send();
        $citaModel->marcarCorreoEnviado($citaId);
    } catch (Exception $e) {
        // El correo no se pudo enviar, pero la cita ya se guardó
        error_log("Error al enviar correo de cita: {$mail->ErrorInfo}");
    }
}

$_SESSION['flash_ok'] = 'Cita agendada correctamente.';
header('Location: ../paginas/citas.php');
exit;
