<?php
$titulo_pagina = 'Comprobante de Laboratorio';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/conexion.php';

$db = Conexion::getInstance()->getConexion();
$paciente_id = (int)($_GET['paciente_id'] ?? 0);
$historial_id = (int)($_GET['historial_id'] ?? 0);

if (!$paciente_id) { header('Location: pacientes.php'); exit; }

$paciente = (new Paciente())->obtenerPorId($paciente_id);
if (!$paciente) { header('Location: pacientes.php'); exit; }

$esAdmin      = tieneRol('admin','admin_supremo');
$esSecretaria = tieneRol('secretaria');
$medicoId     = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];

$stmtM = $db->prepare("SELECT nombre, apellido_paterno, especialidad, nombre_clinica, numero_consultorio, direccion_clinica, telefono, cedula_profesional FROM usuarios WHERE id = ?");
$stmtM->execute([$medicoId]);
$medico = $stmtM->fetch() ?: [];
$nombreDoc = 'Dr. ' . trim(($medico['nombre']??'').' '.($medico['apellido_paterno']??''));

$solicitud = null;
if ($historial_id) {
    try {
        $s = $db->prepare("SELECT * FROM solicitud_laboratorio WHERE id = ? AND paciente_id = ?");
        $s->execute([$historial_id, $paciente_id]);
        $solicitud = $s->fetch();
    } catch (Exception $e) {}
}

