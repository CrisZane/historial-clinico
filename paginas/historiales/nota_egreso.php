<?php
$titulo_pagina = 'Nota de Egreso';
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

<div class="card mb-6 historial-banner hb-egreso">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-door-open"></i>
    </div>
    <div>
        <div class="historial-banner-title">Nota de Egreso</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="nota_egreso">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

<div class="form-section">
<div class="form-section-title"><i class="fa-solid fa-file-alt"></i> Campos del Formulario</div>
<div class="form-grid" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">
<div class="form-group">
<label>Fecha de Egreso <span class="required">*</span></label>
<input type="datetime-local" name="fecha_egreso" value="<?= date('Y-m-d\TH:i') ?>" required>
</div>
<div class="form-group">
<label>Tipo de Egreso <span class="required">*</span></label>
<select name="tipo_egreso" required>
<option value="">Seleccionar...</option>
<option value="voluntario">Voluntario</option>
<option value="alta_medica">Alta medica</option>
<option value="traslado">Traslado</option>
<option value="defuncion">Defuncion</option>
<option value="otro">Otro</option>
</select>
</div>
<div class="form-group">
<label>Días de Estancia </label>
<input type="number" name="dias_estancia" min="0" >
</div>
<div class="form-group">
<label>Resumen de Evolución Hospitalaria </label>
<textarea name="resumen_evolucion" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Condición al Egreso </label>
<textarea name="condicion_egreso" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Diagnóstico Final <span class="required">*</span></label>
<textarea name="diagnostico_final" rows="3" required></textarea>
</div>
<div class="form-group">
<label>Código CIE-10 </label>
<input type="text" name="cie10_codigo" >
</div>
<div class="form-group">
<label>Tratamiento al Egreso / Medicamentos </label>
<textarea name="tratamiento_egreso" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Indicaciones </label>
<textarea name="indicaciones" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Citas de Seguimiento </label>
<input type="text" name="citas_seguimiento" >
</div>
<div class="form-group">
<label>Pronóstico </label>
<select name="pronostico" >
<option value="">Seleccionar...</option>
<option value="Favorable">Favorable</option>
<option value="Reservado">Reservado</option>
<option value="Grave">Grave</option>
<option value="Muy grave">Muy grave</option>
</select>
</div>
<div class="form-group">
<label>Médico / Firma </label>
<input type="text" name="medico_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?>" >
</div>
</div>
</div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Nota de Egreso</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
