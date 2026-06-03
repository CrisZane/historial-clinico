<?php
/**
 * API Correo — SIHC
 * POST /api/correo.php
 * Body JSON: { "tipo": "cita"|"resultado"|"recordatorio", "cita_id": N, "paciente_id": N }
 * Envía correo al paciente vía PHPMailer + Gmail SMTP y retorna { ok, enviado, mensaje }
 */
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/conexion.php';

// PHPMailer
require_once __DIR__ . '/../libs/PHPMailer/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

header('Content-Type: application/json');

// ─── Configuración SMTP ──────────────────────────────────────────────────────
// Cambia estas credenciales por las tuyas
define('SMTP_HOST',     'smtp.gmail.com');
define('SMTP_PORT',     587);
define('SMTP_USER',     'cgonzalezzane@gmail.com');
define('SMTP_PASS',     'pgbm ylrf amme hbdl');   // App Password de Google
define('SMTP_FROM_NAME','SIHC Sistema Médico');
// ─────────────────────────────────────────────────────────────────────────────

// Aceptar JSON o form-data
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$tipo        = trim($input['tipo']        ?? '');
$paciente_id = (int)($input['paciente_id']?? 0);
$cita_id     = (int)($input['cita_id']    ?? 0);
$asunto_extra = trim($input['asunto']     ?? '');
$mensaje_extra= trim($input['mensaje']    ?? '');

if (!$tipo || !$paciente_id) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'Faltan: tipo y paciente_id.']);
    exit;
}

$db       = Conexion::getInstance()->getConexion();
$pacModel = new Paciente();
$paciente = $pacModel->obtenerPorId($paciente_id);

if (!$paciente || empty($paciente['email'])) {
    http_response_code(404);
    echo json_encode(['ok'=>false,'error'=>'Paciente no encontrado o sin correo registrado.']);
    exit;
}