$nombrePac = trim($paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno']??''));
$fechaHoy  = date('d/m/Y');
$horaHoy   = date('H:i');
$folio     = strtoupper(substr(md5($paciente_id . time()), 0, 8));
$estudios  = $solicitud['estudios_solicitados'] ?? '';
$diagnostico = $solicitud['diagnostico_presuntivo'] ?? $_GET['diagnostico'] ?? '';
$urgente   = $solicitud['urgente'] ?? 0;
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div style="margin-bottom:16px;display:flex;gap:10px;" class="no-print">
    <button onclick="window.print()" class="btn btn-primary"><i class="fa-solid fa-print"></i> Imprimir comprobante</button>
    <a href="paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver al expediente</a>
</div>

<div class="comprobante-print">

    <div class="comprobante-header">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div style="font-size:11px;opacity:.7;letter-spacing:.1em;text-transform:uppercase;margin-bottom:4px;">Solicitud de Estudios de Laboratorio</div>
                <div style="font-size:22px;font-weight:800;letter-spacing:-.3px;"><?= htmlspecialchars($medico['nombre_clinica'] ?? 'Clínica SIHC') ?></div>
                <?php if (!empty($medico['direccion_clinica'])): ?>
                <div style="font-size:12px;opacity:.8;margin-top:4px;"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($medico['direccion_clinica']) ?></div>
                <?php endif; ?>
            </div>
            <div style="text-align:right;">
                <div style="background:rgba(255,255,255,.2);border-radius:8px;padding:8px 14px;display:inline-block;">
                    <div style="font-size:10px;opacity:.7;text-transform:uppercase;letter-spacing:.06em;">Folio</div>
                    <div style="font-size:18px;font-weight:800;letter-spacing:.05em;"><?= $folio ?></div>
                </div>
                <?php if ($urgente): ?>
                <div style="margin-top:6px;background:#d93025;color:#fff;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.05em;">⚡ URGENTE</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="comprobante-body">

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px;">
            <div>
                <div style="font-size:10px;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px;">Datos del Paciente</div>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Nombre completo</span>
                    <span class="comprobante-val" style="font-weight:700;"><?= htmlspecialchars($nombrePac) ?></span>
                </div>
                <div class="comprobante-fila">
                    <span class="comprobante-key">No. Expediente</span>
                    <span class="comprobante-val"><?= htmlspecialchars($paciente['numero_expediente']) ?></span>
                </div>
                <?php if (!empty($paciente['fecha_nacimiento'])): ?>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Fecha de nacimiento</span>
                    <span class="comprobante-val"><?= date('d/m/Y', strtotime($paciente['fecha_nacimiento'])) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($paciente['sexo'])): ?>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Sexo</span>
                    <span class="comprobante-val"><?= ucfirst($paciente['sexo']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($paciente['telefono_celular'])): ?>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Teléfono</span>
                    <span class="comprobante-val"><?= htmlspecialchars($paciente['telefono_celular']) ?></span>
                </div>
                <?php endif; ?>
            </div>
            <div>
                <div style="font-size:10px;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px;">Datos de la Solicitud</div>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Fecha de emisión</span>
                    <span class="comprobante-val"><?= $fechaHoy ?></span>
                </div>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Hora</span>
                    <span class="comprobante-val"><?= $horaHoy ?></span>
                </div>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Médico solicitante</span>
                    <span class="comprobante-val" style="font-weight:600;"><?= htmlspecialchars($nombreDoc) ?></span>
                </div>
                <?php if (!empty($medico['cedula_profesional'])): ?>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Cédula profesional</span>
                    <span class="comprobante-val"><?= htmlspecialchars($medico['cedula_profesional']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($medico['especialidad'])): ?>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Especialidad</span>
                    <span class="comprobante-val"><?= htmlspecialchars($medico['especialidad']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($medico['numero_consultorio'])): ?>
                <div class="comprobante-fila">
                    <span class="comprobante-key">Consultorio</span>
                    <span class="comprobante-val"><?= htmlspecialchars($medico['numero_consultorio']) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($diagnostico): ?>
        <div style="margin-bottom:14px;">
            <div style="font-size:10px;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px;">Diagnóstico / Motivo</div>
            <div style="background:#f7f9ff;border:1px solid var(--border);border-radius:8px;padding:12px 14px;font-size:13.5px;"><?= htmlspecialchars($diagnostico) ?></div>
        </div>
        <?php endif; ?>

        <div style="margin-bottom:20px;">
            <div style="font-size:10px;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px;">Estudios Solicitados</div>
            <?php if ($estudios): ?>
            <div style="background:#f7f9ff;border:1px solid var(--border);border-radius:8px;padding:14px;">
                <?php foreach (explode("\n", trim($estudios)) as $linea):
                    $linea = trim($linea);
                    if (!$linea) continue;
                ?>
                <div style="display:flex;align-items:center;gap:10px;padding:6px 0;border-bottom:1px solid #edf2ff;">
                    <div style="width:8px;height:8px;border-radius:50%;background:var(--primary);flex-shrink:0;"></div>
                    <span style="font-size:13.5px;"><?= htmlspecialchars($linea) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div style="background:#fffbeb;border:1px solid #fcd34d;border-radius:8px;padding:12px 14px;font-size:13px;color:#92400e;">
                <i class="fa-solid fa-triangle-exclamation"></i> Los estudios serán indicados por el médico al momento de la consulta.
            </div>
            <?php endif; ?>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:20px;padding-top:16px;border-top:1px dashed var(--border);">
            <div>
                <div style="font-size:11px;color:var(--text-muted);margin-bottom:8px;">Instrucciones al paciente:</div>
                <div style="font-size:12px;color:var(--text);line-height:1.6;">
                    • Presentarse en ayuno de 8-12 horas (salvo indicación contraria)<br>
                    • Traer este comprobante y una identificación oficial<br>
                    • Los resultados estarán disponibles en 24-48 horas<br>
                    • Cualquier duda, comuníquese con la clínica
                </div>
            </div>
            <div style="text-align:center;">
                <div style="border:1px solid var(--border);border-radius:8px;padding:14px;display:inline-block;">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:14px;">Firma del médico</div>
                    <div style="border-bottom:1px solid var(--text);width:160px;height:40px;margin:0 auto;"></div>
                    <div style="font-size:12px;font-weight:700;color:var(--text);margin-top:8px;"><?= htmlspecialchars($nombreDoc) ?></div>
                    <?php if (!empty($medico['cedula_profesional'])): ?>
                    <div style="font-size:10.5px;color:var(--text-muted);">Ced. Prof. <?= htmlspecialchars($medico['cedula_profesional']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div style="margin-top:16px;padding-top:12px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:10.5px;color:var(--text-muted);">Documento generado por SIHC · <?= $fechaHoy ?> <?= $horaHoy ?></div>
            <div style="font-size:10.5px;color:var(--text-muted);">Folio: <?= $folio ?></div>
        </div>

    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
