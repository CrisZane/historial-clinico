<?php
$titulo_pagina = 'Médicos del sistema';
require_once __DIR__ . '/../../includes/auth.php';
requiereRol('admin','admin_supremo');
require_once __DIR__ . '/../../modelo/Usuario.php';
require_once __DIR__ . '/../../modelo/Paciente.php';

$usuModel = new Usuario();
$pacModel = new Paciente();

$medicos    = $usuModel->obtenerMedicos();
$pendientes = $usuModel->obtenerPendientes();

$busqueda = trim($_GET['q'] ?? '');
if ($busqueda) {
    $medicos = array_filter($medicos, function($m) use ($busqueda) {
        $hay = strtolower($m['nombre'].' '.$m['apellido_paterno'].' '.($m['especialidad']??'').' '.$m['email']);
        return strpos($hay, strtolower($busqueda)) !== false;
    });
}

// Médico a visualizar en modal
$ver_id  = (int)($_GET['ver'] ?? 0);
$ver_med = $ver_id ? $usuModel->obtenerPorId($ver_id) : null;
// Pacientes del médico visualizado
$ver_pacs = [];
if ($ver_med) {
    $ver_pacs = $pacModel->obtenerPorMedico($ver_med['id']);
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php if (!empty($pendientes)): ?>
<div class="card mb-5 card-accent-warning">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-user-clock" style="color:var(--primary);"></i> Cuentas pendientes de aprobación (<?= count($pendientes) ?>)</span>
    </div>
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Cédula</th><th>Fecha</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($pendientes as $u): ?>
            <tr>
                <td><?= htmlspecialchars(Usuario::nombreCompleto($u)) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= ucfirst(str_replace('_',' ',$u['rol'])) ?></td>
                <td><?= htmlspecialchars($u['cedula_profesional'] ?? '—') ?></td>
                <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                <td style="display:flex;gap:6px;">
                    <a href="../../controlador/AprobarUsuario.php?id=<?= $u['id'] ?>&accion=aprobar&redirect=medicos"
                       class="btn btn-sm btn-success"
                       data-confirm="¿Aprobar la cuenta de <?= htmlspecialchars(Usuario::nombreCompleto($u)) ?>?">
                        <i class="fa-solid fa-check"></i> Aprobar
                    </a>
                    <a href="medicos.php?ver=<?= $u['id'] ?>" class="btn btn-sm btn-secondary">
                        <i class="fa-solid fa-eye"></i> Ver info
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="flex-between mb-4">
    <form method="GET" class="search-box inline-search" style="max-width:360px;">
        <i class="fa-solid fa-search"></i>
        <input type="text" name="q" placeholder="Buscar por nombre, especialidad o correo..."
               value="<?= htmlspecialchars($busqueda) ?>">
    </form>
    <span style="font-size:13px;color:var(--text-muted);"><?= count($medicos) ?> médico(s) activo(s)</span>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-user-doctor"></i> Personal de salud registrado</span>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($medicos)): ?>
        <div class="empty-state"><i class="fa-solid fa-user-slash"></i><p>No hay médicos registrados</p></div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th><th>Nombre</th><th>Rol</th><th>Especialidad</th>
                    <th>Cédula</th><th>Correo</th><th>Pacientes</th><th>Estado</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($medicos as $m): ?>
            <?php $np = $pacModel->totalPorMedico($m['id']); ?>
            <tr>
                <td><span class="badge badge-gray">#<?= $m['id'] ?></span></td>
                <td>
                    <div style="font-weight:600;"><?= htmlspecialchars(Usuario::nombreCompleto($m)) ?></div>
                    <?php if (!empty($m['nombre_clinica'])): ?>
                    <div style="font-size:11px;color:var(--text-muted);">
                        <?= htmlspecialchars($m['nombre_clinica']) ?>
                        <?= !empty($m['numero_consultorio']) ? ' · Cons. '.$m['numero_consultorio'] : '' ?>
                    </div>
                    <?php endif; ?>
                </td>
                <td><?= ucfirst($m['rol']) ?></td>
                <td><?= htmlspecialchars($m['especialidad'] ?? '—') ?></td>
                <td><?= htmlspecialchars($m['cedula_profesional'] ?? '—') ?></td>
                <td style="font-size:12px;"><?= htmlspecialchars($m['email']) ?></td>
                <td>
                    <span class="badge <?= $np > 0 ? 'badge-blue' : 'badge-gray' ?>">
                        <?= $np ?> paciente<?= $np !== 1 ? 's' : '' ?>
                    </span>
                </td>
                <td>
                    <span class="badge <?= $m['activo'] ? 'badge-green' : 'badge-red' ?>">
                        <?= $m['activo'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </td>
                <td style="display:flex;gap:5px;align-items:center;">
                    <a href="medicos.php?ver=<?= $m['id'] ?>" class="btn btn-sm btn-secondary" title="Ver información">
                        <i class="fa-solid fa-eye"></i> Ver info
                    </a>
                    <div style="position:relative;display:inline-block;" class="dd-wrap">
                        <button class="btn btn-sm btn-danger" onclick="abrirMenu(this)" title="Archivar o eliminar">
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                        <div class="dd-menu" style="display:none;position:absolute;right:0;top:100%;z-index:300;background:#fff;border:1px solid var(--border);border-radius:9px;box-shadow:var(--shadow-lg);min-width:168px;overflow:hidden;margin-top:3px;">
                            <a href="../../controlador/ArchivarUsuario.php?id=<?= $m['id'] ?>&tab=doctores"
                               onclick="return confirm('¿Archivar a <?= htmlspecialchars($m['nombre'].' '.$m['apellido_paterno']) ?>?')"
                               style="display:flex;align-items:center;gap:9px;padding:10px 14px;font-size:13px;color:#1e3a8a;text-decoration:none;font-weight:600;">
                                <i class="fa-solid fa-archive" style="width:14px;"></i> Archivar
                            </a>
                            <a href="../../controlador/EliminarRegistro.php?accion=mover_papelera_usuario&id=<?= $m['id'] ?>&redirect=medicos"
                               onclick="return confirm('¿Mover a papelera a <?= htmlspecialchars($m['nombre'].' '.$m['apellido_paterno']) ?>?\nSe eliminará en 15 días.')"
                               style="display:flex;align-items:center;gap:9px;padding:10px 14px;font-size:13px;color:var(--danger);text-decoration:none;font-weight:600;border-top:1px solid var(--border);">
                                <i class="fa-solid fa-trash" style="width:14px;"></i> Eliminar
                            </a>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- ── Modal: Info completa del médico ── -->
<?php if ($ver_med): ?>
<div id="modal-medico" class="modal-fullscreen">
    <div class="modal-panel" style="max-width:620px;">

        <!-- Cerrar -->
        <button onclick="window.location='medicos.php<?= $busqueda ? '?q='.urlencode($busqueda) : '' ?>'"
                class="modal-close-btn">&times;</button>

        <!-- Encabezado -->
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
            <div class="avatar-circle" style="width:54px;height:54px;font-size:20px;">
                <?= strtoupper(substr($ver_med['nombre'],0,1).substr($ver_med['apellido_paterno'],0,1)) ?>
            </div>
            <div>
                <div style="font-weight:700;font-size:18px;"><?= htmlspecialchars(Usuario::nombreCompleto($ver_med)) ?></div>
                <span class="badge badge-blue"><?= ucfirst($ver_med['rol']) ?></span>
                <span class="badge <?= $ver_med['activo'] ? 'badge-green' : 'badge-red' ?>" style="margin-left:4px;">
                    <?= $ver_med['activo'] ? 'Activo' : 'Inactivo' ?>
                </span>
            </div>
        </div>

        <!-- Información del registro -->
        <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px;">
            Información de registro
        </div>
        <table style="width:100%;border-collapse:collapse;font-size:13.5px;margin-bottom:20px;">
            <?php
            $filas = [
                'Nombre completo'    => Usuario::nombreCompleto($ver_med),
                'Correo electrónico' => $ver_med['email'],
                'Teléfono'           => $ver_med['telefono'] ?? '—',
                'Especialidad'       => $ver_med['especialidad'] ?? '—',
                'Cédula profesional' => $ver_med['cedula_profesional'] ?? '—',
                'Universidad'        => $ver_med['universidad'] ?? '—',
                'Año de titulación'  => $ver_med['anio_titulacion'] ?? '—',
                'Número de licencia' => $ver_med['numero_licencia'] ?? '—',
                'Clínica'            => $ver_med['nombre_clinica'] ?? '—',
                'Consultorio'        => $ver_med['numero_consultorio'] ?? '—',
                'Dirección clínica'  => $ver_med['direccion_clinica'] ?? '—',
                'Fecha de registro'  => $ver_med['created_at'] ? date('d/m/Y H:i', strtotime($ver_med['created_at'])) : '—',
            ];
            foreach ($filas as $label => $valor):
                if ($valor === '—' && in_array($label, ['Universidad','Año de titulación','Número de licencia','Clínica','Consultorio','Dirección clínica'])) continue;
            ?>
            <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:8px 0;color:#64748b;width:44%;font-size:13px;"><?= $label ?></td>
                <td style="padding:8px 0;font-weight:500;"><?= htmlspecialchars((string)$valor) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <!-- Pacientes asignados -->
        <div id="pacientes" style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px;">
            Pacientes asignados (<?= count($ver_pacs) ?>)
        </div>
        <?php if (empty($ver_pacs)): ?>
        <p style="color:#64748b;font-size:13px;">Este médico no tiene pacientes asignados.</p>
        <?php else: ?>
        <div style="max-height:220px;overflow-y:auto;border:1px solid #e5e7eb;border-radius:8px;">
        <table class="data-table">
            <thead><tr><th>Expediente</th><th>Nombre</th><th>Fecha nac.</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($ver_pacs as $p): ?>
            <tr>
                <td><span class="badge badge-blue"><?= htmlspecialchars($p['numero_expediente']) ?></span></td>
                <td><?= htmlspecialchars(trim($p['nombre'].' '.$p['apellido_paterno'].' '.($p['apellido_materno']??''))) ?></td>
                <td><?= !empty($p['fecha_nacimiento']) ? date('d/m/Y', strtotime($p['fecha_nacimiento'])) : '—' ?></td>
                <td><a href="../paciente.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-secondary">Ver</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>

        <!-- Botones -->
        <div style="display:flex;gap:10px;margin-top:20px;">
            <a href="medicos.php<?= $busqueda ? '?q='.urlencode($busqueda) : '' ?>"
               class="btn btn-secondary" style="flex:1;text-align:center;">
                <i class="fa-solid fa-arrow-left"></i> Volver
            </a>
            <?php if (!$ver_med['activo']): ?>
            <a href="../../controlador/AprobarUsuario.php?id=<?= $ver_med['id'] ?>&accion=aprobar&redirect=medicos"
               class="btn btn-success" style="flex:1;text-align:center;"
               data-confirm="¿Aprobar esta cuenta?">
                <i class="fa-solid fa-check"></i> Aprobar cuenta
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
<script>
function abrirMenu(btn) {
    var m = btn.nextElementSibling;
    var abierto = m.style.display === 'block';
    document.querySelectorAll('.dd-menu').forEach(function(x){ x.style.display = 'none'; });
    m.style.display = abierto ? 'none' : 'block';
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.dd-wrap')) {
        document.querySelectorAll('.dd-menu').forEach(function(x){ x.style.display = 'none'; });
    }
});
</script>
