<?php
$titulo_pagina = 'Nota Preoperatoria';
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

<div class="card mb-6 historial-banner hb-preoperatoria">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-procedures"></i>
    </div>
    <div>
        <div class="historial-banner-title">Nota Preoperatoria</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="nota_preoperatoria">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<input type="hidden" name="fecha_elaboracion" value="<?= date('Y-m-d') ?>">
<div class="form-group">
<label>Diagnóstico Preoperatorio <span class="required">*</span></label>
<textarea name="diagnostico_preoperatorio" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Procedimiento Quirúrgico Planeado <span class="required">*</span></label>
<textarea name="procedimiento_planeado" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Tipo de Cirugía <span class="required">*</span></label>
<select name="tipo_cirugia" required>
<option value="">Seleccionar...</option>
<option value="electiva">Electiva</option>
<option value="urgencia">Urgencia</option>
<option value="urgente">Urgente</option>
</select>
</div>
<div class="form-group">
<label>Clasificación ASA </label>
<select name="clasificacion_asa" >
<option value="">Seleccionar...</option>
<option value="I">I</option>
<option value="II">Ii</option>
<option value="III">Iii</option>
<option value="IV">Iv</option>
<option value="V">V</option>
<option value="VI">Vi</option>
</select>
</div>
<div class="form-group">
<label>Riesgo Quirúrgico </label>
<input type="text" name="riesgo_quirurgico" >
</div>
<div class="form-group">
<label>Riesgo Anestésico </label>
<input type="text" name="riesgo_anestesico" >
</div>
<div class="form-group">
<label>Horas de Ayuno </label>
<input type="number" name="ayuno_horas" min="0" >
</div>
<div class="form-group">
<label>Consentimiento Informado Firmado </label>
<select name="consentimiento_informado" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Premedicación </label>
<input type="text" name="premedicacion" >
</div>
<div class="form-group">
<label>Estudios Preoperatorios </label>
<textarea name="estudios_preoperatorios" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Grupo y RH </label>
<input type="text" name="grupo_rh" >
</div>
<div class="form-group">
<label>Hemoglobina (g/dL) </label>
<input type="number" name="hemoglobina" step="0.01" >
</div>
<div class="form-group">
<label>Hematocrito (%) </label>
<input type="number" name="hematocrito" step="0.01" >
</div>
<div class="form-group">
<label>Plaquetas (x10³/µL) </label>
<input type="number" name="plaquetas" min="0" >
</div>
<div class="form-group">
<label>TP (segundos) </label>
<input type="number" name="tp" step="0.01" >
</div>
<div class="form-group">
<label>TTPa (segundos) </label>
<input type="number" name="tpt" step="0.01" >
</div>
<div class="form-group">
<label>Creatinina (mg/dL) </label>
<input type="number" name="creatinina" step="0.01" >
</div>
<div class="form-group">
<label>Glucosa (mg/dL) </label>
<input type="number" name="glucosa_pre" step="0.01" >
</div>
<div class="form-group">
<label>Resultado ECG </label>
<input type="text" name="ecg_resultado" >
</div>
<div class="form-group">
<label>Resultado Rx Tórax </label>
<input type="text" name="rx_torax_resultado" >
</div>
<div class="form-group">
<label>Plan Anestésico </label>
<textarea name="plan_anestesico" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Observaciones </label>
<textarea name="observaciones" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Cirujano Responsable </label>
<input type="text" name="cirujano" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
<div class="form-group">
<label>Anestesiólogo </label>
<input type="text" name="anestesiologo" >
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Nota Preoperatoria</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
