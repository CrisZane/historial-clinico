<?php
$titulo_pagina = 'Resumen para el Paciente';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/conexion.php';

$paciente_id = (int)($_GET['paciente_id'] ?? 0);
if (!$paciente_id) { header('Location: pacientes.php'); exit; }

$pacModel = new Paciente();
$paciente = $pacModel->obtenerPorId($paciente_id);
if (!$paciente) { header('Location: pacientes.php'); exit; }


// Solo el médico asignado, su secretaria o un admin pueden acceder a este expediente
$esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
$esSecretaria = ($_SESSION['usuario_rol'] === 'secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
if (!$esAdmin && (int)($paciente['medico_id'] ?? 0) !== (int)$medicoSesion) {
    header('Location: pacientes.php'); exit;
}
$db  = Conexion::getInstance()->getConexion();
$nac = new DateTime($paciente['fecha_nacimiento']);
$edad = $nac->diff(new DateTime())->y;

// Obtener resúmenes anteriores
$stmt = $db->prepare("SELECT r.*, u.nombre as doc_nombre, u.apellido_paterno as doc_ap FROM resumen_consulta r LEFT JOIN usuarios u ON r.medico_id=u.id WHERE r.paciente_id=? ORDER BY r.fecha DESC");
$stmt->execute([$paciente_id]);
$resumenes = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if ($msg === 'ok'): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Resumen guardado. El paciente lo verá en su portal.</div>
<?php endif; ?>

<div class="paciente-header mb-4">
    <div style="display:flex;align-items:center;gap:14px;">
        <div class="paciente-avatar-lg"><?= strtoupper(substr($paciente['nombre'],0,1).substr($paciente['apellido_paterno'],0,1)) ?></div>
        <div>
            <div class="paciente-nombre"><?= htmlspecialchars($paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno']??'')) ?></div>
            <div class="paciente-expediente"><i class="fa-solid fa-folder"></i> <?= $paciente['numero_expediente'] ?> — <?= $edad ?> años</div>
        </div>
    </div>
    <a href="paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
</div>

<div class="layout-main-form">

    <!-- Opción 1: Descargar Expediente Completo -->
    <div class="card mb-4" style="border:2px solid var(--primary); background:#f8fafc;">
        <div class="card-body" style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h3 style="margin:0 0 4px 0; color:var(--primary); font-size:16px;"><i class="fa-solid fa-file-medical"></i> Expediente Clínico Completo</h3>
                <div style="font-size:13px; color:var(--text-muted);">Genera automáticamente un PDF con el perfil completo del paciente, alergias, antecedentes y el último historial general.</div>
            </div>
            <a href="../controlador/DescargarPDF.php?tipo=expediente_completo&paciente_id=<?= $paciente_id ?>" target="_blank" class="btn btn-primary btn-lg">
                <i class="fa-solid fa-file-pdf"></i> Generar PDF Completo
            </a>
        </div>
    </div>

    <!-- Formulario nuevo resumen -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-pen-to-square"></i> Llenado Manual de Resumen</span>
            <div style="font-size:12px;color:var(--text-muted);">Crea un resumen específico de esta consulta para el paciente</div>
        </div>
        <div class="card-body">
            <form action="../controlador/GuardarResumen.php" method="POST">
                <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label>Fecha de consulta</label>
                        <input type="date" name="fecha" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label>Motivo de la consulta</label>
                        <input type="text" name="motivo" placeholder="Ej: Consulta de seguimiento, dolor abdominal...">
                    </div>
                </div>

                <!-- Campos del resumen escritos en lenguaje para el paciente -->
                <div class="form-group">
                    <label>¿Qué encontramos hoy?</label>
                    <textarea name="hallazgos" rows="3" placeholder="Explique en lenguaje claro los hallazgos de la consulta..."></textarea>
                </div>

                <div class="form-group">
                    <label>Diagnóstico (en términos simples)</label>
                    <textarea name="diagnostico" rows="2" placeholder="Ej: Tiene una infección leve de vías respiratorias..."></textarea>
                </div>

                <div class="form-group">
                    <label>Medicamentos indicados</label>
                    <div id="medicamentos-container">
                        <div class="med-fila form-grid form-grid-3" style="margin-bottom:6px;">
                            <input type="text" name="medicamentos[0][nombre]" placeholder="Nombre del medicamento">
                            <input type="text" name="medicamentos[0][dosis]"  placeholder="Dosis y frecuencia">
                            <input type="text" name="medicamentos[0][duracion]" placeholder="Duración">
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="agregarMed()">
                        <i class="fa-solid fa-plus"></i> Agregar medicamento
                    </button>
                </div>

                <div class="form-group">
                    <label>Cuidados e instrucciones para el paciente</label>
                    <textarea name="cuidados" rows="3" placeholder="Reposo, dieta, actividad física, señales de alarma..."></textarea>
                </div>

                <div class="form-group">
                    <label>Próximos pasos</label>
                    <textarea name="proximos_pasos" rows="2" placeholder="Próxima cita, estudios pendientes, referencia a especialista..."></textarea>
                </div>

                <!-- Signos de alarma (checkboxes rápidos) -->
                <div class="form-group">
                    <label>Señales de alarma — volver de inmediato si presenta:</label>
                    <div class="checkbox-group">
                        <label class="checkbox-item"><input type="checkbox" name="alarma_fiebre"> Fiebre mayor a 38.5°C</label>
                        <label class="checkbox-item"><input type="checkbox" name="alarma_dolor"> Dolor intenso que no cede</label>
                        <label class="checkbox-item"><input type="checkbox" name="alarma_sangrado"> Sangrado</label>
                        <label class="checkbox-item"><input type="checkbox" name="alarma_dificultad_respirar"> Dificultad para respirar</label>
                        <label class="checkbox-item"><input type="checkbox" name="alarma_confusion"> Confusión o desmayo</label>
                        <label class="checkbox-item"><input type="checkbox" name="alarma_vomito"> Vómito persistente</label>
                    </div>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;border-top:1px solid var(--border);padding-top:14px;">
                    <a href="../controlador/DescargarPDF.php?tipo=resumen&id=0&paciente_id=<?= $paciente_id ?>" class="btn btn-secondary" style="display:none;" id="btn-pdf">
                        <i class="fa-solid fa-file-pdf"></i> Descargar PDF
                    </a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Guardar y enviar al paciente</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Resúmenes anteriores -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Resúmenes anteriores</span></div>
        <div class="card-body" style="padding:0;">
            <?php if (empty($resumenes)): ?>
            <div class="empty-state"><i class="fa-solid fa-file-lines"></i><p>Sin resúmenes aún</p></div>
            <?php else: ?>
            <?php foreach ($resumenes as $r): ?>
            <div style="padding:14px 18px;border-bottom:1px solid var(--border);">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                    <div>
                        <div style="font-weight:600;font-size:13px;"><?= date('d/m/Y', strtotime($r['fecha'])) ?></div>
                        <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($r['motivo'] ?? '') ?></div>
                    </div>
                    <a href="../controlador/DescargarPDF.php?tipo=resumen_consulta&id=<?= $r['id'] ?>&paciente_id=<?= $paciente_id ?>" class="btn btn-sm btn-secondary">
                        <i class="fa-solid fa-file-pdf"></i>
                    </a>
                </div>
                <?php if ($r['diagnostico']): ?>
                <div style="font-size:12px;color:var(--text-muted);">
                    <i class="fa-solid fa-stethoscope"></i> <?= htmlspecialchars(substr($r['diagnostico'],0,100)) ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
var contMed = 1;
function agregarMed() {
    var i = contMed++;
    var html = '<div class="med-fila form-grid form-grid-3" style="margin-bottom:6px;">' +
        '<input type="text" name="medicamentos['+i+'][nombre]" placeholder="Nombre">' +
        '<input type="text" name="medicamentos['+i+'][dosis]"  placeholder="Dosis y frecuencia">' +
        '<input type="text" name="medicamentos['+i+'][duracion]" placeholder="Duración">' +
        '</div>';
    document.getElementById('medicamentos-container').insertAdjacentHTML('beforeend', html);
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
