<?php
$titulo_pagina = 'Historia Clínica Gineco-Obstétrica';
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

<div class="card mb-6 historial-banner hb-ginecologia">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-venus"></i>
    </div>
    <div>
        <div class="historial-banner-title">Historia Clínica Gineco-Obstétrica</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($nombreCompleto) ?> &mdash; <?= $edad ?> años &mdash; Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="historia_clinica_ginecologia">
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
<label>Menarca (edad) </label>
<input type="text" name="menarca" >
</div>
<div class="form-group">
<label>Ritmo Menstrual </label>
<input type="text" name="ritmo_menstrual" >
</div>
<div class="form-group">
<label>Fecha de Última Menstruación </label>
<input type="date" name="fum" >
</div>
<div class="form-group">
<label>Fecha Probable de Parto </label>
<input type="date" name="fpp" >
</div>
<div class="form-group">
<label>Semanas de Gestación </label>
<input type="number" name="sdg" min="0" >
</div>
<div class="form-group">
<label>Gestas </label>
<input type="number" name="gestas" min="0" >
</div>
<div class="form-group">
<label>Partos </label>
<input type="number" name="partos" min="0" >
</div>
<div class="form-group">
<label>Partos Eutócicos </label>
<input type="number" name="partos_eutocicos" min="0" >
</div>
<div class="form-group">
<label>Partos Distócicos </label>
<input type="number" name="partos_distocicos" min="0" >
</div>
<div class="form-group">
<label>Cesáreas </label>
<input type="number" name="cesareas" min="0" >
</div>
<div class="form-group">
<label>Abortos Total </label>
<input type="number" name="abortos" min="0" >
</div>
<div class="form-group">
<label>Hijos Vivos </label>
<input type="number" name="hijos_vivos" min="0" >
</div>
<div class="form-group">
<label>IVSA (edad) </label>
<input type="text" name="ivsa" >
</div>
<div class="form-group">
<label>No. de Parejas Sexuales </label>
<input type="number" name="num_parejas" min="0" >
</div>
<div class="form-group">
<label>Método Anticonceptivo </label>
<input type="text" name="metodo_anticonceptivo" >
</div>
<div class="form-group">
<label>Fecha Último Papanicolaou </label>
<input type="date" name="papanicolaou_fecha" >
</div>
<div class="form-group">
<label>Resultado Papanicolaou </label>
<input type="text" name="papanicolaou_resultado" >
</div>
<div class="form-group">
<label>Fecha Última Mastografía </label>
<input type="date" name="mastografia_fecha" >
</div>
<div class="form-group">
<label>Resultado Mastografía </label>
<input type="text" name="mastografia_resultado" >
</div>
<div class="form-group">
<label>Alergias </label>
<input type="text" name="alergias" >
</div>
<div class="form-group">
<label>Enfermedades Crónicas </label>
<textarea name="enfermedades_cronicas" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Medicamentos Actuales </label>
<input type="text" name="medicamentos_actuales" >
</div>
<div class="form-group">
<label>Peso (kg) </label>
<input type="number" name="peso" step="0.01" >
</div>
<div class="form-group">
<label>Talla (cm) </label>
<input type="number" name="talla" step="0.01" >
</div>
<div class="form-group">
<label>T.A. </label>
<input type="text" name="ta" >
</div>
<div class="form-group">
<label>Mamas </label>
<textarea name="mamas" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Abdomen </label>
<textarea name="abdomen" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Genitales Externos </label>
<textarea name="genitales_externos" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Vagina </label>
<textarea name="vagina" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Cérvix </label>
<textarea name="cervix" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Útero </label>
<textarea name="utero" rows="3" ></textarea>
</div>
<div class="form-group">
<label>Anexos </label>
<textarea name="anexos" rows="3" ></textarea>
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
<label>Médico / Firma </label>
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
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Historia Clínica Gineco-Obstétrica</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
