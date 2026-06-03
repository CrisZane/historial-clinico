<?php
$titulo_pagina = 'Consentimiento Informado';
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

<div class="card mb-6 historial-banner hb-consentimiento">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-file-signature"></i>
    </div>
    <div>
        <div class="historial-banner-title">Consentimiento Informado</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="consentimiento_informado">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<input type="hidden" name="fecha_elaboracion" value="<?= date('Y-m-d') ?>">
<div class="form-group">
<label>Tipo de Procedimiento / Intervención <span class="required">*</span></label>
<input type="text" name="tipo_procedimiento" required>
</div>
<div class="form-group">
<label>Descripción del Procedimiento <span class="required">*</span></label>
<textarea name="descripcion_procedimiento" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Riesgos del Procedimiento <span class="required">*</span></label>
<textarea name="riesgos" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Beneficios Esperados <span class="required">*</span></label>
<textarea name="beneficios" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Alternativas Terapéuticas </label>
<textarea name="alternativas" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Preguntas del Paciente Resueltas </label>
<select name="preguntas_resueltas" >
<option value="">Seleccionar...</option>
<option value="0">No</option>
<option value="1">Sí</option>
</select>
</div>
<div class="form-group">
<label>Nombre del Paciente o Responsable Legal <span class="required">*</span></label>
<input type="text" name="nombre_responsable" required>
</div>
<div class="form-group">
<label>Parentesco (si aplica) </label>
<input type="text" name="parentesco_responsable" >
</div>
<div class="form-group">
<label>Firma del Paciente </label>
<input type="text" name="firma_paciente" >
</div>
<div class="form-group">
<label>Firma Testigo 1 </label>
<input type="text" name="firma_testigo1" >
</div>
<div class="form-group">
<label>Firma Testigo 2 </label>
<input type="text" name="firma_testigo2" >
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
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Consentimiento Informado</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
