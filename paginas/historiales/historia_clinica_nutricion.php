<?php
$titulo_pagina = 'Historia Clínica Nutricional';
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

<div class="card mb-6 historial-banner hb-nutricion">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-apple-alt"></i>
    </div>
    <div>
        <div class="historial-banner-title">Historia Clínica Nutricional</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="historia_clinica_nutricion">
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
<label>Peso (kg) <span class="required">*</span></label>
<input type="number" name="peso" step="0.01" required>
</div>
<div class="form-group">
<label>Talla (cm) <span class="required">*</span></label>
<input type="number" name="talla" step="0.01" required>
</div>
<div class="form-group">
<label>IMC (kg/m²) </label>
<input type="number" name="imc" step="0.01" >
</div>
<div class="form-group">
<label>Clasificación IMC </label>
<input type="text" name="clasificacion_imc" >
</div>
<div class="form-group">
<label>Perímetro Cintura (cm) </label>
<input type="number" name="perimetro_cintura" step="0.01" >
</div>
<div class="form-group">
<label>Perímetro Cadera (cm) </label>
<input type="number" name="perimetro_cadera" step="0.01" >
</div>
<div class="form-group">
<label>Grasa Corporal (%) </label>
<input type="number" name="grasa_corporal" step="0.01" >
</div>
<div class="form-group">
<label>Peso Ideal (kg) </label>
<input type="number" name="peso_ideal" step="0.01" >
</div>
<div class="form-group">
<label>Peso Habitual (kg) </label>
<input type="number" name="peso_usual" step="0.01" >
</div>
<div class="form-group">
<label>Frecuencia de Comidas / día </label>
<input type="number" name="frecuencia_comidas" min="0" >
</div>
<div class="form-group">
<label>Alimentos de Consumo Frecuente </label>
<textarea name="alimentos_consumidos_frecuentes" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Alimentos Rechazados </label>
<input type="text" name="alimentos_rechazados" >
</div>
<div class="form-group">
<label>Alergias Alimentarias </label>
<input type="text" name="alimentos_alergias" >
</div>
<div class="form-group">
<label>Consumo de Agua (L/día) </label>
<input type="number" name="consumo_agua" step="0.01" >
</div>
<div class="form-group">
<label>Actividad Física </label>
<input type="text" name="actividad_fisica" >
</div>
<div class="form-group">
<label>Tabaquismo </label>
<select name="tabaquismo" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Diabetes </label>
<select name="diabetes" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Hipertensión </label>
<select name="hipertension" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Dislipidemia </label>
<select name="dislipidemia" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Medicamentos </label>
<input type="text" name="medicamentos_actuales" >
</div>
<div class="form-group">
<label>Suplementos </label>
<input type="text" name="suplementos" >
</div>
<div class="form-group">
<label>Diagnóstico Nutricional <span class="required">*</span></label>
<textarea name="diagnostico_nutricional" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Requerimiento Calórico (kcal/día) </label>
<input type="number" name="requerimiento_calorico" step="0.01" >
</div>
<div class="form-group">
<label>Requerimiento Proteico (g/día) </label>
<input type="number" name="requerimiento_proteico" step="0.01" >
</div>
<div class="form-group">
<label>Plan de Alimentación </label>
<textarea name="plan_alimentacion" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Metas y Objetivos </label>
<textarea name="metas" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Próximo Seguimiento </label>
<input type="text" name="seguimiento" >
</div>
<div class="form-group">
<label>Nutriólogo / Firma </label>
<input type="text" name="nutriologo_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
<div class="form-group">
<label>Cédula </label>
<input type="text" name="cedula_nutriologo" value="<?= htmlspecialchars($_SESSION['cedula'] ?? '') ?>" >
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Historia Clínica Nutricional</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
