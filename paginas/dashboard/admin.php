<?php
$titulo_pagina = 'Panel de administración';
require_once __DIR__ . '/../../includes/auth.php';
requiereRol('admin','admin_supremo');
require_once __DIR__ . '/../../modelo/Usuario.php';
require_once __DIR__ . '/../../modelo/Paciente.php';
require_once __DIR__ . '/../../modelo/conexion.php';

$usuModel  = new Usuario();
$pacModel  = new Paciente();
$db        = Conexion::getInstance()->getConexion();

$pendientes     = $usuModel->obtenerPendientes();
$medicos        = $usuModel->obtenerMedicos();
$historial      = $usuModel->obtenerHistorialAprobaciones();

// Flash messages
$flash_ok  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
$flash_err = $_SESSION['flash_err'] ?? ''; unset($_SESSION['flash_err']);

?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php if ($flash_ok): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($flash_ok) ?></div>
<?php endif; ?>
<?php if ($flash_err): ?>
<div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($flash_err) ?></div>
<?php endif; ?>

<!-- ── Grid de 3 columnas ── -->
<div class="layout-three-col mt-1">

    <!-- COL 1: Médicos activos -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-user-doctor"></i> Médicos activos</span>
        </div>
        <div class="card-body card-body-flush card-body-scroll">
            <?php if (empty($medicos)): ?>
            <div class="empty-state"><i class="fa-solid fa-user-slash"></i><p>Sin médicos registrados</p></div>
            <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Nombre</th><th>Rol</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($medicos as $m): ?>
                <tr>
                    <td>
                        <div style="font-weight:500;"><?= htmlspecialchars(Usuario::nombreCompleto($m)) ?></div>
                        <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($m['especialidad'] ?? '') ?></div>
                    </td>
                    <td><span class="badge badge-blue"><?= ucfirst($m['rol']) ?></span></td>
                    <td><a href="../dashboard/medicos.php?ver=<?= $m['id'] ?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-eye"></i> Ver</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- COL 2: Historial de aprobaciones -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-clipboard-check"></i> Historial de aprobaciones</span>
        </div>
        <div class="card-body card-body-flush card-body-scroll">
            <?php if (empty($historial)): ?>
            <div class="empty-state"><i class="fa-solid fa-list-check"></i><p>Sin aprobaciones registradas</p></div>
            <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Usuario aprobado</th><th>Aprobado por</th><th>Fecha y hora</th></tr></thead>
                <tbody>
                <?php foreach ($historial as $h): ?>
                <tr>
                    <td>
                        <div style="font-weight:500;"><?= htmlspecialchars(Usuario::nombreCompleto($h)) ?></div>
                        <div style="font-size:11px;color:var(--text-muted);"><?= ucfirst($h['rol']) ?></div>
                    </td>
                    <td><?= htmlspecialchars(trim(($h['admin_nombre'] ?? '') . ' ' . ($h['admin_ap'] ?? ''))) ?></td>
                    <td style="font-size:12px;"><?= $h['aprobado_en'] ? date('d/m/Y H:i', strtotime($h['aprobado_en'])) : '—' ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- COL 3: Pendientes de aprobación -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-user-clock"></i> Pendientes de aprobación</span>
        </div>
        <div class="card-body card-body-flush card-body-scroll">
            <?php if (empty($pendientes)): ?>
            <div class="empty-state"><i class="fa-solid fa-check-double"></i><p>Sin solicitudes pendientes</p></div>
            <?php else: ?>
            <?php foreach ($pendientes as $u): ?>
            <div style="padding:14px 16px; border-bottom:1px solid var(--border);">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                    <div class="avatar-circle" style="width:36px;height:36px;font-size:13px;">
                        <?= strtoupper(substr($u['nombre'],0,1).substr($u['apellido_paterno'],0,1)) ?>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:14px;"><?= htmlspecialchars(Usuario::nombreCompleto($u)) ?></div>
                        <div style="font-size:11px;color:var(--text-muted);"><?= ucfirst($u['rol']) ?> · <?= date('d/m/Y', strtotime($u['created_at'])) ?></div>
                    </div>
                </div>
                <div style="display:flex;gap:6px;">
                    <a href="../../controlador/AprobarUsuario.php?id=<?= $u['id'] ?>&accion=aprobar&redirect=admin"
                       class="btn btn-sm btn-success"
                       data-confirm="¿Aprobar la cuenta de <?= htmlspecialchars(Usuario::nombreCompleto($u)) ?>?">
                        <i class="fa-solid fa-check"></i> Aceptar
                    </a>
                    <a href="../../controlador/AprobarUsuario.php?id=<?= $u['id'] ?>&accion=denegar&redirect=admin"
                       class="btn btn-sm btn-danger"
                       data-confirm="¿Denegar y eliminar la solicitud de <?= htmlspecialchars(Usuario::nombreCompleto($u)) ?>?">
                        <i class="fa-solid fa-xmark"></i> Denegar
                    </a>
                    <a href="?ver=<?= $u['id'] ?>" class="btn btn-sm btn-secondary">
                        <i class="fa-solid fa-eye"></i> Ver
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
