<?php
$titulo_pagina = 'Certificado Médico / Incapacidad';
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

<div class="card mb-6 historial-banner hb-certificado">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-certificate"></i>
    </div>
    <div>
        <div class="historial-banner-title">Certificado Médico / Incapacidad</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="certificado_medico">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<div class="form-group">
<label>Tipo de Certificado <span class="required">*</span></label>
<select name="tipo_certificado" required>
<option value="">Seleccionar...</option>
<option value="incapacidad">Incapacidad</option>
<option value="salud">Salud</option>
<option value="defuncion">Defuncion</option>
<option value="nacimiento">Nacimiento</option>
<option value="otro">Otro</option>
</select>
</div>
<input type="hidden" name="fecha_elaboracion" value="<?= date('Y-m-d') ?>">
<div class="form-group">
<label>Fecha Inicio de Incapacidad </label>
<input type="date" name="fecha_inicio_incapacidad" >
</div>
<div class="form-group">
<label>Fecha Fin de Incapacidad </label>
<input type="date" name="fecha_fin_incapacidad" >
</div>
<div class="form-group">
<label>Días de Incapacidad </label>
<input type="number" name="dias_incapacidad" min="0" >
</div>
<div class="form-group">
<label>Diagnóstico <span class="required">*</span></label>
<input type="text" name="diagnostico" required>
</div>
<div class="form-group">
<label>Descripción / Motivo del Certificado <span class="required">*</span></label>
<textarea name="descripcion" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Destino (Empresa, Institución, etc.) </label>
<input type="text" name="destino" >
</div>
<div class="form-group">
<label>Observaciones </label>
<textarea name="observaciones" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Número de Certificado </label>
<input type="text" name="numero_certificado" >
</div>
<div class="form-group">
<label>Médico / Firma <span class="required">*</span></label>
<input type="text" name="medico_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" required>
</div>
<div class="form-group">
<label>Cédula Profesional <span class="required">*</span></label>
<input type="text" name="cedula_medico" value="<?= htmlspecialchars($_SESSION['cedula'] ?? '') ?>" required>
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Certificado Médico / Incapacidad</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
