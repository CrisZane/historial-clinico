<?php
$titulo_pagina = 'Nota Postoperatoria / Descripción Quirúrgica';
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

<div class="card mb-6 historial-banner hb-postoperatoria">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-stethoscope"></i>
    </div>
    <div>
        <div class="historial-banner-title">Nota Postoperatoria / Descripción Quirúrgica</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="nota_postoperatoria">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<div class="form-group">
<label>Hora de Inicio de Cirugía <span class="required">*</span></label>
<input type="datetime-local" name="fecha_hora_inicio" value="<?= date('Y-m-d\TH:i') ?>" required>
</div>
<div class="form-group">
<label>Hora de Término de Cirugía <span class="required">*</span></label>
<input type="datetime-local" name="fecha_hora_fin" value="<?= date('Y-m-d\TH:i') ?>" required>
</div>
<div class="form-group">
<label>Diagnóstico Preoperatorio </label>
<textarea name="diagnostico_preoperatorio" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Diagnóstico Postoperatorio <span class="required">*</span></label>
<textarea name="diagnostico_postoperatorio" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Operación Planeada </label>
<input type="text" name="operacion_planeada" >
</div>
<div class="form-group">
<label>Operación Realizada <span class="required">*</span></label>
<input type="text" name="operacion_realizada" required>
</div>
<div class="form-group">
<label>Hallazgos Transoperatorios </label>
<textarea name="hallazgos" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Técnica Quirúrgica <span class="required">*</span></label>
<textarea name="tecnica_quirurgica" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Tipo de Anestesia <span class="required">*</span></label>
<select name="tipo_anestesia" required>
<option value="">Seleccionar...</option>
<option value="general">General</option>
<option value="regional">Regional</option>
<option value="local">Local</option>
<option value="sedacion">Sedacion</option>
</select>
</div>
<div class="form-group">
<label>Incidencias Transoperatorias </label>
<textarea name="incidencias_transoperatorias" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Sangrado Estimado (ml) </label>
<input type="number" name="sangrado_estimado" min="0" >
</div>
<div class="form-group">
<label>Soluciones Administradas </label>
<input type="text" name="soluciones_administradas" >
</div>
<div class="form-group">
<label>Espécimen enviado a Patología </label>
<input type="text" name="especimen_enviado" >
</div>
<div class="form-group">
<label>Conteo de Gasas y Material </label>
<input type="text" name="conteo_gasas" >
</div>
<div class="form-group">
<label>Estado al Egreso del Quirófano </label>
<textarea name="estado_egreso_quirofano" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Plan Postoperatorio </label>
<textarea name="plan_postoperatorio" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Cirujano </label>
<input type="text" name="cirujano" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
<div class="form-group">
<label>Ayudante </label>
<input type="text" name="ayudante" >
</div>
<div class="form-group">
<label>Instrumentista </label>
<input type="text" name="instrumentista" >
</div>
<div class="form-group">
<label>Anestesiólogo </label>
<input type="text" name="anestesiologo" >
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Nota Postoperatoria / Descripción Quirúrgica</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
