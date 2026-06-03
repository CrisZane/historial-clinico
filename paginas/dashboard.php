<?php
$titulo_pagina = 'Inicio';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/Usuario.php';

$pacienteModel = new Paciente();
$historialModel = new Historial();
$usuarioModel = new Usuario();

$totalPacientes = $pacienteModel->totalPacientes();
$totalMedicos = $usuarioModel->totalMedicos();
$registrosHoy = $historialModel->totalRegistrosHoy();
$ultimosPacientes = array_slice($pacienteModel->obtenerTodos(), 0, 8);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if (isset($_GET['exito'])): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Operación realizada correctamente.</div>
<?php endif; ?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue"><i class="fa-solid fa-users"></i></div>
        <div>
            <div class="stat-value"><?= $totalPacientes ?></div>
            <div class="stat-label">Pacientes Registrados</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-green"><i class="fa-solid fa-file-medical"></i></div>
        <div>
            <div class="stat-value"><?= $registrosHoy ?></div>
            <div class="stat-label">Historiales Hoy</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-teal"><i class="fa-solid fa-user-doctor"></i></div>
        <div>
            <div class="stat-value"><?= $totalMedicos ?></div>
            <div class="stat-label">Médicos Activos</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-purple"><i class="fa-solid fa-folder-open"></i></div>
        <div>
            <div class="stat-value"><?= count(Historial::$tipos) ?></div>
            <div class="stat-label">Tipos de Historial</div>
        </div>
    </div>
</div>

<div class="layout-main-sidebar">
    <!-- Últimos pacientes -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-users" style="color:var(--primary);"></i> Pacientes Recientes</span>
            <div class="flex gap-2">
                <a href="nuevo_paciente.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Nuevo</a>
                <a href="pacientes.php" class="btn btn-secondary btn-sm">Ver todos</a>
            </div>
        </div>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Expediente</th>
                        <th>Paciente</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ultimosPacientes)): ?>
                    <tr><td colspan="5" class="text-center text-muted" style="padding:30px;">No hay pacientes registrados aún.</td></tr>
                    <?php else: ?>
                    <?php foreach ($ultimosPacientes as $p):
                        $nac = new DateTime($p['fecha_nacimiento']);
                        $hoy = new DateTime();
                        $edad = $nac->diff($hoy)->y;
                    ?>
                    <tr>
                        <td><span class="badge badge-blue" style="font-family:'IBM Plex Mono',monospace;"><?= htmlspecialchars($p['numero_expediente']) ?></span></td>
                        <td style="font-weight:600;"><?= htmlspecialchars($p['nombre'] . ' ' . $p['apellido_paterno'] . ' ' . $p['apellido_materno']) ?></td>
                        <td><?= $edad ?> años</td>
                        <td><span class="badge <?= $p['sexo'] === 'masculino' ? 'badge-blue' : 'badge-purple' ?>"><?= ucfirst($p['sexo']) ?></span></td>
                        <td>
                            <a href="paciente.php?id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm"><i class="fa-solid fa-eye"></i> Ver</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Acceso rápido -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-bolt" style="color:var(--primary);"></i> Acceso Rápido</span>
        </div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:8px;">
            <a href="seleccionar_historial.php" class="btn btn-primary" style="justify-content:flex-start;">
                <i class="fa-solid fa-file-medical-alt"></i> Llenar Historial
            </a>
            <a href="nuevo_paciente.php" class="btn btn-secondary" style="justify-content:flex-start;">
                <i class="fa-solid fa-user-plus"></i> Nuevo Paciente
            </a>
            <a href="pacientes.php" class="btn btn-secondary" style="justify-content:flex-start;">
                <i class="fa-solid fa-magnifying-glass"></i> Buscar Paciente
            </a>
        </div>

        <div class="card-header" style="margin-top:8px;">
            <span class="card-title" style="font-size:12px;"><i class="fa-solid fa-list" style="color:var(--primary);"></i> Tipos de Historiales</span>
        </div>
        <div class="card-body" style="padding-top:8px;">
            <div style="display:flex;flex-direction:column;gap:6px;max-height:260px;overflow-y:auto;">
            <?php foreach (Historial::$tipos as $key => $tipo): ?>
            <div style="display:flex;align-items:center;gap:8px;padding:6px 8px;border-radius:6px;background:#f8fafc;font-size:12px;">
                <i class="fa-solid <?= $tipo['icono'] ?>" style="color:<?= $tipo['color'] ?>;width:16px;text-align:center;"></i>
                <span><?= $tipo['nombre'] ?></span>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
