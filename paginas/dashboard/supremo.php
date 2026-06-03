<?php
$titulo_pagina = 'Panel supremo';
require_once __DIR__ . '/../../includes/auth.php';
requiereRol('admin_supremo');
require_once __DIR__ . '/../../modelo/Usuario.php';
require_once __DIR__ . '/../../modelo/Paciente.php';
require_once __DIR__ . '/../../modelo/conexion.php';

$usuModel = new Usuario();
$pacModel = new Paciente();
$db       = Conexion::getInstance()->getConexion();

$medicos        = $usuModel->obtenerMedicos();
$pendientes     = $usuModel->obtenerPendientes();

// Todos los pacientes de todos los médicos
$todosPacientes = $pacModel->obtenerTodos();
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<!-- Lista de todos los médicos con sus pacientes -->
<div class="card mt-1">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-user-doctor"></i> Todos los médicos del sistema</span>
        <a href="medicos.php" class="btn btn-sm btn-primary">Gestionar</a>
    </div>
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Nombre</th><th>Especialidad</th><th>Pacientes</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($medicos as $m): ?>
            <?php $np = $pacModel->totalPorMedico($m['id']); ?>
            <tr>
                <td><span class="badge badge-gray">#<?= $m['id'] ?></span></td>
                <td><?= htmlspecialchars($m['nombre'].' '.$m['apellido_paterno']) ?></td>
                <td><?= htmlspecialchars($m['especialidad'] ?? '—') ?></td>
                <td><?= $np ?> pacientes</td>
                <td><span class="badge <?= $m['activo'] ? 'badge-green' : 'badge-red' ?>"><?= $m['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                <td><a href="../dashboard/admin.php?buscar_id=<?= $m['id'] ?>" class="btn btn-sm btn-secondary">Ver detalle</a></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($medicos)): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:30px;">Sin médicos registrados</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Todos los pacientes del sistema -->
<div class="card" style="margin-top:20px;">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-users"></i> Todos los pacientes</span>
        <a href="../pacientes.php" class="btn btn-sm btn-primary">Ver lista completa</a>
    </div>
    <div class="card-body" style="padding:0;">
        <table class="data-table">
            <thead><tr><th>Expediente</th><th>Nombre</th><th>Médico asignado</th><th></th></tr></thead>
            <tbody>
            <?php foreach (array_slice($todosPacientes, 0, 10) as $p): ?>
            <tr>
                <td><span class="badge badge-blue"><?= $p['numero_expediente'] ?></span></td>
                <td><?= htmlspecialchars($p['nombre'].' '.$p['apellido_paterno']) ?></td>
                <td><?= $p['medico_nombre'] ? htmlspecialchars('Dr. '.$p['medico_nombre'].' '.$p['medico_ap']) : '<span style="color:var(--text-muted)">Sin asignar</span>' ?></td>
                <td><a href="../paciente.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-secondary">Expediente</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
