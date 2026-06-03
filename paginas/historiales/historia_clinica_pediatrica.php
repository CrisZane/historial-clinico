<?php
$titulo_pagina = 'Historia Clínica Pediátrica';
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

<div class="card mb-6 historial-banner hb-pediatria">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-child"></i>
    </div>
    <div>
        <div class="historial-banner-title">Historia Clínica Pediátrica</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="historia_clinica_pediatrica">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<input type="hidden" name="fecha_elaboracion" value="<?= date('Y-m-d') ?>">
<div class="form-group">
<label>Edad Actual </label>
<input type="text" name="edad_actual" value="<?= $edad ?> años">
</div>
<div class="form-group">
<label>Motivo de Consulta <span class="required">*</span></label>
<textarea name="motivo_consulta" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Peso Actual (kg) <span class="required">*</span></label>
<input type="number" name="peso_actual" step="0.01" required>
</div>
<div class="form-group">
<label>Talla Actual (cm) <span class="required">*</span></label>
<input type="number" name="talla_actual" step="0.01" required>
</div>
<div class="form-group">
<label>Perímetro Cefálico (cm) </label>
<input type="number" name="perimetro_cefalico" step="0.01" >
</div>
<div class="form-group">
<label>Edad Gestacional al Nacer (semanas) </label>
<input type="number" name="semanas_gestacion" min="0" >
</div>
<div class="form-group">
<label>Tipo de Parto </label>
<select name="tipo_parto" >
<option value="">Seleccionar...</option>
<option value="eutocico">Eutocico</option>
<option value="distocico">Distocico</option>
<option value="cesarea">Cesarea</option>
</select>
</div>
<div class="form-group">
<label>Peso al Nacer (kg) </label>
<input type="number" name="peso_nacer" step="0.01" >
</div>
<div class="form-group">
<label>Talla al Nacer (cm) </label>
<input type="number" name="talla_nacer" step="0.01" >
</div>
<div class="form-group">
<label>APGAR 1 minuto </label>
<input type="number" name="apgar_1min" min="0" >
</div>
<div class="form-group">
<label>APGAR 5 minutos </label>
<input type="number" name="apgar_5min" min="0" >
</div>
<div class="form-group">
<label>Llanto Inmediato </label>
<select name="llanto_inmediato" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Lactancia Materna </label>
<select name="lactancia_materna" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Duración Lactancia Materna </label>
<input type="text" name="duracion_lactancia" >
</div>
<div class="form-group">
<label>Inicio de Ablactación </label>
<input type="text" name="ablactacion_inicio" >
</div>
<div class="form-group">
<label>Sostuvo Cabeza (edad) </label>
<input type="text" name="sostuvo_cabeza" >
</div>
<div class="form-group">
<label>Se Sentó (edad) </label>
<input type="text" name="se_sento" >
</div>
<div class="form-group">
<label>Caminó (edad) </label>
<input type="text" name="camino" >
</div>
<div class="form-group">
<label>Primeras Palabras (edad) </label>
<input type="text" name="primeras_palabras" >
</div>
<div class="form-group">
<label>Control de Esfínteres (edad) </label>
<input type="text" name="control_esfinteres" >
</div>
<div class="form-group">
<label>BCG </label>
<select name="vacuna_bcg" >
<option value="">Seleccionar...</option>
<option value="0">No aplicada</option>
<option value="1">Aplicada</option>
</select>
</div>
<div class="form-group">
<label>Hepatitis B </label>
<select name="vacuna_hepatitis_b" >
<option value="">Seleccionar...</option>
<option value="0">No aplicada</option>
<option value="1">Aplicada</option>
</select>
</div>
<div class="form-group">
<label>Cartilla de Vacunación Actualizada </label>
<select name="cartilla_actualizada" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Enfermedades Previas </label>
<textarea name="enfermedades_previas" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Hospitalizaciones Previas </label>
<input type="text" name="hospitalizaciones" >
</div>
<div class="form-group">
<label>Cirugías </label>
<input type="text" name="cirugias" >
</div>
<div class="form-group">
<label>Alergias </label>
<input type="text" name="alergias" >
</div>
<div class="form-group">
<label>Medicamentos Actuales </label>
<input type="text" name="medicamentos_actuales" >
</div>
<div class="form-group">
<label>Padecimiento Actual <span class="required">*</span></label>
<textarea name="padecimiento_actual" rows="3" required></textarea>
</div>
<div class="form-group">
<label>T.A. </label>
<input type="text" name="ef_ta" >
</div>
<div class="form-group">
<label>Frecuencia Cardíaca </label>
<input type="number" name="ef_fc" min="0" >
</div>
<div class="form-group">
<label>Frecuencia Respiratoria </label>
<input type="number" name="ef_fr" min="0" >
</div>
<div class="form-group">
<label>Temperatura (°C) </label>
<input type="number" name="ef_temp" step="0.01" >
</div>
<div class="form-group">
<label>SpO₂ (%) </label>
<input type="number" name="ef_spo2" step="0.01" >
</div>
<div class="form-group">
<label>Hábitus Exterior </label>
<textarea name="ef_habitus_exterior" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Cabeza </label>
<input type="text" name="ef_cabeza" >
</div>
<div class="form-group">
<label>Ojos </label>
<input type="text" name="ef_ojos" >
</div>
<div class="form-group">
<label>Oídos </label>
<input type="text" name="ef_oidos" >
</div>
<div class="form-group">
<label>Nariz </label>
<input type="text" name="ef_nariz" >
</div>
<div class="form-group">
<label>Boca y Garganta </label>
<input type="text" name="ef_boca_garganta" >
</div>
<div class="form-group">
<label>Tórax </label>
<textarea name="ef_torax" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Abdomen </label>
<textarea name="ef_abdomen" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Neurológico </label>
<textarea name="ef_neurologico" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Piel </label>
<input type="text" name="ef_piel" >
</div>
<div class="form-group">
<label>Diagnóstico <span class="required">*</span></label>
<textarea name="diagnostico" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Código CIE-10 </label>
<input type="text" name="cie10_codigo" >
</div>
<div class="form-group">
<label>Plan Terapéutico </label>
<textarea name="plan_terapeutico" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Pronóstico </label>
<input type="text" name="pronostico" >
</div>
<div class="form-group">
<label>Médico Pediatra / Firma </label>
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
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Historia Clínica Pediátrica</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
