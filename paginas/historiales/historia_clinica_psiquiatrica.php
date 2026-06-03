<?php
$titulo_pagina = 'Historia Clínica Psiquiátrica';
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

<div class="card mb-6 historial-banner hb-psiquiatria">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-brain"></i>
    </div>
    <div>
        <div class="historial-banner-title">Historia Clínica Psiquiátrica</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="historia_clinica_psiquiatrica">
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
<label>Antecedentes Psiquiátricos Personales </label>
<textarea name="antecedentes_psiquiatricos_personales" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Antecedentes Psiquiátricos Familiares </label>
<textarea name="antecedentes_psiquiatricos_familiares" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Hospitalizaciones Psiquiátricas </label>
<textarea name="hospitalizaciones_psiquiatricas" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Intentos de Suicidio / Autolesiones </label>
<textarea name="intentos_suicidio" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Tratamientos Previos </label>
<textarea name="tratamientos_previos" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Historia de Infancia </label>
<textarea name="historia_infancia" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Historia Escolar </label>
<textarea name="historia_escolar" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Historia Laboral </label>
<textarea name="historia_laboral" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Historia de Relaciones Interpersonales </label>
<textarea name="historia_relaciones" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Tabaquismo </label>
<input type="text" name="tabaquismo" >
</div>
<div class="form-group">
<label>Alcoholismo </label>
<input type="text" name="alcoholismo" >
</div>
<div class="form-group">
<label>Uso de Sustancias </label>
<input type="text" name="sustancias" >
</div>
<div class="form-group">
<label>Padecimiento Actual <span class="required">*</span></label>
<textarea name="padecimiento_actual" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Inicio de Síntomas </label>
<input type="text" name="inicio_sintomas" >
</div>
<div class="form-group">
<label>Examen Mental — Apariencia </label>
<textarea name="em_apariencia" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Examen Mental — Actitud </label>
<input type="text" name="em_actitud" >
</div>
<div class="form-group">
<label>Nivel de Conciencia </label>
<input type="text" name="em_nivel_conciencia" >
</div>
<div class="form-group">
<label>Orientación (tiempo, lugar, persona) </label>
<input type="text" name="em_orientacion" >
</div>
<div class="form-group">
<label>Atención y Concentración </label>
<input type="text" name="em_atencion_concentracion" >
</div>
<div class="form-group">
<label>Memoria </label>
<input type="text" name="em_memoria" >
</div>
<div class="form-group">
<label>Lenguaje </label>
<textarea name="em_lenguaje" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Pensamiento — Forma </label>
<textarea name="em_pensamiento_forma" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Pensamiento — Contenido </label>
<textarea name="em_pensamiento_contenido" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Alucinaciones / Percepciones </label>
<textarea name="em_alucinaciones" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Afecto </label>
<input type="text" name="em_afecto" >
</div>
<div class="form-group">
<label>Humor / Estado de Ánimo </label>
<input type="text" name="em_humor" >
</div>
<div class="form-group">
<label>Insight / Conciencia de Enfermedad </label>
<input type="text" name="em_insight" >
</div>
<div class="form-group">
<label>Juicio </label>
<input type="text" name="em_juicio" >
</div>
<div class="form-group">
<label>Diagnóstico DSM-5 <span class="required">*</span></label>
<textarea name="diagnostico_dsm" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Diagnóstico CIE-11 </label>
<input type="text" name="diagnostico_cie11" >
</div>
<div class="form-group">
<label>Plan Farmacológico </label>
<textarea name="plan_farmacologico" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Plan Psicoterapéutico </label>
<textarea name="plan_psicoterapeutico" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Pronóstico </label>
<input type="text" name="pronostico" >
</div>
<div class="form-group">
<label>Médico / Firma </label>
<input type="text" name="medico_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
<div class="form-group">
<label>Cédula Profesional </label>
<input type="text" name="cedula_medico" value="<?= htmlspecialchars($_SESSION['cedula'] ?? '') ?>" >
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Historia Clínica Psiquiátrica</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
