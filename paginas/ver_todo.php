<?php
$titulo_pagina = 'Vista General del Sistema';
require_once __DIR__ . '/../includes/auth.php';
requiereRol('admin', 'admin_supremo');
require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/conexion.php';

$db       = Conexion::getInstance()->getConexion();
$usuModel = new Usuario();
$pacModel = new Paciente();

$medicos = [];
try {
    $stmt = $db->query("
        SELECT u.*,
               (SELECT COUNT(*) FROM pacientes p WHERE p.medico_id = u.id AND (p.archivado IS NULL OR p.archivado=0)) AS total_pacientes
        FROM usuarios u
        WHERE u.rol IN ('medico','enfermera','recepcionista','laboratorista','secretaria')
        AND u.activo = 1
        ORDER BY u.apellido_paterno, u.nombre
    ");
    $medicos = $stmt->fetchAll();
} catch (Exception $e) { $medicos = []; }

$pacientes = [];
try {
    $stmt = $db->query("
        SELECT p.*, u.nombre as medico_nombre, u.apellido_paterno as medico_ap, u.especialidad as medico_esp
        FROM pacientes p
        LEFT JOIN usuarios u ON p.medico_id = u.id
        WHERE (p.archivado IS NULL OR p.archivado=0)
        ORDER BY p.apellido_paterno, p.nombre
    ");
    $pacientes = $stmt->fetchAll();
} catch (Exception $e) { $pacientes = []; }

$admins = [];
try {
    $stmt = $db->query("SELECT * FROM usuarios WHERE rol IN ('admin','admin_supremo') ORDER BY rol DESC, apellido_paterno");
    $admins = $stmt->fetchAll();
} catch (Exception $e) { $admins = []; }

$tab = $_GET['tab'] ?? 'medicos';

$rolesConfig = [
    'medico'        => ['Médico',        '#0052cc'],
    'enfermera'     => ['Enfermera/o',   '#0f766e'],
    'recepcionista' => ['Recepcionista', '#b45309'],
    'laboratorista' => ['Laboratorista', '#5b21b6'],
    'secretaria'    => ['Secretaria',   '#0891b2'],
];

// Construir JSON de usuarios para el modal JS (sin recargar página)
$usuariosJson = [];
foreach (array_merge($medicos, $admins) as $u) {
    $pacs = [];
    if (in_array($u['rol'], ['medico','enfermera','recepcionista','laboratorista'])) {
        try {
            $sp = $db->prepare("SELECT id, nombre, apellido_paterno, numero_expediente FROM pacientes WHERE medico_id=? AND (archivado IS NULL OR archivado=0) LIMIT 20");
            $sp->execute([$u['id']]);
            $pacs = $sp->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) { $pacs = []; }
    }
    $rc = $rolesConfig[$u['rol']] ?? [ucfirst($u['rol']), '#64748b'];
    $esSupremo = $u['rol'] === 'admin_supremo';
    $esAdminRol = in_array($u['rol'], ['admin','admin_supremo']);
    $usuariosJson[$u['id']] = [
        'nombre'    => Usuario::nombreCompleto($u),
        'rol'       => $esAdminRol ? ($esSupremo ? 'Admin Supremo' : 'Administrador') : $rc[0],
        'color'     => $esAdminRol ? ($esSupremo ? '#5b21b6' : '#0052cc') : $rc[1],
        'activo'    => (bool)$u['activo'],
        'email'     => $u['email'] ?? '',
        'telefono'  => $u['telefono'] ?? '',
        'especialidad'    => $u['especialidad'] ?? '',
        'cedula'    => $u['cedula_profesional'] ?? '',
        'clinica'   => $u['nombre_clinica'] ?? '',
        'consultorio' => $u['numero_consultorio'] ?? '',
        'registro'  => !empty($u['created_at']) ? date('d/m/Y', strtotime($u['created_at'])) : '',
        'iniciales' => strtoupper(substr($u['nombre'],0,1).substr($u['apellido_paterno'],0,1)),
        'pacientes' => $pacs,
    ];
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom:20px;">
    <a href="?tab=medicos" style="text-decoration:none;">
        <div class="stat-card" style="cursor:pointer;<?= $tab==='medicos'?'outline:2px solid var(--primary);outline-offset:2px;':'' ?>">
            <div class="stat-icon stat-icon-blue"><i class="fa-solid fa-user-doctor"></i></div>
            <div><div class="stat-value"><?= count($medicos) ?></div><div class="stat-label">Médicos y personal</div></div>
        </div>
    </a>
    <a href="?tab=pacientes" style="text-decoration:none;">
        <div class="stat-card" style="cursor:pointer;<?= $tab==='pacientes'?'outline:2px solid var(--primary);outline-offset:2px;':'' ?>">
            <div class="stat-icon stat-icon-green"><i class="fa-solid fa-users"></i></div>
            <div><div class="stat-value"><?= count($pacientes) ?></div><div class="stat-label">Pacientes registrados</div></div>
        </div>
    </a>
    <a href="?tab=admins" style="text-decoration:none;">
        <div class="stat-card" style="cursor:pointer;<?= $tab==='admins'?'outline:2px solid var(--primary);outline-offset:2px;':'' ?>">
            <div class="stat-icon stat-icon-purple"><i class="fa-solid fa-shield-halved"></i></div>
            <div><div class="stat-value"><?= count($admins) ?></div><div class="stat-label">Administradores</div></div>
        </div>
    </a>
</div>

<!-- Tabs -->
<div class="tab-nav">
    <?php foreach(['medicos'=>'<i class="fa-solid fa-user-doctor"></i> Médicos','pacientes'=>'<i class="fa-solid fa-users"></i> Pacientes','admins'=>'<i class="fa-solid fa-shield-halved"></i> Administradores'] as $k=>$lbl): ?>
    <a href="?tab=<?= $k ?>" class="tab-item<?= $tab===$k?' tab-item-active':'' ?>"><?= $lbl ?></a>
    <?php endforeach; ?>
</div>

<!-- TAB MÉDICOS -->
<?php if ($tab === 'medicos'): ?>
<div class="card card-tab-content">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-user-doctor"></i> Médicos y personal de salud</span>
        <input type="text" id="bus-med" placeholder="Buscar..." oninput="filtrar('med')" class="inline-search" style="width:220px;">
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($medicos)): ?>
        <div class="empty-state"><i class="fa-solid fa-user-slash"></i><p>Sin médicos registrados</p></div>
        <?php else: ?>
        <table class="data-table" id="tbl-med">
            <thead><tr><th>Nombre</th><th>Rol</th><th>Especialidad</th><th>Cédula</th><th>Correo</th><th>Pacientes</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($medicos as $m):
                $rc = $rolesConfig[$m['rol']] ?? [ucfirst($m['rol']), '#64748b']; ?>
            <tr data-texto="<?= strtolower(htmlspecialchars(Usuario::nombreCompleto($m).' '.$m['email'].' '.$m['rol'])) ?>">
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="avatar-circle" style="background:<?= $rc[1] ?>;">
                            <?= strtoupper(substr($m['nombre'],0,1).substr($m['apellido_paterno'],0,1)) ?>
                        </div>
                        <div>
                            <div style="font-weight:600;"><?= htmlspecialchars(Usuario::nombreCompleto($m)) ?></div>
                            <?php if (!empty($m['nombre_clinica'])): ?>
                            <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($m['nombre_clinica']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
                <td><span class="badge" style="background:<?= $rc[1] ?>22;color:<?= $rc[1] ?>;"><?= $rc[0] ?></span></td>
                <td><?= htmlspecialchars($m['especialidad'] ?? '—') ?></td>
                <td><?= htmlspecialchars($m['cedula_profesional'] ?? '—') ?></td>
                <td style="font-size:12px;"><?= htmlspecialchars($m['email']) ?></td>
                <td><span class="badge <?= $m['total_pacientes']>0?'badge-blue':'badge-gray' ?>"><?= $m['total_pacientes'] ?></span></td>
                <td><span class="badge <?= $m['activo']?'badge-green':'badge-red' ?>"><?= $m['activo']?'Activo':'Inactivo' ?></span></td>
                <td>
                    <button class="btn btn-sm btn-secondary" onclick="verUsuario(<?= $m['id'] ?>)">
                        <i class="fa-solid fa-eye"></i> Ver
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- TAB PACIENTES -->
<?php elseif ($tab === 'pacientes'): ?>
<div class="card card-tab-content">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-users"></i> Todos los pacientes</span>
        <input type="text" id="bus-pac" placeholder="Buscar..." oninput="filtrar('pac')" class="inline-search" style="width:220px;">
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($pacientes)): ?>
        <div class="empty-state"><i class="fa-solid fa-user-slash"></i><p>Sin pacientes registrados</p></div>
        <?php else: ?>
        <table class="data-table" id="tbl-pac">
            <thead><tr><th>Expediente</th><th>Nombre completo</th><th>Fecha nac.</th><th>Médico asignado</th><th>Teléfono</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($pacientes as $p): ?>
            <tr data-texto="<?= strtolower(htmlspecialchars($p['nombre'].' '.$p['apellido_paterno'].' '.$p['numero_expediente'])) ?>">
                <td><span class="badge badge-blue"><?= htmlspecialchars($p['numero_expediente']) ?></span></td>
                <td style="font-weight:500;"><?= htmlspecialchars(trim($p['nombre'].' '.$p['apellido_paterno'].' '.($p['apellido_materno']??''))) ?></td>
                <td><?= !empty($p['fecha_nacimiento']) ? date('d/m/Y', strtotime($p['fecha_nacimiento'])) : '—' ?></td>
                <td>
                    <?php if (!empty($p['medico_nombre'])): ?>
                    <div style="font-size:13px;">Dr. <?= htmlspecialchars($p['medico_nombre'].' '.$p['medico_ap']) ?></div>
                    <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($p['medico_esp']??'') ?></div>
                    <?php else: ?>
                    <span style="color:#b45309;font-size:12px;">Sin asignar</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['telefono_celular'] ?? $p['telefono_casa'] ?? '—') ?></td>
                <td><a href="paciente.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-eye"></i> Ver</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- TAB ADMINS -->
<?php elseif ($tab === 'admins'): ?>
<div class="card card-tab-content">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-shield-halved"></i> Administradores del sistema</span>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (empty($admins)): ?>
        <div class="empty-state"><i class="fa-solid fa-shield-halved"></i><p>Sin administradores</p></div>
        <?php else: ?>
        <table class="data-table">
            <thead><tr><th>Nombre</th><th>Rol</th><th>Correo</th><th>Teléfono</th><th>Estado</th><th>Registro</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($admins as $a):
                $esSupremo = $a['rol'] === 'admin_supremo';
                $color = $esSupremo ? '#5b21b6' : '#0052cc';
                $label = $esSupremo ? 'Admin Supremo' : 'Administrador';
            ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="avatar-circle" style="background:<?= $color ?>;">
                            <?= strtoupper(substr($a['nombre'],0,1).substr($a['apellido_paterno'],0,1)) ?>
                        </div>
                        <div style="font-weight:600;"><?= htmlspecialchars(Usuario::nombreCompleto($a)) ?></div>
                    </div>
                </td>
                <td><span class="badge" style="background:<?= $color ?>22;color:<?= $color ?>;"><?= $label ?></span></td>
                <td style="font-size:12px;"><?= htmlspecialchars($a['email']) ?></td>
                <td><?= htmlspecialchars($a['telefono'] ?? '—') ?></td>
                <td><span class="badge <?= $a['activo']?'badge-green':'badge-red' ?>"><?= $a['activo']?'Activo':'Inactivo' ?></span></td>
                <td style="font-size:12px;"><?= !empty($a['created_at']) ? date('d/m/Y', strtotime($a['created_at'])) : '—' ?></td>
                <td>
                    <button class="btn btn-sm btn-secondary" onclick="verUsuario(<?= $a['id'] ?>)">
                        <i class="fa-solid fa-eye"></i> Ver
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Modal JS puro — no recarga la página -->
<div id="modal-ver" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:99999;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(3px);">
    <div style="background:#fff;border-radius:16px;padding:28px;width:100%;max-width:540px;max-height:90vh;overflow-y:auto;position:relative;box-shadow:0 20px 60px rgba(0,0,0,.25);">
        <button onclick="cerrarModal()" style="position:absolute;top:14px;right:14px;background:#f1f5f9;border:none;width:32px;height:32px;border-radius:8px;font-size:18px;cursor:pointer;color:#64748b;display:flex;align-items:center;justify-content:center;">×</button>
        <div id="modal-contenido"></div>
    </div>
</div>

<script>
var USUARIOS = <?= json_encode($usuariosJson, JSON_UNESCAPED_UNICODE) ?>;

function verUsuario(id) {
    var u = USUARIOS[id];
    if (!u) return;

    var html = '';

    // Encabezado
    html += '<div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">';
    html += '<div style="width:52px;height:52px;border-radius:12px;background:' + u.color + ';display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800;color:#fff;flex-shrink:0;">' + u.iniciales + '</div>';
    html += '<div>';
    html += '<div style="font-weight:700;font-size:17px;color:#0d1b2e;">' + u.nombre + '</div>';
    html += '<span style="display:inline-block;padding:2px 10px;border-radius:12px;background:' + u.color + '22;color:' + u.color + ';font-size:12px;font-weight:700;">' + u.rol + '</span>';
    html += '<span style="display:inline-block;margin-left:6px;padding:2px 9px;border-radius:12px;font-size:11px;font-weight:700;background:' + (u.activo ? '#dcfce7' : '#fee2e2') + ';color:' + (u.activo ? '#166534' : '#991b1b') + ';">' + (u.activo ? 'Activo' : 'Inactivo') + '</span>';
    html += '</div></div>';

    // Datos
    html += '<div style="font-size:10.5px;font-weight:800;color:#5a6a82;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Información del registro</div>';
    html += '<table style="width:100%;border-collapse:collapse;font-size:13.5px;margin-bottom:16px;">';

    var campos = [
        ['Correo electrónico', u.email],
        ['Teléfono',           u.telefono],
        ['Especialidad',       u.especialidad],
        ['Cédula profesional', u.cedula],
        ['Clínica',            u.clinica],
        ['Consultorio',        u.consultorio],
        ['Registro',           u.registro],
    ];

    campos.forEach(function(c) {
        if (!c[1]) return;
        html += '<tr style="border-bottom:1px solid #f1f5f9;">';
        html += '<td style="padding:8px 0;color:#5a6a82;width:44%;font-size:12.5px;">' + c[0] + '</td>';
        html += '<td style="padding:8px 0;font-weight:500;color:#0d1b2e;">' + c[1] + '</td>';
        html += '</tr>';
    });
    html += '</table>';

    // Pacientes asignados
    if (u.pacientes && u.pacientes.length > 0) {
        html += '<div style="font-size:10.5px;font-weight:800;color:#5a6a82;text-transform:uppercase;letter-spacing:.07em;margin-bottom:8px;">Pacientes asignados (' + u.pacientes.length + ')</div>';
        html += '<div style="max-height:200px;overflow-y:auto;border:1px solid #dde4ef;border-radius:8px;">';
        html += '<table style="width:100%;border-collapse:collapse;font-size:13px;">';
        html += '<thead><tr style="background:#f5f8ff;"><th style="padding:8px 12px;text-align:left;font-size:10.5px;font-weight:700;color:#5a6a82;text-transform:uppercase;">Expediente</th><th style="padding:8px 12px;text-align:left;font-size:10.5px;font-weight:700;color:#5a6a82;text-transform:uppercase;">Nombre</th><th></th></tr></thead>';
        html += '<tbody>';
        u.pacientes.forEach(function(p) {
            html += '<tr style="border-bottom:1px solid #f1f5f9;">';
            html += '<td style="padding:8px 12px;"><span style="background:#e0ecff;color:#0043a8;padding:2px 8px;border-radius:12px;font-size:11px;font-weight:700;">' + p.numero_expediente + '</span></td>';
            html += '<td style="padding:8px 12px;font-weight:500;">' + p.nombre + ' ' + p.apellido_paterno + '</td>';
            html += '<td style="padding:8px 12px;"><a href="paciente.php?id=' + p.id + '" style="background:#edf2ff;color:#1a4b9c;border:1px solid #c4d4f5;padding:4px 10px;border-radius:6px;font-size:11.5px;font-weight:600;text-decoration:none;">Ver</a></td>';
            html += '</tr>';
        });
        html += '</tbody></table></div>';
    }

    html += '<div style="margin-top:20px;">';
    html += '<button onclick="cerrarModal()" style="width:100%;padding:10px;background:#edf2ff;color:#1a4b9c;border:1px solid #c4d4f5;border-radius:8px;font-size:13.5px;font-weight:600;cursor:pointer;"><i class="fa-solid fa-xmark"></i> Cerrar</button>';
    html += '</div>';

    document.getElementById('modal-contenido').innerHTML = html;
    var modal = document.getElementById('modal-ver');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function cerrarModal() {
    document.getElementById('modal-ver').style.display = 'none';
    document.body.style.overflow = '';
}

document.getElementById('modal-ver').addEventListener('click', function(e) {
    if (e.target === this) cerrarModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarModal();
});

function filtrar(tipo) {
    var q = document.getElementById('bus-' + tipo).value.toLowerCase();
    document.querySelectorAll('#tbl-' + tipo + ' tbody tr').forEach(function(r) {
        r.style.display = r.dataset.texto && r.dataset.texto.includes(q) ? '' : 'none';
    });
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
