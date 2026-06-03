<?php
$titulo_pagina = 'Referencia y Contrarreferencia';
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

<div class="card mb-6 historial-banner hb-referencia">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-exchange-alt"></i>
    </div>
    <div>
        <div class="historial-banner-title">Referencia y Contrarreferencia</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="referencia_contrarreferencia">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<div class="form-group">
<label>Tipo de Documento <span class="required">*</span></label>
<select name="tipo" required>
<option value="">Seleccionar...</option>
<option value="referencia">Referencia</option>
<option value="contrarreferencia">Contrarreferencia</option>
</select>
</div>
<input type="hidden" name="fecha" value="<?= date('Y-m-d') ?>">
<div class="form-group">
<label>Unidad Médica de Origen <span class="required">*</span></label>
<input type="text" name="unidad_origen" required>
</div>
<div class="form-group">
<label>Unidad Médica de Destino <span class="required">*</span></label>
<input type="text" name="unidad_destino" required>
</div>
<div class="form-group">
<label>Médico que Refiere </label>
<input type="text" name="medico_origen" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
<div class="form-group">
<label>Médico Receptor </label>
<input type="text" name="medico_destino" >
</div>
<div class="form-group">
<label>Especialidad Solicitada <span class="required">*</span></label>
<input type="text" name="especialidad_destino" required>
</div>
<div class="form-group">
<label>Motivo de Referencia / Interconsulta <span class="required">*</span></label>
<textarea name="motivo_referencia" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Resumen Clínico del Paciente <span class="required">*</span></label>
<textarea name="resumen_clinico" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Estudios Adjuntos </label>
<input type="text" name="estudios_adjuntos" >
</div>
<div class="form-group">
<label>Diagnóstico Actual <span class="required">*</span></label>
<textarea name="diagnostico_actual" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Tratamiento Actual </label>
<input type="text" name="tratamiento_actual" >
</div>
<div class="form-group">
<label>Prioridad <span class="required">*</span></label>
<select name="prioridad" required>
<option value="">Seleccionar...</option>
<option value="urgente">Urgente</option>
<option value="prioritario">Prioritario</option>
<option value="electivo">Electivo</option>
</select>
</div>
<div class="form-group">
<label>Observaciones </label>
<textarea name="observaciones" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Médico / Firma </label>
<input type="text" name="medico_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
<div class="form-group">
<label>Cédula </label>
<input type="text" name="cedula_medico" value="<?= htmlspecialchars($_SESSION['cedula'] ?? '') ?>" >
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Referencia y Contrarreferencia</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
