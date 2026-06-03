<?php
$titulo_pagina = 'Hoja de Enfermería';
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

<div class="card mb-6 historial-banner hb-enfermeria">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-heartbeat"></i>
    </div>
    <div>
        <div class="historial-banner-title">Hoja de Enfermería</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="hoja_enfermeria">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<div class="form-group">
<label>Fecha y Hora <span class="required">*</span></label>
<input type="datetime-local" name="fecha_hora" value="<?= date('Y-m-d\TH:i') ?>" required>
</div>
<div class="form-group">
<label>Turno <span class="required">*</span></label>
<select name="turno" required>
<option value="">Seleccionar...</option>
<option value="matutino">Matutino</option>
<option value="vespertino">Vespertino</option>
<option value="nocturno">Nocturno</option>
</select>
</div>
<div class="form-group">
<label>T.A. (mmHg) </label>
<input type="text" name="signos_vitales_ta" >
</div>
<div class="form-group">
<label>Frec. Cardíaca (lpm) </label>
<input type="number" name="signos_vitales_fc" min="0" >
</div>
<div class="form-group">
<label>Frec. Respiratoria (rpm) </label>
<input type="number" name="signos_vitales_fr" min="0" >
</div>
<div class="form-group">
<label>Temperatura (°C) </label>
<input type="number" name="signos_vitales_temp" step="0.01" >
</div>
<div class="form-group">
<label>SpO₂ (%) </label>
<input type="number" name="signos_vitales_spo2" step="0.01" >
</div>
<div class="form-group">
<label>Glucosa (mg/dL) </label>
<input type="number" name="glucosa" step="0.01" >
</div>
<div class="form-group">
<label>Peso (kg) </label>
<input type="number" name="peso" step="0.01" >
</div>
<div class="form-group">
<label>B.H. Ingresos (ml) </label>
<input type="number" name="balance_hidrico_ingresos" step="0.01" >
</div>
<div class="form-group">
<label>B.H. Egresos (ml) </label>
<input type="number" name="balance_hidrico_egresos" step="0.01" >
</div>
<div class="form-group">
<label>Diuresis (ml) </label>
<input type="number" name="diuresis" step="0.01" >
</div>
<div class="form-group">
<label>Deposiciones (núm.) </label>
<input type="number" name="deposiciones" min="0" >
</div>
<div class="form-group">
<label>Medicamentos Administrados </label>
<textarea name="medicamentos_administrados" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Procedimientos Realizados </label>
<textarea name="procedimientos" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Observaciones de Enfermería </label>
<textarea name="observaciones" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Enfermera / Firma </label>
<input type="text" name="enfermera_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Hoja de Enfermería</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
