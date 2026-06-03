<?php
$titulo_pagina = 'Receta Médica';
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

<div class="card mb-6 historial-banner hb-receta">
    <div class="historial-banner-icon">
        <i class="fa-solid fa-prescription"></i>
    </div>
    <div>
        <div class="historial-banner-title">Receta Médica</div>
        <div class="historial-banner-sub"><?= htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido_paterno'] . ' ' . ($paciente['apellido_materno'] ?? '')) ?> — <?= $edad ?> años</div>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <form action="../../controlador/GuardarHistorial.php" method="POST" id="receta-form">
        <input type="hidden" name="tipo_historial" value="receta_medica">
        <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">
        <input type="hidden" name="fecha_elaboracion" value="<?= date('Y-m-d') ?>">

        <div class="form-section">
            <div class="form-section-title"><i class="fa-solid fa-file-prescription"></i> Datos de la Receta</div>
            <div class="form-grid form-grid-2">
                <div class="form-group full">
                    <label>Diagnóstico</label>
                    <input type="text" name="diagnostico" placeholder="Diagnóstico o motivo de prescripción">
                </div>
            </div>
        </div>

        <div class="form-section">
            <div class="form-section-title"><i class="fa-solid fa-pills"></i> Medicamentos</div>
            <div style="background:#f8fafc;border-radius:8px;padding:16px;margin-bottom:12px;">
                <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:8px;margin-bottom:8px;font-size:11px;font-weight:700;color:#6b7280;text-transform:uppercase;">
                    <span>Medicamento / Presentación</span><span>Dosis</span><span>Frecuencia</span><span>Duración</span><span></span>
                </div>
                <div id="medicamentos-container"></div>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" onclick="addMedicamento()">
                <i class="fa-solid fa-plus"></i> Agregar Medicamento
            </button>
        </div>

        <div class="form-section">
            <div class="form-section-title"><i class="fa-solid fa-circle-info"></i> Indicaciones Generales</div>
            <div class="form-grid form-grid-2">
                <div class="form-group full">
                    <label>Indicaciones Generales</label>
                    <textarea name="indicaciones_generales" rows="3" placeholder="Instrucciones generales para el paciente..."></textarea>
                </div>
                <div class="form-group">
                    <label>Dieta</label>
                    <input type="text" name="dieta" placeholder="Ej: Sin restricciones, baja en sal...">
                </div>
                <div class="form-group">
                    <label>Reposo</label>
                    <input type="text" name="reposo" placeholder="Ej: Relativo en casa 3 días...">
                </div>
                <div class="form-group">
                    <label>Próxima Cita</label>
                    <input type="date" name="proxima_cita">
                </div>
                <div class="form-group">
                    <label>Notas Adicionales</label>
                    <input type="text" name="notas">
                </div>
                <div class="form-group">
                    <label>Médico / Firma</label>
                    <input type="text" name="medico_firma" value="<?= htmlspecialchars($_SESSION['usuario_nombre']) ?>">
                </div>
                <div class="form-group">
                    <label>Cédula Profesional</label>
                    <input type="text" name="cedula_medico" value="<?= htmlspecialchars($_SESSION['cedula'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Especialidad</label>
                    <input type="text" name="especialidad" value="<?= htmlspecialchars($_SESSION['especialidad'] ?? '') ?>">
                </div>
            </div>
        </div>

        <div class="form-action-bar">
            <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Receta</button>
        </div>
    </form>
    </div>
</div>

<script>
// Add first medicamento row on load
document.addEventListener('DOMContentLoaded', () => addMedicamento());

// Override form submit to serialize medicamentos as JSON
document.getElementById('receta-form').addEventListener('submit', function(e) {
    const meds = [];
    const nombres = document.querySelectorAll('[name="med_nombre[]"]');
    const dosis = document.querySelectorAll('[name="med_dosis[]"]');
    const frecuencias = document.querySelectorAll('[name="med_frecuencia[]"]');
    const duraciones = document.querySelectorAll('[name="med_duracion[]"]');
    nombres.forEach((n, i) => {
        if (n.value.trim()) {
            meds.push({ nombre: n.value, dosis: dosis[i].value, frecuencia: frecuencias[i].value, duracion: duraciones[i].value });
        }
    });
    // Create hidden input with JSON
    const inp = document.createElement('input');
    inp.type = 'hidden';
    inp.name = 'medicamentos';
    inp.value = JSON.stringify(meds);
    this.appendChild(inp);
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
