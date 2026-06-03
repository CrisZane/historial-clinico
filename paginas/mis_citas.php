<?php
$titulo_pagina = 'Mis citas';
require_once __DIR__ . '/../includes/auth.php';
requiereRol('paciente');
require_once __DIR__ . '/../modelo/Cita.php';
require_once __DIR__ . '/../modelo/conexion.php';

$db   = Conexion::getInstance()->getConexion();
$stmt = $db->prepare("SELECT id FROM pacientes WHERE usuario_id=?");
$stmt->execute([$_SESSION['usuario_id']]);
$row  = $stmt->fetch();

$citas = [];
if ($row) {
    $citaModel = new Cita();
    $citas     = $citaModel->obtenerPorPaciente($row['id']);
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-regular fa-calendar"></i> Todas mis citas</span></div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($citas)): ?>
        <div class="empty-state"><i class="fa-regular fa-calendar-xmark"></i><p>No tienes citas registradas</p></div>
        <?php else: ?>
        <?php foreach ($citas as $c):
            $pasada = strtotime($c['fecha']) < strtotime('today');
            $badges = ['pendiente'=>'badge-yellow','confirmada'=>'badge-green','cancelada'=>'badge-red','completada'=>'badge-blue'];
        ?>
        <div class="cita-item <?= $pasada ? 'cita-pasada' : '' ?>">
            <div class="cita-fecha">
                <span class="cita-dia"><?= date('d', strtotime($c['fecha'])) ?></span>
                <span class="cita-mes"><?= strtoupper(date('M', strtotime($c['fecha']))) ?></span>
            </div>
            <div class="cita-info">
                <div class="cita-hora"><i class="fa-regular fa-clock"></i> <?= substr($c['hora'],0,5) ?></div>
                <div class="cita-doc" style="font-weight:600;">Dr. <?= htmlspecialchars($c['doc_nombre'].' '.$c['doc_ap']) ?></div>
                <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($c['especialidad'] ?? '') ?></div>
                <?php if ($c['nombre_clinica']): ?>
                <div class="cita-lugar"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($c['nombre_clinica']) ?><?= $c['numero_consultorio'] ? ' — Cons. '.$c['numero_consultorio'] : '' ?></div>
                <?php endif; ?>
                <?php if ($c['motivo']): ?>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;"><i class="fa-solid fa-clipboard"></i> <?= htmlspecialchars($c['motivo']) ?></div>
                <?php endif; ?>
            </div>
            <div class="cita-estado">
                <span class="badge <?= $badges[$c['estado']] ?? 'badge-gray' ?>"><?= ucfirst($c['estado']) ?></span>
                <?php if ($c['estado'] === 'pendiente' && !$pasada): ?>
                <div style="margin-top:8px;display:flex;flex-direction:column;gap:4px;">
                    <a href="../controlador/ConfirmarCita.php?token=<?= $c['token_confirmacion'] ?>&accion=confirmada" class="btn btn-sm btn-success">Confirmar</a>
                    <a href="../controlador/ConfirmarCita.php?token=<?= $c['token_confirmacion'] ?>&accion=cancelada"  class="btn btn-sm btn-danger">Cancelar</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
