<?php
$titulo_pagina = 'Solicitud de Gabinete';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../modelo/Paciente.php';
require_once __DIR__ . '/../../modelo/Historial.php';

$paciente_id = (int)($_GET['paciente_id'] ?? 0);
if (!$paciente_id) { header('Location: ../seleccionar_historial.php'); exit; }
$paciente = (new Paciente())->obtenerPorId($paciente_id);
if (!$paciente) { header('Location: ../pacientes.php'); exit; }

// Solo el médico asignado, su secretaria o un admin pueden acceder a este expediente
$esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
$esSecretaria = ($_SESSION['usuario_rol'] === 'secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
if (!$esAdmin && (int)($paciente['medico_id'] ?? 0) !== (int)$medicoSesion) {
    header('Location: ../../paginas/pacientes.php'); exit;
}
$edad = (new DateTime($paciente['fecha_nacimiento']))->diff(new DateTime())->y;
$nombreCompleto = $paciente['nombre'] . ' ' . $paciente['apellido_paterno'] . ' ' . ($paciente['apellido_materno'] ?? '');
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/paciente_contexto.php'; ?>

<div class="card mb-6 historial-banner hb-gabinete">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-x-ray"></i>
    </div>
    <div>
        <div class="historial-banner-title">Solicitud de Gabinete</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="solicitud_gabinete">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<input type="hidden" name="fecha_solicitud" value="<?= date('Y-m-d') ?>">
<div class="form-group">
<label>Tipo de Estudio <span class="required">*</span></label>
<select name="tipo_estudio" required>
<option value="">Seleccionar...</option>
<option value="rayos_x">Rayos x</option>
<option value="ultrasonido">Ultrasonido</option>
<option value="tomografia">Tomografia</option>
<option value="resonancia">Resonancia</option>
<option value="densitometria">Densitometria</option>
<option value="endoscopia">Endoscopia</option>
<option value="ecg">Ecg</option>
<option value="otro">Otro</option>
</select>
</div>
<div class="form-group">
<label>Región Anatómica / Área de Estudio <span class="required">*</span></label>
<input type="text" name="region_anatomica" required>
</div>
<div class="form-group">
<label>Diagnóstico Presuntivo <span class="required">*</span></label>
<input type="text" name="diagnostico_presuntivo" required>
</div>
<div class="form-group">
<label>¿Es Urgente? </label>
<select name="urgente" >
<option value="">Seleccionar...</option>
<option value="0">No urgente</option>
<option value="1">URGENTE</option>
</select>
</div>
<div class="form-group">
<label>Motivo de Solicitud / Pregunta Clínica </label>
<textarea name="motivo_solicitud" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Información Clínica Relevante </label>
<textarea name="informacion_clinica" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Observaciones </label>
<textarea name="observaciones" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Médico / Firma </label>
<input type="text" name="medico_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Solicitud de Gabinete</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
