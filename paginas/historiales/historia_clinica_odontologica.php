<?php
$titulo_pagina = 'Historia Clínica Odontológica';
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

<div class="card mb-6 historial-banner hb-odontologia">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-tooth"></i>
    </div>
    <div>
        <div class="historial-banner-title">Historia Clínica Odontológica</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="historia_clinica_odontologica">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<input type="hidden" name="fecha_elaboracion" value="<?= date('Y-m-d') ?>">
<div class="form-group">
<label>Motivo de Consulta <span class="required">*</span></label>
<textarea name="motivo_consulta" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Alergias a Medicamentos </label>
<input type="text" name="alergias_medicamentos" >
</div>
<div class="form-group">
<label>Alergias a Materiales Dentales </label>
<input type="text" name="alergias_materiales" >
</div>
<div class="form-group">
<label>Enfermedades Sistémicas </label>
<textarea name="enfermedades_sistemicas" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Medicamentos Actuales </label>
<input type="text" name="medicamentos_actuales" >
</div>
<div class="form-group">
<label>Bruxismo </label>
<select name="habito_bruxismo" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Onicofagia </label>
<select name="habito_onicofagia" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Hábito de Succión </label>
<select name="habito_succion" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Frecuencia de Cepillado </label>
<input type="text" name="frecuencia_cepillado" >
</div>
<div class="form-group">
<label>Uso de Hilo Dental </label>
<select name="uso_hilo_dental" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Uso de Enjuague </label>
<select name="uso_enjuague" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Exploración Extraoral — Cara </label>
<input type="text" name="cara" >
</div>
<div class="form-group">
<label>Labios </label>
<input type="text" name="labios" >
</div>
<div class="form-group">
<label>ATM </label>
<input type="text" name="atm" >
</div>
<div class="form-group">
<label>Mucosa </label>
<input type="text" name="mucosa" >
</div>
<div class="form-group">
<label>Lengua </label>
<input type="text" name="lengua" >
</div>
<div class="form-group">
<label>Paladar </label>
<input type="text" name="paladar" >
</div>
<div class="form-group">
<label>Encías / Periodonto </label>
<textarea name="encias" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Oclusión </label>
<input type="text" name="oclusion" >
</div>
<div class="form-group">
<label>Diagnóstico <span class="required">*</span></label>
<textarea name="diagnostico" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Plan de Tratamiento </label>
<textarea name="plan_tratamiento" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Presupuesto ($) </label>
<input type="number" name="presupuesto" step="0.01" >
</div>
<div class="form-group">
<label>Pronóstico </label>
<input type="text" name="pronostico" >
</div>
<div class="form-group">
<label>Odontólogo / Firma </label>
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
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Historia Clínica Odontológica</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