// Verificar pertenencia
$esAdmin      = tieneRol('admin','admin_supremo');
$esSecretaria = tieneRol('secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
if (!$esAdmin && (int)$paciente['medico_id'] !== (int)$medicoSesion) {
    http_response_code(403);
    echo json_encode(['ok'=>false,'error'=>'Sin autorización para este paciente.']);
    exit;
}

// Datos del médico
$stmtM = $db->prepare("SELECT nombre, apellido_paterno, especialidad, nombre_clinica, numero_consultorio FROM usuarios WHERE id=?");
$stmtM->execute([$medicoSesion]);
$medico = $stmtM->fetch() ?: [];
$nombreDoc = 'Dr. ' . trim(($medico['nombre']??'').' '.($medico['apellido_paterno']??''));

// Construir contenido según tipo
$asunto = '';
$cuerpo = '';
$nombrePac = htmlspecialchars($paciente['nombre']);

switch ($tipo) {
    case 'cita':
        if (!$cita_id) {
            http_response_code(400);
            echo json_encode(['ok'=>false,'error'=>'cita_id requerido para tipo=cita.']);
            exit;
        }
        $stmtC = $db->prepare("SELECT fecha, hora, motivo, consultorio, token_confirmacion FROM citas WHERE id=? AND paciente_id=?");
        $stmtC->execute([$cita_id, $paciente_id]);
        $cita = $stmtC->fetch();
        if (!$cita) {
            http_response_code(404);
            echo json_encode(['ok'=>false,'error'=>'Cita no encontrada.']);
            exit;
        }
        $fecha      = date('d/m/Y', strtotime($cita['fecha']));
        $hora       = substr($cita['hora'], 0, 5);
        $urlBase    = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
        $pathBase   = rtrim(dirname($_SERVER['SCRIPT_NAME'], 2), '/');
        $urlConfirm = $urlBase . $pathBase . '/controlador/ConfirmarCita.php?token=' . $cita['token_confirmacion'] . '&accion=confirmada';
        $urlCancel  = $urlBase . $pathBase . '/controlador/ConfirmarCita.php?token=' . $cita['token_confirmacion'] . '&accion=cancelada';

        $asunto = "Recordatorio de cita — $fecha a las $hora";
        $cuerpo = "
        <h3 style='margin-top:0;color:#0f172a;font-size:20px;'>Hola $nombrePac,</h3>
        <p>Te recordamos que tienes una cita médica programada con <strong>$nombreDoc</strong>.</p>
        
        <table style='width:100%;border-collapse:collapse;margin:24px 0;background:#f8fafc;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;'>
            <tr>
                <td style='padding:12px 16px;border-bottom:1px solid #e2e8f0;width:30%;color:#64748b;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:0.05em;'>Fecha</td>
                <td style='padding:12px 16px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;font-size:15px;'>$fecha</td>
            </tr>
            <tr>
                <td style='padding:12px 16px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:0.05em;'>Hora</td>
                <td style='padding:12px 16px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;font-size:15px;'>$hora</td>
            </tr>
            " . (!empty($cita['motivo']) ? "<tr>
                <td style='padding:12px 16px;border-bottom:1px solid #e2e8f0;color:#64748b;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:0.05em;'>Motivo</td>
                <td style='padding:12px 16px;border-bottom:1px solid #e2e8f0;color:#0f172a;'>".htmlspecialchars($cita['motivo'])."</td>
            </tr>" : '') . "
            " . (!empty($medico['nombre_clinica']) ? "<tr>
                <td style='padding:12px 16px;color:#64748b;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:0.05em;'>Clínica</td>
                <td style='padding:12px 16px;color:#0f172a;'>".htmlspecialchars($medico['nombre_clinica'])."</td>
            </tr>" : '') . "
        </table>
        
        <p style='margin-bottom:24px;'>Por favor, confirma tu asistencia haciendo clic en uno de los siguientes botones:</p>
        
        <table width='100%' cellpadding='0' cellspacing='0' border='0'>
            <tr>
                <td align='center' style='padding-right:10px;'>
                    <a href='$urlConfirm' style='display:inline-block;background-color:#059669;color:#ffffff;padding:14px 24px;border-radius:8px;text-decoration:none;font-weight:bold;font-size:15px;width:100%;box-sizing:border-box;text-align:center;'>✓ Confirmar</a>
                </td>
                <td align='center' style='padding-left:10px;'>
                    <a href='$urlCancel' style='display:inline-block;background-color:#ef4444;color:#ffffff;padding:14px 24px;border-radius:8px;text-decoration:none;font-weight:bold;font-size:15px;width:100%;box-sizing:border-box;text-align:center;'>✗ Cancelar</a>
                </td>
            </tr>
        </table>";
        break;

    case 'resultado':
        $asunto = 'Tus Resultados Médicos Están Disponibles';
        $cuerpo = "
        <h3 style='margin-top:0;color:#0f172a;font-size:20px;'>Hola $nombrePac,</h3>
        <p>Te informamos que tus <strong>resultados de estudios médicos</strong> ya se encuentran disponibles en nuestro sistema seguro.</p>
        <p>Puedes consultarlos en tu próxima visita o comunicarte con la clínica para que <strong>$nombreDoc</strong> los revise contigo detalladamente.</p>
        <div style='background:#eff6ff;border-left:4px solid #3b82f6;padding:16px;margin-top:24px;color:#1e40af;border-radius:0 8px 8px 0;font-size:14px;'>
            <em>Nota: Te recordamos que la interpretación de estos resultados debe ser realizada exclusivamente por un profesional de la salud.</em>
        </div>";
        break;

    case 'recordatorio':
        $asunto = $asunto_extra ?: 'Aviso Importante — Seguimiento Médico';
        $cuerpo = "
        <h3 style='margin-top:0;color:#0f172a;font-size:20px;'>Hola $nombrePac,</h3>
        " . ($mensaje_extra
            ? "<p style='font-size:15px;color:#334155;line-height:1.6;'>" . nl2br(htmlspecialchars($mensaje_extra)) . "</p>"
            : "<p>Tu médico tratante, <strong>$nombreDoc</strong>, ha solicitado que te comuniques con la clínica a la brevedad para un seguimiento médico.</p>") . "
        ";
        break;

    default:
        http_response_code(400);
        echo json_encode(['ok'=>false,'error'=>"Tipo '$tipo' no reconocido. Usa: cita, resultado, recordatorio."]);
        exit;
}

