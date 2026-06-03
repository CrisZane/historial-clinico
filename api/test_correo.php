<?php
/**
 * Página de diagnóstico de correo — SOLO PARA PRUEBAS
 * Accede a: tu-sitio.com/api/test_correo.php
 * ELIMINAR DESPUÉS DE PROBAR
 */
session_start();
require_once __DIR__ . '/../includes/auth.php';
requiereRol('admin', 'admin_supremo');

require_once __DIR__ . '/../libs/PHPMailer/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

$resultado = '';
$debug_log = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_destino = trim($_POST['email'] ?? '');
    
    if (empty($email_destino)) {
        $resultado = '<div style="color:red;">⚠ Ingresa un correo de destino.</div>';
    } else {
        $mail = new PHPMailer(true);
        
        // Capturar debug output
        ob_start();
        
        try {
            $mail->SMTPDebug  = SMTP::DEBUG_SERVER; // Muestra comunicación con servidor SMTP
            $mail->Debugoutput = function($str, $level) {
                echo htmlspecialchars($str) . "<br>";
            };
            
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'cgonzalezzane@gmail.com';
            $mail->Password   = 'pgbm ylrf amme hbdl';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';
            $mail->Timeout    = 30;

            $mail->setFrom('cgonzalezzane@gmail.com', 'SIHC Test');
            $mail->addAddress($email_destino);

            $mail->isHTML(true);
            $mail->Subject = 'SIHC — Prueba de correo (' . date('H:i:s') . ')';
            $mail->Body    = '
                <div style="font-family:Arial;max-width:500px;margin:0 auto;padding:30px;background:#f8fafc;border-radius:12px;">
                    <h2 style="color:#059669;">✓ Correo de prueba exitoso</h2>
                    <p>Si estás leyendo este mensaje, el sistema de correos de <strong>SIHC</strong> funciona correctamente.</p>
                    <p style="color:#64748b;font-size:12px;">Enviado: ' . date('d/m/Y H:i:s') . '</p>
                </div>';
            $mail->AltBody = 'Correo de prueba SIHC - ' . date('d/m/Y H:i:s');

            $mail->send();
            $resultado = '<div style="color:#059669;font-weight:bold;font-size:18px;">✓ ¡Correo enviado exitosamente a ' . htmlspecialchars($email_destino) . '!</div>
                          <p>Revisa tu bandeja de entrada (y spam) en unos minutos.</p>';
            
        } catch (PHPMailerException $e) {
            $resultado = '<div style="color:#dc2626;font-weight:bold;font-size:16px;">✗ Error al enviar correo</div>
                          <p><strong>Error PHPMailer:</strong> ' . htmlspecialchars($mail->ErrorInfo) . '</p>';
        } catch (Exception $e) {
            $resultado = '<div style="color:#dc2626;font-weight:bold;font-size:16px;">✗ Error general</div>
                          <p>' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        
        $debug_log = ob_get_clean();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIHC — Diagnóstico de Correo</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #0f172a; color: #e2e8f0; padding: 40px; }
        .container { max-width: 700px; margin: 0 auto; }
        .card { background: #1e293b; border-radius: 12px; padding: 30px; margin-bottom: 20px; border: 1px solid #334155; }
        h1 { color: #38bdf8; margin-top: 0; }
        label { display: block; margin-bottom: 6px; font-weight: 600; color: #94a3b8; }
        input[type="email"] { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #475569; background: #0f172a; color: #e2e8f0; font-size: 15px; box-sizing: border-box; }
        button { background: linear-gradient(135deg, #0052cc, #1a6ef5); color: white; border: none; padding: 14px 28px; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 12px; width: 100%; }
        button:hover { opacity: 0.9; }
        .result { margin-top: 20px; padding: 20px; border-radius: 8px; background: #0f172a; border: 1px solid #334155; }
        .debug { margin-top: 20px; padding: 16px; background: #0c0c0c; border-radius: 8px; font-family: 'Consolas', monospace; font-size: 11px; color: #a3e635; max-height: 400px; overflow-y: auto; word-break: break-all; border: 1px solid #334155; }
        .info { background: #172554; border-left: 4px solid #3b82f6; padding: 16px; border-radius: 0 8px 8px 0; margin-bottom: 20px; font-size: 13px; color: #93c5fd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🔧 Diagnóstico de Correo SIHC</h1>
            <div class="info">
                <strong>Configuración actual:</strong><br>
                SMTP: smtp.gmail.com:587 (STARTTLS)<br>
                Remitente: cgonzalezzane@gmail.com<br>
                Método: PHPMailer + Gmail App Password
            </div>
            
            <form method="POST">
                <label for="email">Correo de destino (para recibir la prueba):</label>
                <input type="email" id="email" name="email" placeholder="tu-correo@gmail.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                <button type="submit">📧 Enviar correo de prueba</button>
            </form>
            
            <?php if ($resultado): ?>
            <div class="result"><?= $resultado ?></div>
            <?php endif; ?>
        </div>
        
        <?php if ($debug_log): ?>
        <div class="card">
            <h3 style="margin-top:0;color:#fbbf24;">📋 Log de comunicación SMTP</h3>
            <p style="font-size:12px;color:#94a3b8;">Esta información muestra la comunicación detallada con el servidor de Gmail:</p>
            <div class="debug"><?= $debug_log ?></div>
        </div>
        <?php endif; ?>
        
        <div class="card" style="border-color:#dc2626;">
            <h3 style="margin-top:0;color:#f87171;">⚠ Seguridad</h3>
            <p style="font-size:13px;color:#94a3b8;">
                Esta página es solo para diagnóstico. <strong>Elimínala después de probar</strong> 
                (<code>api/test_correo.php</code>).
            </p>
        </div>
    </div>
</body>
</html>
