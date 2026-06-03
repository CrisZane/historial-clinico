<?php
$titulo_pagina = 'Pacientes';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Usuario.php';

$pacModel = new Paciente();

// Secretaria ve pacientes del médico asignado
$esSecretaria = tieneRol('secretaria');
$esAdmin      = tieneRol('admin','admin_supremo');
$medicoId     = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];

$busqueda = trim($_GET['q'] ?? '');

if ($busqueda) {
    $pacientes = $esAdmin ? $pacModel->buscar($busqueda) : $pacModel->buscar($busqueda, $medicoId);
} else {
    $pacientes = $esAdmin ? $pacModel->obtenerTodos() : $pacModel->obtenerPorMedico($medicoId);
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="flex-between mb-4">
    <form method="GET" class="search-box" style="max-width:360px;">
        <i class="fa-solid fa-search"></i>
        <input type="text" name="q" placeholder="Buscar por nombre, expediente o CURP..."
               value="<?= htmlspecialchars($busqueda) ?>">
    </form>
    <?php if (!tieneRol('paciente')): ?>
    <a href="nuevo_paciente.php" class="btn btn-primary">
        <i class="fa-solid fa-user-plus"></i> Nuevo paciente
    </a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-users"></i>
            <?= $esAdmin ? 'Todos los pacientes' : 'Mis pacientes' ?>
            (<?= count($pacientes) ?>)
        </span>
    </div>
    <div class="card-body card-body-flush">
        <?php if (empty($pacientes)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-user-slash"></i>
            <p>No se encontraron pacientes<?= $busqueda ? " para \"".htmlspecialchars($busqueda)."\"" : '' ?></p>
            <?php if (!$busqueda && !tieneRol('paciente')): ?>
            <a href="nuevo_paciente.php" class="btn btn-primary btn-sm" style="margin-top:8px;">
                Registrar primer paciente →
            </a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Expediente</th>
                        <th>Nombre completo</th>
                        <th>Fecha nac.</th>
                        <th>Teléfono</th>
                        <?php if ($esAdmin): ?><th>Médico asignado</th><?php endif; ?>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pacientes as $p): ?>
                <tr>
                    <td><span class="badge badge-blue"><?= htmlspecialchars($p['numero_expediente']) ?></span></td>
                    <td>
                        <!-- Nombre completo en orden natural: nombre apellido_paterno apellido_materno -->
                        <?= htmlspecialchars(trim($p['nombre'].' '.$p['apellido_paterno'].' '.($p['apellido_materno']??''))) ?>
                    </td>
                    <td><?= $p['fecha_nacimiento'] ?></td>
                    <td><?= htmlspecialchars($p['telefono_celular'] ?? $p['telefono_casa'] ?? '—') ?></td>
                    <?php if ($esAdmin): ?>
                    <td>
                        <?= $p['medico_nombre']
                            ? htmlspecialchars('Dr. '.$p['medico_nombre'].' '.$p['medico_ap'])
                            : '<span style="color:var(--text-muted)">Sin asignar</span>' ?>
                    </td>
                    <?php endif; ?>
                    <td style="display:flex;gap:6px;flex-wrap:wrap;">
                        <a href="paciente.php?id=<?= $p['id'] ?>"
                           class="btn btn-sm btn-secondary" title="Ver expediente">
                            <i class="fa-solid fa-eye"></i> Ver
                        </a>
                        <?php if (!tieneRol('paciente')): ?>
                        <a href="editar_paciente.php?id=<?= $p['id'] ?>"
                           class="btn btn-sm btn-secondary" title="Editar">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <!-- Nueva cita directa desde la lista -->
                        <a href="citas.php?paciente_id=<?= $p['id'] ?>"
                           class="btn btn-sm btn-primary" title="Agendar cita">
                            <i class="fa-regular fa-calendar-plus"></i>
                        </a>
                        <?php if (tieneRol('medico','admin','admin_supremo')): ?>
                        <a href="../controlador/ArchivarPaciente.php?id=<?= $p['id'] ?>"
                           data-confirm="¿Archivar a <?= htmlspecialchars($p['nombre'].' '.$p['apellido_paterno']) ?>? Podrás recuperarlo en la sección Eliminar."
                           class="btn btn-sm btn-warning" title="Archivar" style="background:#f59e0b;color:#fff;border:none;">
                            <i class="fa-solid fa-box-archive"></i>
                        </a>
                        <a href="../controlador/EliminarRegistro.php?accion=mover_papelera_paciente&id=<?= $p['id'] ?>&redirect=pacientes"
                           data-confirm="¿Mover a papelera a <?= htmlspecialchars($p['nombre'].' '.$p['apellido_paterno']) ?>? Se eliminará permanentemente en 15 días."
                           class="btn btn-sm btn-danger" title="Mover a papelera">
                            <i class="fa-solid fa-trash-can"></i>
                        </a>
                        <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>


<?php include __DIR__ . '/../includes/footer.php'; ?>