// Plantilla base del correo (Premium Email Design)
$html = "
<!DOCTYPE html>
<html>
<body style='font-family:\"Helvetica Neue\",Helvetica,Arial,sans-serif;color:#334155;margin:0;padding:20px;background-color:#f1f5f9;'>
    <table width='100%' cellpadding='0' cellspacing='0' border='0' style='max-width:600px;margin:0 auto;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);'>
        <tr>
            <td style='background:linear-gradient(135deg, #0052cc, #1a6ef5);padding:30px 40px;text-align:center;'>
                <h2 style='color:#ffffff;margin:0;font-size:24px;font-weight:800;letter-spacing:-0.5px;'>Consultorio Médico</h2>
                <p style='color:#bfdbfe;margin:5px 0 0;font-size:14px;'>Atención y Cuidado Profesional</p>
            </td>
        </tr>
        <tr>
            <td style='padding:40px;line-height:1.7;font-size:15px;color:#334155;'>
                $cuerpo
            </td>
        </tr>
        <tr>
            <td style='background-color:#f8fafc;padding:24px 40px;text-align:center;border-top:1px solid #e2e8f0;'>
                <p style='margin:0;font-size:12px;color:#64748b;'>
                    Este mensaje fue generado de forma automática y confidencial.<br>
                    Por favor no respondas a este correo. Si tienes dudas, comunícate directamente con tu clínica.
                </p>
                <div style='margin-top:14px;font-weight:800;color:#cbd5e1;font-size:10px;letter-spacing:1.5px;'>SIHC PLATFORM</div>
            </td>
        </tr>
    </table>
</body>
</html>";

// ─── Enviar con PHPMailer + Gmail SMTP ───────────────────────────────────────
$enviado    = false;
$error_mail = '';

$mail = new PHPMailer(true);
try {
    // Configuración SMTP
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = SMTP_PORT;
    $mail->CharSet    = 'UTF-8';

    // Timeouts más generosos para hosting compartido
    $mail->Timeout    = 30;
    $mail->SMTPKeepAlive = false;

    // Remitente y destinatario
    $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);
    $mail->addReplyTo(SMTP_USER, SMTP_FROM_NAME);
    $mail->addAddress($paciente['email'], $paciente['nombre']);

    // Contenido
    $mail->isHTML(true);
    $mail->Subject = $asunto;
    $mail->Body    = $html;
    // Versión texto plano como fallback
    $mail->AltBody = strip_tags(str_replace(['<br>','<br/>','<br />','</p>','</h3>'], "\n", $cuerpo));

    $mail->send();
    $enviado = true;

} catch (PHPMailerException $e) {
    $error_mail = "PHPMailer: " . $mail->ErrorInfo;
    error_log("SIHC Correo Error: " . $mail->ErrorInfo);
} catch (Exception $e) {
    $error_mail = "Error general: " . $e->getMessage();
    error_log("SIHC Correo Error General: " . $e->getMessage());
}

// Registrar envío en la BD
try {
    $db->prepare("INSERT INTO logs_correo (paciente_id, usuario_id, tipo, asunto, enviado_ok, created_at) VALUES (?,?,?,?,?,NOW())")
       ->execute([$paciente_id, $_SESSION['usuario_id'], $tipo, $asunto, $enviado ? 1 : 0]);
} catch (Exception $e) { /* tabla opcional */ }

echo json_encode([
    'ok'      => true,
    'enviado' => $enviado,
    'mensaje' => $enviado
        ? "Correo enviado correctamente a {$paciente['email']}."
        : "No se pudo enviar el correo. " . $error_mail,
    'destinatario' => $paciente['email'],
    'tipo'         => $tipo,
    'asunto'       => $asunto,
]);
