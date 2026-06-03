<?php
// El paciente llega aquí desde el link del correo
require_once __DIR__ . '/../modelo/Cita.php';

$token  = trim($_GET['token'] ?? '');
$accion = trim($_GET['accion'] ?? '');

if (!$token || !in_array($accion, ['confirmada','cancelada'])) {
    die('Enlace no válido.');
}

$citaModel = new Cita();
$ok = $citaModel->actualizarEstadoPorToken($token, $accion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cita <?= $accion ?> — SIHC</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'IBM Plex Sans',sans-serif; background:#f0f4f8; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
        .caja { background:#fff; border-radius:16px; padding:48px 40px; max-width:440px; width:100%; text-align:center; box-shadow:0 4px 20px rgba(0,0,0,.08); }
        .icono { font-size:56px; margin-bottom:16px; }
        h2 { font-size:22px; margin:0 0 10px; }
        p  { color:#64748b; font-size:14px; line-height:1.6; }
    </style>
</head>
<body>
<div class="caja">
    <?php if (!$ok): ?>
        <div class="icono">Error</div>
        <h2>Enlace no válido</h2>
        <p>Este enlace ya fue usado o no existe. Si necesitas cambiar tu cita, contacta directamente con tu médico.</p>
    <?php elseif ($accion === 'confirmada'): ?>
        <div class="icono">Confirmada</div>
        <h2>¡Cita confirmada!</h2>
        <p>Tu asistencia ha sido registrada. Te esperamos en la fecha y hora indicadas. Si algo cambia, contacta a tu médico.</p>
    <?php else: ?>
        <div class="icono">Cancelada</div>
        <h2>Cita cancelada</h2>
        <p>Tu cita ha sido cancelada correctamente. Si deseas reagendar, comunícate con tu médico.</p>
    <?php endif; ?>
</div>
</body>
</html>
