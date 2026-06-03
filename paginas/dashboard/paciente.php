<?php
$titulo_pagina = 'Mi espacio';
require_once __DIR__ . '/../../includes/auth.php';
requiereRol('paciente');
require_once __DIR__ . '/../../modelo/Paciente.php';
require_once __DIR__ . '/../../modelo/Cita.php';
require_once __DIR__ . '/../../modelo/conexion.php';

$usuarioId = $_SESSION['usuario_id'];
$db = Conexion::getInstance()->getConexion();

// Obtener el expediente del paciente vinculado a esta cuenta
$stmt = $db->prepare("SELECT * FROM pacientes WHERE usuario_id = ?");
$stmt->execute([$usuarioId]);
$paciente = $stmt->fetch();

$proximas = [];
$doctor   = null;

if ($paciente) {
    $citaModel = new Cita();
    $proximas  = $citaModel->proximasPorPaciente($paciente['id']);

    // Datos del doctor actual
    if ($paciente['medico_id']) {
        $stmt2 = $db->prepare("SELECT nombre, apellido_paterno, especialidad, numero_consultorio, nombre_clinica, direccion_clinica, email, telefono FROM usuarios WHERE id=?");
        $stmt2->execute([$paciente['medico_id']]);
        $doctor = $stmt2->fetch();
    }
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php if (!$paciente): ?>
<div class="alert alert-info"><i class="fa-solid fa-circle-info"></i> Tu cuenta aún no está vinculada a un expediente. Contacta a tu médico o al administrador.</div>
<?php else: ?>

<!-- Saludo -->
<div class="paciente-header" style="margin-bottom:24px;">
    <div style="display:flex;align-items:center;gap:16px;">
        <div class="paciente-avatar-lg"><?= strtoupper(substr($paciente['nombre'], 0, 1) . substr($paciente['apellido_paterno'], 0, 1)) ?></div>
        <div>
            <div class="paciente-nombre">Hola, <?= htmlspecialchars($paciente['nombre']) ?></div>
            <div class="paciente-expediente">Expediente <?= $paciente['numero_expediente'] ?></div>
        </div>
    </div>
</div>

<div class="layout-two-col">

    <!-- Próximas citas -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-regular fa-calendar"></i> Mis próximas citas</span>
            <a href="../mis_citas.php" class="btn btn-sm btn-primary">Ver todas</a>
        </div>
        <div class="card-body" style="padding:0;">
            <?php if (empty($proximas)): ?>
            <div class="empty-state"><i class="fa-regular fa-calendar-xmark"></i><p>Sin citas próximas</p></div>
            <?php else: ?>
            <?php foreach ($proximas as $c): ?>
            <div class="cita-item">
                <div class="cita-fecha">
                    <span class="cita-dia"><?= date('d', strtotime($c['fecha'])) ?></span>
                    <span class="cita-mes"><?= strtoupper(date('M', strtotime($c['fecha']))) ?></span>
                </div>
                <div class="cita-info">
                    <div class="cita-hora"><i class="fa-regular fa-clock"></i> <?= substr($c['hora'],0,5) ?></div>
                    <div class="cita-doc">Dr. <?= htmlspecialchars($c['doc_nombre'] . ' ' . $c['doc_ap']) ?></div>
                    <?php if ($c['nombre_clinica']): ?>
                    <div class="cita-lugar"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($c['nombre_clinica']) ?> — Consultorio <?= htmlspecialchars($c['numero_consultorio'] ?? '') ?></div>
                    <?php endif; ?>
                </div>
                <div class="cita-estado">
                    <?php if ($c['estado'] === 'pendiente'): ?>
                    <a href="../confirmar_cita.php?token=<?= $c['token_confirmacion'] ?>&accion=confirmada" class="btn btn-sm btn-success">Confirmar</a>
                    <a href="../confirmar_cita.php?token=<?= $c['token_confirmacion'] ?>&accion=cancelada" class="btn btn-sm btn-danger" style="margin-top:4px;">Cancelar</a>
                    <?php else: ?>
                    <?php $badges = ['confirmada'=>'badge-green','cancelada'=>'badge-red','completada'=>'badge-blue']; ?>
                    <span class="badge <?= $badges[$c['estado']] ?? 'badge-gray' ?>"><?= ucfirst($c['estado']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Info del doctor -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-user-doctor"></i> Mi médico</span></div>
        <div class="card-body">
            <?php if (!$doctor): ?>
            <div class="empty-state"><i class="fa-solid fa-user-doctor"></i><p>Sin médico asignado</p></div>
            <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <div style="display:flex;align-items:center;gap:14px;">
                    <div class="avatar-circle" style="width:56px;height:56px;font-size:20px;">
                        <?= strtoupper(substr($doctor['nombre'],0,1) . substr($doctor['apellido_paterno'],0,1)) ?>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:16px;">Dr. <?= htmlspecialchars($doctor['nombre'] . ' ' . $doctor['apellido_paterno']) ?></div>
                        <div style="color:var(--text-muted);font-size:13px;"><?= htmlspecialchars($doctor['especialidad'] ?? 'Médico General') ?></div>
                    </div>
                </div>
                <?php if ($doctor['nombre_clinica']): ?>
                <div class="info-fila"><i class="fa-solid fa-hospital"></i> <?= htmlspecialchars($doctor['nombre_clinica']) ?></div>
                <?php endif; ?>
                <?php if ($doctor['numero_consultorio']): ?>
                <div class="info-fila"><i class="fa-solid fa-door-open"></i> Consultorio <?= htmlspecialchars($doctor['numero_consultorio']) ?></div>
                <?php endif; ?>
                <?php if ($doctor['direccion_clinica']): ?>
                <div class="info-fila"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($doctor['direccion_clinica']) ?></div>
                <?php endif; ?>
                <?php if ($doctor['telefono']): ?>
                <div class="info-fila"><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($doctor['telefono']) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
