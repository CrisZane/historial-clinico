<?php
$titulo_pagina = 'Panel Secretaria';
require_once __DIR__ . '/../../includes/auth.php';
requiereRol('secretaria');
require_once __DIR__ . '/../../modelo/Paciente.php';
require_once __DIR__ . '/../../modelo/Cita.php';
require_once __DIR__ . '/../../modelo/Usuario.php';

$medicoId  = $_SESSION['medico_asignado_id'];
$secId     = $_SESSION['usuario_id'];

if (!$medicoId) {
    die('<div style="padding:40px;text-align:center;color:#ef4444;font-family:sans-serif;">
         <h2>Sin médico asignado</h2>
         <p>Tu cuenta no tiene un médico asignado. Contacta al administrador.</p></div>');
}

$usuModel  = new Usuario();
$pacModel  = new Paciente();
$citaModel = new Cita();

$medico         = $usuModel->obtenerPorId($medicoId);
$totalPacientes = $pacModel->totalPorMedico($medicoId);
$citasHoy       = $citaModel->obtenerPorMedico($medicoId, true);
$todasCitas     = $citaModel->obtenerPorMedico($medicoId, false);
$todosPacientes = $pacModel->obtenerPorMedico($medicoId);

$flash_ok  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php if ($flash_ok): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($flash_ok) ?></div>
<?php endif; ?>

<!-- Tarjeta del doctor asignado -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="display:flex;align-items:center;gap:16px;padding:18px 20px;">
        <div class="avatar-circle" style="width:48px;height:48px;font-size:17px;">
            <?= strtoupper(substr($medico['nombre'],0,1).substr($medico['apellido_paterno'],0,1)) ?>
        </div>
        <div>
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;">Doctor asignado</div>
            <div style="font-weight:700;font-size:16px;"><?= htmlspecialchars(Usuario::nombreCompleto($medico)) ?></div>
            <div style="font-size:13px;color:var(--text-muted);"><?= htmlspecialchars($medico['especialidad'] ?? 'Médico General') ?></div>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue"><i class="fa-solid fa-users"></i></div>
        <div><div class="stat-value"><?= $totalPacientes ?></div><div class="stat-label">Pacientes del doctor</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-green"><i class="fa-regular fa-calendar-check"></i></div>
        <div><div class="stat-value"><?= count($citasHoy) ?></div><div class="stat-label">Citas hoy</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-warning"><i class="fa-solid fa-clock"></i></div>
        <div>
            <?php $pendientes = array_filter($todasCitas, fn($c) => $c['estado'] === 'pendiente'); ?>
            <div class="stat-value"><?= count($pendientes) ?></div>
            <div class="stat-label">Citas pendientes confirmación</div>
        </div>
    </div>
</div>

<div class="layout-two-col mt-1">

    <!-- Citas del día -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-regular fa-calendar"></i> Citas de hoy</span>
            <a href="../citas.php" class="btn btn-sm btn-primary">Gestionar citas</a>
        </div>
        <div class="card-body" style="padding:0;">
            <?php if (empty($citasHoy)): ?>
            <div class="empty-state">
                <i class="fa-regular fa-calendar-xmark"></i>
                <p>Sin citas para hoy</p>
                <a href="../citas.php" class="btn btn-primary btn-sm" style="margin-top:8px;">Agendar cita →</a>
            </div>
            <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Paciente</th><th>Hora</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($citasHoy as $c): ?>
                <?php $badges = ['pendiente'=>'badge-yellow','confirmada'=>'badge-green','cancelada'=>'badge-red','completada'=>'badge-blue']; ?>
                <tr>
                    <td><?= htmlspecialchars($c['pac_nombre'] . ' ' . $c['pac_ap']) ?></td>
                    <td><?= substr($c['hora'], 0, 5) ?></td>
                    <td><span class="badge <?= $badges[$c['estado']] ?? 'badge-gray' ?>"><?= ucfirst($c['estado']) ?></span></td>
                    <td style="display:flex;gap:4px;">
                        <?php if ($c['estado'] === 'pendiente'): ?>
                        <a href="../../controlador/ActualizarCita.php?id=<?= $c['id'] ?>&estado=confirmada" class="btn btn-sm btn-success" title="Confirmar"><i class="fa-solid fa-check"></i></a>
                        <a href="../../controlador/ActualizarCita.php?id=<?= $c['id'] ?>&estado=cancelada" class="btn btn-sm btn-danger" data-confirm="¿Cancelar esta cita?" title="Cancelar"><i class="fa-solid fa-xmark"></i></a>
                        <?php endif; ?>
                        <a href="../paciente.php?id=<?= $c['paciente_id'] ?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-eye"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pacientes del doctor -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-users"></i> Pacientes del doctor</span>
            <a href="../pacientes.php" class="btn btn-sm btn-primary">Ver todos</a>
        </div>
        <div class="card-body" style="padding:0;">
            <?php if (empty($todosPacientes)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-user-slash"></i><p>Sin pacientes aún</p>
                <a href="../nuevo_paciente.php" class="btn btn-primary btn-sm" style="margin-top:8px;">Registrar paciente →</a>
            </div>
            <?php else: ?>
            <div style="padding:10px 14px;border-bottom:1px solid var(--border);">
                <input type="text" id="buscar-pac-sec" placeholder="Buscar paciente..." class="inline-search" style="width:100%;">
            </div>
            <div style="max-height:300px;overflow-y:auto;">
            <table class="data-table" id="tabla-sec-pac">
                <thead><tr><th>Expediente</th><th>Nombre</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($todosPacientes as $p): ?>
                <tr>
                    <td><span class="badge badge-blue"><?= $p['numero_expediente'] ?></span></td>
                    <td><?= htmlspecialchars($p['nombre'] . ' ' . $p['apellido_paterno']) ?></td>
                    <td>
                        <a href="../paciente.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-secondary">Ver</a>
                        <a href="../citas.php?paciente_id=<?= $p['id'] ?>" class="btn btn-sm btn-primary" title="Nueva cita"><i class="fa-regular fa-calendar-plus"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Acciones rápidas secretaria -->
<div class="card" style="margin-top:20px;">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-bolt"></i> Acciones rápidas</span></div>
    <div class="card-body">
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a href="../nuevo_paciente.php"  class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Registrar paciente</a>
            <a href="../citas.php"           class="btn btn-secondary"><i class="fa-regular fa-calendar-plus"></i> Gestionar citas</a>
            <a href="../pacientes.php"       class="btn btn-secondary"><i class="fa-solid fa-users"></i> Ver pacientes</a>
        </div>
    </div>
</div>

<script>
document.getElementById('buscar-pac-sec')?.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tabla-sec-pac tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
