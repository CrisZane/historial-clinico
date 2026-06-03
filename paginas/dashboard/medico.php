<?php
$titulo_pagina = 'Inicio';
require_once __DIR__ . '/../../includes/auth.php';
requiereRol('medico','enfermera','recepcionista','laboratorista');
require_once __DIR__ . '/../../modelo/Paciente.php';
require_once __DIR__ . '/../../modelo/Cita.php';
require_once __DIR__ . '/../../modelo/Historial.php';

$medicoId        = $_SESSION['usuario_id'];
$pacModel        = new Paciente();
$citaModel       = new Cita();

$citasHoy        = $citaModel->obtenerPorMedico($medicoId, true);
$todosPacientes  = $pacModel->obtenerPorMedico($medicoId);

$totalHistoriales = 0;
$db = Conexion::getInstance()->getConexion();
foreach (Historial::$tipos as $tipoData) {
    try {
        $stmtH = $db->prepare("SELECT COUNT(*) FROM " . $tipoData['tabla'] . " WHERE medico_id=?");
        $stmtH->execute([$medicoId]);
        $totalHistoriales += (int)$stmtH->fetchColumn();
    } catch (Exception $e) {}
}
$totalPacientes = count($todosPacientes);
$citasCount = count($citasHoy);
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<!-- Tarjetas de Resumen Estadístico -->
<!-- Banner de Bienvenida y Resumen -->
<div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:28px 32px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 1px 3px rgba(0,0,0,0.05);flex-wrap:wrap;gap:20px;">
    <div>
        <h2 style="margin:0;font-size:24px;font-weight:800;color:#0f172a;letter-spacing:-0.5px;">Bienvenido al sistema, Dr. <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></h2>
        <p style="margin:6px 0 0;color:#64748b;font-size:14px;">Aquí tienes el panorama general de tu consultorio al día de hoy.</p>
    </div>
    <div style="display:flex;gap:32px;flex-wrap:wrap;">
        <div style="text-align:right;padding-left:32px;border-left:1px solid #e2e8f0;">
            <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Citas de Hoy</div>
            <div style="font-size:28px;font-weight:800;color:#059669;line-height:1;"><?= $citasCount ?></div>
        </div>
        <div style="text-align:right;padding-left:32px;border-left:1px solid #e2e8f0;">
            <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Pacientes en Sistema</div>
            <div style="font-size:28px;font-weight:800;color:#2563eb;line-height:1;"><?= $totalPacientes ?></div>
        </div>
        <div style="text-align:right;padding-left:32px;border-left:1px solid #e2e8f0;">
            <div style="font-size:12px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Documentos Clínicos</div>
            <div style="font-size:28px;font-weight:800;color:#7c3aed;line-height:1;"><?= $totalHistoriales ?></div>
        </div>
    </div>
</div>
<div class="layout-two-col mt-1">

    <!-- Citas del día -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-regular fa-calendar"></i> Citas de hoy</span>
            <a href="../citas.php" class="btn btn-sm btn-primary">Ver todas</a>
        </div>
        <div class="card-body" style="padding:0;">
            <?php if (empty($citasHoy)): ?>
            <div class="empty-state">
                <i class="fa-regular fa-calendar-xmark"></i>
                <p>Sin citas para hoy</p>
                <a href="../citas.php?nueva=1" class="btn btn-primary btn-sm" style="margin-top:8px;">Agendar cita →</a>
            </div>
            <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Paciente</th><th>Hora</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($citasHoy as $c): ?>
                <?php
                $badges = ['pendiente'=>'badge-yellow','confirmada'=>'badge-green','cancelada'=>'badge-red','completada'=>'badge-blue'];
                $b = $badges[$c['estado']] ?? 'badge-gray';
                ?>
                <tr>
                    <td><?= htmlspecialchars($c['pac_nombre'] . ' ' . $c['pac_ap']) ?></td>
                    <td><?= substr($c['hora'], 0, 5) ?></td>
                    <td><span class="badge <?= $b ?>"><?= ucfirst($c['estado']) ?></span></td>
                    <td><a href="../paciente.php?id=<?= $c['paciente_id'] ?>" class="btn btn-sm btn-secondary">Ver</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- TODOS mis pacientes (no solo recientes) -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-users"></i> Todos mis pacientes</span>
            <a href="../pacientes.php" class="btn btn-sm btn-primary">Gestionar</a>
        </div>
        <div class="card-body" style="padding:0;">
            <?php if (empty($todosPacientes)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-user-slash"></i>
                <p>Sin pacientes aún</p>
                <a href="../nuevo_paciente.php" class="btn btn-primary btn-sm" style="margin-top:8px;">Registrar paciente →</a>
            </div>
            <?php else: ?>
            <!-- Buscador inline -->
            <div style="padding:10px 14px;border-bottom:1px solid var(--border);">
                <input type="text" id="buscar-pac" placeholder="Buscar paciente..." class="inline-search" style="width:100%;">
            </div>
            <div style="max-height:320px;overflow-y:auto;">
            <table class="data-table" id="tabla-pacientes">
                <thead><tr><th>Expediente</th><th>Nombre</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($todosPacientes as $p): ?>
                <tr>
                    <td><span class="badge badge-blue"><?= $p['numero_expediente'] ?></span></td>
                    <td><?= htmlspecialchars($p['nombre'] . ' ' . $p['apellido_paterno'] . (!empty($p['apellido_materno']) ? ' ' . $p['apellido_materno'] : '')) ?></td>
                    <td>
                        <a href="../paciente.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-secondary">Expediente</a>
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



<script>
// Buscador en tabla de pacientes
document.getElementById('buscar-pac')?.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tabla-pacientes tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
