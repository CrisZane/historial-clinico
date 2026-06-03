<?php
$titulo_pagina = 'Citas';
require_once __DIR__ . '/../includes/auth.php';
requiereRol('medico','enfermera','recepcionista','admin','admin_supremo','secretaria');
require_once __DIR__ . '/../modelo/Cita.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Usuario.php';

$citaModel = new Cita();
$pacModel  = new Paciente();

// Secretaria gestiona citas del médico asignado; el resto usa su propio ID
$esSecretaria = tieneRol('secretaria');
$medicoId     = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
$esAdmin      = tieneRol('admin','admin_supremo');

$citas     = $citaModel->obtenerPorMedico($medicoId);
$pacientes = $pacModel->obtenerPorMedico($medicoId);

// Preseleccionar paciente si viene de otro lado
$pacientePresel = (int)($_GET['paciente_id'] ?? $_GET['paciente'] ?? 0);
$pacienteBloqueado = false;
$pacienteInfoCita = null;
if ($pacientePresel > 0) {
    $pacienteInfoCita = $pacModel->obtenerPorId($pacientePresel);
    if ($pacienteInfoCita) $pacienteBloqueado = true;
}

// Flash messages
$flash_ok  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
$msg       = $_GET['msg'] ?? '';
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if ($pacienteBloqueado):
    $paciente = $pacienteInfoCita;
    $edad = (new DateTime($paciente['fecha_nacimiento']))->diff(new DateTime())->y;
    $paciente_id = $pacientePresel;
    include __DIR__ . '/../includes/paciente_contexto.php';
endif; ?>

<?php if ($flash_ok || $msg === 'ok'): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i>
    <?= $flash_ok ?: 'Cita guardada correctamente.' ?>
</div>
<?php endif; ?>

<?php if ($esSecretaria): ?>
<?php
// Mostrar info del doctor cuya agenda se está gestionando
require_once __DIR__ . '/../modelo/conexion.php';
$db    = \Conexion::getInstance()->getConexion();
$stmtM = $db->prepare("SELECT nombre, apellido_paterno, apellido_materno, especialidad FROM usuarios WHERE id=?");
$stmtM->execute([$medicoId]);
$doctorInfo = $stmtM->fetch();
?>
<div class="alert alert-doctor-info">
    <i class="fa-solid fa-user-doctor" style="color:#1a56db;"></i>
    Gestionando agenda de: <strong><?= htmlspecialchars(Usuario::nombreCompleto($doctorInfo)) ?></strong>
    — <?= htmlspecialchars($doctorInfo['especialidad'] ?? 'Médico General') ?>
</div>
<?php endif; ?>

