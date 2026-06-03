<?php
$titulo_pagina = 'Nota de Evolución';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../modelo/Paciente.php';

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
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/paciente_contexto.php'; ?>

<div class="card mb-6 historial-banner hb-evolucion">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-chart-line"></i>
    </div>
    <div>
        <div class="historial-banner-title">Nota de Evolución (SOAP)</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido_paterno'] . ' ' . ($paciente['apellido_materno'] ?? '')) ?> — <?= $edad ?> años</div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST">
        <input type="hidden" name="tipo_historial" value="nota_evolucion">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">
        <input type="hidden" name="fecha_hora" value="<?= date('Y-m-d H:i:s') ?>">

        <!-- Signos Vitales -->
        <div class="form-section">
            <div class="form-section-title"><i class="fa-solid fa-heart-pulse"></i> Signos Vitales</div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;">
                <div class="form-group"><label>TA Sistólica</label><input type="number" name="ta_sistolica"></div>
                <div class="form-group"><label>TA Diastólica</label><input type="number" name="ta_diastolica"></div>
                <div class="form-group"><label>FC (lpm)</label><input type="number" name="fc"></div>
                <div class="form-group"><label>FR (rpm)</label><input type="number" name="fr"></div>
                <div class="form-group"><label>Temperatura (°C)</label><input type="number" name="temperatura" step="0.1"></div>
                <div class="form-group"><label>SpO₂ (%)</label><input type="number" name="spo2" step="0.1"></div>
                <div class="form-group"><label>Peso (kg)</label><input type="number" name="peso" step="0.1"></div>
            </div>
        </div>

        <!-- SOAP -->
        <div class="form-section">
            <div class="form-section-title"><i class="fa-solid fa-pen-to-square"></i> Nota SOAP</div>
            <div class="form-grid form-grid-2">
                <div class="form-group full">
                    <label>S — Subjetivo (¿Qué refiere el paciente?)</label>
                    <textarea name="subjetivo" rows="3" placeholder="Síntomas, quejas y cambios referidos por el paciente desde la última valoración..."></textarea>
                </div>
                <div class="form-group full">
                    <label>O — Objetivo (Exploración Física y Hallazgos)</label>
                    <textarea name="objetivo_exploracion" rows="4" placeholder="Hallazgos a la exploración, resultados de laboratorio, estudios de imagen, etc..."></textarea>
                </div>
                <div class="form-group full">
                    <label>A — Análisis / Diagnóstico</label>
                    <textarea name="analisis" rows="3" placeholder="Interpretación clínica, diagnósticos, evolución del estado del paciente..."></textarea>
                </div>
                <div class="form-group full">
                    <label>P — Plan</label>
                    <textarea name="plan" rows="4" placeholder="Modificaciones al tratamiento, nuevas indicaciones, estudios solicitados, interconsultas..."></textarea>
                </div>
                <div class="form-group">
                    <label>Médico / Firma</label>
                    <input type="text" name="medico_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre']) ?>">
                </div>
            </div>
        </div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Nota de Evolución</button>
        </div>
    </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
