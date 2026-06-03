<?php
$titulo_pagina = 'Seleccionar Tipo de Historial';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/Paciente.php';

$paciente_id = (int)($_GET['paciente_id'] ?? 0);
$tipo_preseleccionado = $_GET['tipo'] ?? '';

$paciente = null;
if ($paciente_id) {
    $pacienteModel = new Paciente();
    $paciente = $pacienteModel->obtenerPorId($paciente_id);

    // Verificar que el paciente pertenece al médico activo
    if ($paciente) {
        $esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
        $esSecretaria = ($_SESSION['usuario_rol'] === 'secretaria');
        $medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
        if (!$esAdmin && (int)$paciente['medico_id'] !== (int)$medicoSesion) {
            header('Location: pacientes.php'); exit;
        }
    }
}

// Si ya tiene tipo y paciente, redirigir al formulario
if ($tipo_preseleccionado && $paciente_id && isset(Historial::$tipos[$tipo_preseleccionado])) {
    header("Location: historiales/{$tipo_preseleccionado}.php?paciente_id={$paciente_id}");
    exit;
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if ($paciente): ?>
<div class="patient-info-bar">
    <i class="fa-solid fa-user" style="color:var(--primary);"></i>
    <strong>Paciente seleccionado:</strong>
    <?= htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido_paterno'] . ' ' . ($paciente['apellido_materno'] ?? '')) ?>
    <span class="text-muted">(Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?>)</span>
    <a href="pacientes.php" style="margin-left:auto;color:var(--primary);font-size:12px;text-decoration:none;"><i class="fa-solid fa-arrows-rotate"></i> Cambiar paciente</a>
</div>
<?php else: ?>
<div class="patient-warning-bar">
    <i class="fa-solid fa-triangle-exclamation" style="color:var(--warning);"></i>
    Primero seleccione un paciente para registrar el historial.
    <a href="pacientes.php" class="btn btn-primary btn-sm" style="margin-left:auto;"><i class="fa-solid fa-users"></i> Buscar Paciente</a>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-list-check" style="color:var(--primary);"></i> Seleccione el Tipo de Historial a Llenar</span>
    </div>
    <div class="card-body">
        <div class="historial-grid">
            <?php foreach (Historial::$tipos as $key => $tipo): ?>
            <?php
                $href = $paciente_id
                    ? "historiales/{$tipo['archivo']}.php?paciente_id={$paciente_id}"
                    : "seleccionar_historial.php#no-paciente";
            ?>
            <a href="<?= $href ?>" class="historial-card <?= !$paciente_id ? 'disabled' : '' ?>"
               style="--card-color: <?= $tipo['color'] ?>; <?= !$paciente_id ? 'opacity:.5;cursor:not-allowed;pointer-events:none;' : '' ?>">
                <div class="historial-card-icon">
                    <i class="fa-solid <?= $tipo['icono'] ?>"></i>
                </div>
                <div>
                    <div class="historial-card-name"><?= $tipo['nombre'] ?></div>
                    <div class="historial-card-desc"><?= $tipo['descripcion'] ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