<!-- Formulario nueva cita -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title"><i class="fa-regular fa-calendar-plus"></i> Agendar nueva cita</span>
    </div>
    <div class="card-body">
        <form action="../controlador/GuardarCita.php" method="POST">
            <?php if ($esSecretaria): ?>
            <input type="hidden" name="medico_override_id" value="<?= $medicoId ?>">
            <?php endif; ?>
            <div class="form-grid form-grid-3">
                    <?php if ($pacienteBloqueado): ?>
                        <input type="hidden" name="paciente_id" value="<?= $pacientePresel ?>">
                        <div class="form-group">
                            <label>Paciente</label>
                            <input type="text" disabled value="<?= htmlspecialchars($pacienteInfoCita['nombre'].' '.$pacienteInfoCita['apellido_paterno'].' '.($pacienteInfoCita['apellido_materno']??'')) ?> — Exp. <?= htmlspecialchars($pacienteInfoCita['numero_expediente']) ?>">
                        </div>
                    <?php else: ?>
                        <div class="form-group">
                            <label>Paciente <span class="required">*</span></label>
                            <select name="paciente_id" required>
                                <option value="">Seleccionar paciente...</option>
                                <?php foreach ($pacientes as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= $p['id'] === $pacientePresel ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre'].' '.$p['apellido_paterno'].' '.($p['apellido_materno']??'')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                <div class="form-group">
                    <label>Fecha <span class="required">*</span></label>
                    <input type="date" name="fecha" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Hora <span class="required">*</span></label>
                    <input type="time" name="hora" required>
                </div>
                <div class="form-group">
                    <label>Motivo</label>
                    <input type="text" name="motivo" placeholder="Ej: Consulta general, seguimiento...">
                </div>
                <div class="form-group">
                    <label>Consultorio</label>
                    <input type="text" name="consultorio" placeholder="Ej: 12-B">
                </div>
                <div class="form-group">
                    <label>Notas para el paciente</label>
                    <input type="text" name="notas_doctor" placeholder="Instrucciones previas, etc.">
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:8px;">
                <i class="fa-regular fa-calendar-check"></i> Guardar cita
            </button>
        </form>
    </div>
</div>

<!-- Filtros de la lista -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-regular fa-calendar"></i> Citas (<?= count($citas) ?>)</span>
        <div style="display:flex;gap:8px;align-items:center;">
            <select id="filtro-estado" onchange="filtrarCitas()" style="font-size:13px;padding:5px 10px;border:1px solid var(--border);border-radius:6px;background:var(--input-bg,#fff);">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendientes</option>
                <option value="confirmada">Confirmadas</option>
                <option value="cancelada">Canceladas</option>
                <option value="completada">Completadas</option>
            </select>
            <input type="text" id="filtro-buscar" placeholder="Buscar paciente..." onkeyup="filtrarCitas()"
                   style="font-size:13px;padding:5px 10px;border:1px solid var(--border);border-radius:6px;width:180px;background:var(--input-bg,#fff);">
        </div>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($citas)): ?>
        <div class="empty-state">
            <i class="fa-regular fa-calendar-xmark"></i>
            <p>Sin citas agendadas</p>
            <span style="font-size:13px;color:var(--text-muted);">Usa el formulario de arriba para agendar la primera cita</span>
        </div>
        <?php else: ?>
        <table class="data-table" id="tabla-citas">
            <thead>
                <tr>
                    <th>Fecha</th><th>Hora</th><th>Paciente</th>
                    <th>Motivo</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($citas as $c): ?>
            <?php $badges = ['pendiente'=>'badge-yellow','confirmada'=>'badge-green','cancelada'=>'badge-red','completada'=>'badge-blue']; ?>
            <tr data-estado="<?= $c['estado'] ?>" data-nombre="<?= strtolower($c['pac_nombre'].' '.$c['pac_ap']) ?>">
                <td><?= date('d/m/Y', strtotime($c['fecha'])) ?></td>
                <td><?= substr($c['hora'],0,5) ?></td>
                <td><?= htmlspecialchars($c['pac_nombre'].' '.$c['pac_ap']) ?></td>
                <td><?= htmlspecialchars($c['motivo'] ?? '—') ?></td>
                <td><span class="badge <?= $badges[$c['estado']] ?? 'badge-gray' ?>"><?= ucfirst($c['estado']) ?></span></td>
                <td style="display:flex;gap:5px;flex-wrap:wrap;align-items:center;">
                    <?php if ($c['estado'] === 'pendiente'): ?>
                    <a href="../controlador/ActualizarCita.php?id=<?= $c['id'] ?>&estado=confirmada"
                       class="btn btn-sm btn-success" title="Confirmar"
                       data-confirm="¿Confirmar la cita de <?= htmlspecialchars($c['pac_nombre']) ?>?">
                        <i class="fa-solid fa-check"></i>
                    </a>
                    <?php endif; ?>
                    <?php if ($c['estado'] !== 'completada' && $c['estado'] !== 'cancelada'): ?>
                    <a href="../controlador/ActualizarCita.php?id=<?= $c['id'] ?>&estado=completada"
                       class="btn btn-sm btn-secondary" title="Marcar completada"
                       data-confirm="¿Marcar como completada la cita de <?= htmlspecialchars($c['pac_nombre']) ?>?">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </a>
                    <a href="../controlador/ActualizarCita.php?id=<?= $c['id'] ?>&estado=cancelada"
                       class="btn btn-sm btn-danger" title="Cancelar"
                       data-confirm="¿Cancelar la cita de <?= htmlspecialchars($c['pac_nombre']) ?>?">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                    <?php endif; ?>
                    <a href="paciente.php?id=<?= $c['paciente_id'] ?>" class="btn btn-sm btn-secondary" title="Ver expediente">
                        <i class="fa-solid fa-eye"></i>
                    </a>
                    <?php if (!empty($c['pac_email'])): ?>
                    <button class="btn btn-sm btn-secondary" title="Enviar recordatorio a <?= htmlspecialchars($c['pac_email']) ?>"
                            onclick="enviarCorreoConFeedback(<?= $c['paciente_id'] ?>, <?= $c['id'] ?>, '<?= htmlspecialchars($c['pac_email']) ?>', this)">
                        <i class="fa-solid fa-envelope"></i>
                    </button>
                    <?php endif; ?>
                </td>
                <?php if (!empty($c['pac_email'])): ?>
                </tr>
                <tr id="fila-correo-<?= $c['id'] ?>" style="display:none;">
                    <td colspan="6" style="padding:6px 16px 10px;background:#f7f9ff;border-bottom:1px solid var(--border);">
                        <div id="correo-estado-<?= $c['id'] ?>" style="font-size:12.5px;color:var(--text-muted);">
                            <i class="fa-solid fa-envelope" style="color:var(--primary);"></i>
                            Correo del paciente: <strong><?= htmlspecialchars($c['pac_email']) ?></strong>
                        </div>
                    </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
function filtrarCitas() {
    const estado  = document.getElementById('filtro-estado').value.toLowerCase();
    const buscar  = document.getElementById('filtro-buscar').value.toLowerCase();
    document.querySelectorAll('#tabla-citas tbody tr[data-estado]').forEach(row => {
        const matchEstado = !estado  || row.dataset.estado  === estado;
        const matchNombre = !buscar  || row.dataset.nombre.includes(buscar);
        row.style.display = (matchEstado && matchNombre) ? '' : 'none';
    });
}

function enviarCorreoConFeedback(pacienteId, citaId, email, btn) {
    var filaCorreo = document.getElementById('fila-correo-' + citaId);
    var estado     = document.getElementById('correo-estado-' + citaId);

    if (filaCorreo) filaCorreo.style.display = '';
    if (estado) estado.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="color:var(--primary);"></i> Enviando a <strong>' + email + '</strong>...';

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

    fetch('../api/correo.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ tipo: 'cita', paciente_id: pacienteId, cita_id: citaId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        btn.disabled = false;
        if (data.enviado) {
            btn.innerHTML = '<i class="fa-solid fa-check"></i>';
            btn.className = 'btn btn-sm btn-success';
            if (estado) estado.innerHTML = '<i class="fa-solid fa-check-circle" style="color:var(--success);"></i> Correo enviado correctamente a <strong>' + email + '</strong>';
        } else {
            btn.innerHTML = '<i class="fa-solid fa-envelope"></i>';
            if (estado) estado.innerHTML = '<i class="fa-solid fa-circle-xmark" style="color:var(--danger);"></i> No se pudo enviar. El servidor necesita configuración SMTP. Correo destino: <strong>' + email + '</strong>';
        }
    })
    .catch(function() {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-envelope"></i>';
        if (estado) estado.innerHTML = '<i class="fa-solid fa-circle-xmark" style="color:var(--danger);"></i> Error de conexión. Correo: <strong>' + email + '</strong>';
    });
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
