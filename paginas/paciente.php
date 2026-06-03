<?php
$titulo_pagina = 'Expediente del Paciente';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/Cita.php';
require_once __DIR__ . '/../modelo/conexion.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: pacientes.php'); exit; }

$pacModel = new Paciente();
$paciente = $pacModel->obtenerPorId($id);
if (!$paciente) { header('Location: pacientes.php'); exit; }

// Solo el médico asignado, su secretaria o un admin pueden ver este expediente
$esAdmin      = tieneRol('admin','admin_supremo');
$esSecretaria = tieneRol('secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
if (!$esAdmin && (int)$paciente['medico_id'] !== (int)$medicoSesion) {
    header('Location: pacientes.php'); exit;
}

$db  = Conexion::getInstance()->getConexion();
$nac = new DateTime($paciente['fecha_nacimiento']);
$edad = $nac->diff(new DateTime())->y;
$nombreCompleto = $paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno'] ?? '');

// Historiales
$histModel  = new Historial();
$historiales = $histModel->obtenerHistorialesPaciente($id);

// Últimas citas
$citaModel = new Cita();
$citas = array_slice($citaModel->obtenerPorPaciente($id), 0, 4);

// Último historial clínico general
$hcg = [];
try {
    $stmtHCG = $db->prepare("SELECT * FROM historia_clinica_general WHERE paciente_id=? ORDER BY created_at DESC LIMIT 1");
    $stmtHCG->execute([$id]);
    $hcg = $stmtHCG->fetch() ?: [];
} catch (Exception $e) { $hcg = []; }

// Alergias activas
$alergias = [];
try {
    $stmtAle = $db->prepare("SELECT * FROM alergias WHERE paciente_id=? AND activa=1 ORDER BY severidad DESC");
    $stmtAle->execute([$id]);
    $alergias = $stmtAle->fetchAll();
} catch (Exception $e) { $alergias = []; }

// Últimos resultados de estudio
$resultados = [];
try {
    $stmtRes = $db->prepare("SELECT * FROM resultados_estudio WHERE paciente_id=? ORDER BY fecha_estudio DESC LIMIT 3");
    $stmtRes->execute([$id]);
    $resultados = $stmtRes->fetchAll();
} catch (Exception $e) { $resultados = []; }

// Último signo vital
$sv = [];
try {
    $stmtSV = $db->prepare("SELECT * FROM evolucion_signos WHERE paciente_id=? ORDER BY fecha DESC, id DESC LIMIT 1");
    $stmtSV->execute([$id]);
    $sv = $stmtSV->fetch() ?: [];
} catch (Exception $e) { $sv = []; }

// Último resumen de consulta
$resumen = [];
try {
    $stmtRC = $db->prepare("SELECT * FROM resumen_consulta WHERE paciente_id=? ORDER BY fecha DESC LIMIT 1");
    $stmtRC->execute([$id]);
    $resumen = $stmtRC->fetch() ?: [];
} catch (Exception $e) { $resumen = []; }
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if (isset($_GET['exito'])): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Paciente registrado correctamente.</div>
<?php endif; ?>

<!-- ====== ENCABEZADO DEL PACIENTE ====== -->
<div class="paciente-header mb-4">
    <div style="display:flex;align-items:center;gap:16px;">
        <div class="paciente-avatar-lg"><?= strtoupper(substr($paciente['nombre'],0,1).substr($paciente['apellido_paterno'],0,1)) ?></div>
        <div>
            <div class="paciente-nombre"><?= htmlspecialchars($nombreCompleto) ?></div>
            <div class="paciente-expediente"><i class="fa-solid fa-folder"></i> <?= htmlspecialchars($paciente['numero_expediente']) ?></div>
            <div class="paciente-meta">
                <span><i class="fa-solid fa-cake-candles"></i> <?= $edad ?> años (<?= date('d/m/Y', strtotime($paciente['fecha_nacimiento'])) ?>)</span>
                <span><i class="fa-solid fa-venus-mars"></i> <?= ucfirst($paciente['sexo']) ?></span>
                <?php if ($paciente['curp']): ?><span><i class="fa-solid fa-id-card"></i> <?= htmlspecialchars($paciente['curp']) ?></span><?php endif; ?>
                <span><i class="fa-solid fa-shield-halved"></i> <?= htmlspecialchars($paciente['derechohabiencia'] ?? '—') ?></span>
            </div>
            <?php if (!empty($alergias)): ?>
            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:6px;">
                <?php foreach ($alergias as $al): ?>
                <span class="badge badge-red" style="font-size:11px;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    ALERGIA: <?= htmlspecialchars($al['alergeno']) ?>
                    <?php if ($al['severidad'] === 'anafilaxia'): ?> ANAFILAXIA<?php endif; ?>
                </span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="seleccionar_historial.php?paciente_id=<?= $id ?>" class="btn btn-primary">
            <i class="fa-solid fa-file-medical"></i> Nuevo historial
        </a>
        <a href="resultados_estudio.php?paciente_id=<?= $id ?>" class="btn btn-secondary">
            <i class="fa-solid fa-flask-vial"></i> Estudios
        </a>
        <a href="evolucion.php?paciente_id=<?= $id ?>" class="btn btn-secondary">
            <i class="fa-solid fa-chart-line"></i> Evolución
        </a>
        <a href="resumen_consulta.php?paciente_id=<?= $id ?>" class="btn btn-secondary">
            <i class="fa-solid fa-file-lines"></i> Resumen
        </a>
        <a href="importar_pdf.php?paciente_id=<?= $id ?>" class="btn btn-secondary">
            <i class="fa-solid fa-file-import"></i> Importar PDF
        </a>
        <a href="editar_paciente.php?id=<?= $id ?>" class="btn btn-secondary">
            <i class="fa-solid fa-pen"></i> Editar
        </a>
    </div>
</div>

<!-- ====== VISTA DE EMERGENCIA Y RESUMEN ====== -->
<?php
// Obtener línea de tiempo de historia_clinica_general
$timeline_hcg = [];
try {
    $stmtT = $db->prepare("SELECT fecha_elaboracion, motivo_consulta, diagnostico, ef_ta_sistolica, ef_ta_diastolica, ef_fc, ef_spo2, created_at, app_medicamentos_actuales, app_cirugias_previas FROM historia_clinica_general WHERE paciente_id=? ORDER BY created_at DESC LIMIT 5");
    $stmtT->execute([$id]);
    $timeline_hcg = $stmtT->fetchAll();
} catch(Exception $e) {}

$ultimaConsulta = $timeline_hcg[0] ?? null;
?>
<div class="card mb-4" style="border:none;background:linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);box-shadow:0 8px 30px rgba(0,0,0,0.04);border-radius:16px;overflow:hidden;">
    <div style="background:var(--danger, #dc2626);color:#fff;padding:12px 24px;display:flex;align-items:center;gap:12px;">
        <i class="fa-solid fa-truck-medical" style="font-size:20px;"></i>
        <div>
            <div style="font-weight:700;font-size:14px;letter-spacing:1px;text-transform:uppercase;">Panel Crítico de Emergencia</div>
            <div style="font-size:11px;opacity:0.9;">Información vital resumida del expediente médico</div>
        </div>
    </div>
    
    <div class="card-body" style="padding:24px;">
        <div style="display:grid;grid-template-columns:300px 1fr;gap:30px;">
            
            <!-- Datos Críticos -->
            <div style="display:flex;flex-direction:column;gap:16px;">
                <div style="background:#fef2f2;border:1px solid #fecaca;padding:16px;border-radius:12px;">
                    <div style="font-size:11px;font-weight:800;color:#dc2626;text-transform:uppercase;margin-bottom:8px;"><i class="fa-solid fa-triangle-exclamation"></i> Alergias Registradas</div>
                    <?php if(!empty($alergias)): ?>
                        <div style="display:flex;flex-direction:column;gap:6px;">
                            <?php foreach($alergias as $al): ?>
                                <div style="font-size:14px;font-weight:600;color:#991b1b;">• <?= htmlspecialchars($al['alergeno']) ?> <?= $al['severidad']==='anafilaxia'?'<span class="badge badge-red" style="font-size:10px;">ANAFILAXIA</span>':'' ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="font-size:13px;color:#7f1d1d;">Sin alergias registradas</div>
                    <?php endif; ?>
                </div>

                <div style="background:#fff7ed;border:1px solid #fed7aa;padding:16px;border-radius:12px;">
                    <div style="font-size:11px;font-weight:800;color:#ea580c;text-transform:uppercase;margin-bottom:8px;"><i class="fa-solid fa-pills"></i> Tratamiento Actual</div>
                    <div style="font-size:13px;color:#9a3412;line-height:1.5;">
                        <?= !empty($ultimaConsulta['app_medicamentos_actuales']) ? htmlspecialchars($ultimaConsulta['app_medicamentos_actuales']) : 'Ninguno registrado en la última consulta.' ?>
                    </div>
                </div>

                <div style="background:#f8fafc;border:1px solid #e2e8f0;padding:16px;border-radius:12px;">
                    <div style="font-size:11px;font-weight:800;color:#475569;text-transform:uppercase;margin-bottom:8px;"><i class="fa-solid fa-user-doctor"></i> Antecedentes Quirúrgicos</div>
                    <div style="font-size:13px;color:#334155;line-height:1.5;">
                        <?= !empty($ultimaConsulta['app_cirugias_previas']) ? htmlspecialchars($ultimaConsulta['app_cirugias_previas']) : 'Sin registro de cirugías previas.' ?>
                    </div>
                </div>
            </div>

            <!-- Línea de Tiempo de Consultas -->
            <div>
                <div style="font-size:14px;font-weight:700;color:var(--text);margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                    <i class="fa-solid fa-timeline" style="color:var(--primary);"></i> Línea de Tiempo General
                </div>
                
                <?php if(empty($timeline_hcg)): ?>
                    <div class="empty-state" style="padding:20px;"><i class="fa-solid fa-clipboard"></i><p>Aún no hay historiales clínicos generales registrados para este paciente.</p></div>
                <?php else: ?>
                    <div style="position:relative;padding-left:16px;">
                        <div style="position:absolute;left:3px;top:10px;bottom:10px;width:2px;background:#e2e8f0;"></div>
                        
                        <?php foreach($timeline_hcg as $idx => $hist): ?>
                        <div style="position:relative;margin-bottom:20px;padding-left:20px;">
                            <div style="position:absolute;left:-21px;top:4px;width:12px;height:12px;border-radius:50%;background:<?= $idx===0?'var(--primary)':'#cbd5e1' ?>;border:3px solid #fff;box-shadow:0 0 0 1px <?= $idx===0?'var(--primary)':'#cbd5e1' ?>;"></div>
                            
                            <div style="background:#fff;border:1px solid var(--border);border-radius:10px;padding:14px;box-shadow:0 2px 8px rgba(0,0,0,0.02);">
                                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;">
                                    <div style="font-weight:700;font-size:14px;color:var(--primary);"><?= date('d/m/Y', strtotime($hist['created_at'])) ?></div>
                                    <div style="font-size:11px;background:#f1f5f9;padding:2px 8px;border-radius:4px;color:#64748b;font-weight:600;">
                                        TA: <?= $hist['ef_ta_sistolica'].'/'.$hist['ef_ta_diastolica'] ?> | FC: <?= $hist['ef_fc'] ?> | SpO2: <?= $hist['ef_spo2'] ?>%
                                    </div>
                                </div>
                                <div style="font-size:13px;color:var(--text);margin-bottom:4px;"><strong>Motivo:</strong> <?= htmlspecialchars($hist['motivo_consulta'] ?? 'Sin especificar') ?></div>
                                <div style="font-size:13px;color:var(--text-muted);"><strong>Dx:</strong> <span style="background:#fefce8;padding:2px 4px;border-radius:4px;color:#a16207;"><?= htmlspecialchars(substr($hist['diagnostico'] ?? 'N/A', 0, 120)) ?>...</span></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>

<!-- ====== LAYOUT PRINCIPAL ====== -->
<div style="display:grid;grid-template-columns:280px 1fr;gap:20px;">

    <!-- Columna izquierda -->
    <div style="display:flex;flex-direction:column;gap:16px;">

        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fa-solid fa-id-card"></i> Datos Personales</span>
                <a href="editar_paciente.php?id=<?= $id ?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-pen"></i></a>
            </div>
            <div class="card-body" style="font-size:13px;display:flex;flex-direction:column;gap:10px;">
                <?php
                $datos_p = [
                    ['Teléfono',     $paciente['telefono_celular'] ?: ($paciente['telefono_casa'] ?? '')],
                    ['Email',        $paciente['email'] ?? ''],
                    ['Domicilio',    implode(', ', array_filter([$paciente['calle'] ?? '', $paciente['numero_exterior'] ?? '', $paciente['colonia'] ?? '', $paciente['municipio'] ?? '', $paciente['estado'] ?? '']))],
                    ['CP',           $paciente['cp'] ?? ''],
                    ['Ocupación',    $paciente['ocupacion'] ?? ''],
                    ['Escolaridad',  $paciente['escolaridad'] ?? ''],
                    ['Estado Civil', ucfirst($paciente['estado_civil'] ?? '')],
                    ['NSS',          $paciente['nss'] ?? ''],
                ];
                foreach ($datos_p as $item):
                    $lbl = $item[0]; $val = $item[1];
                    if (!$val) continue; ?>
                <div>
                    <div style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;"><?= $lbl ?></div>
                    <div><?= htmlspecialchars($val) ?></div>
                </div>
                <?php endforeach; ?>

                <?php if (!empty($paciente['contacto_emergencia_nombre'])): ?>
                <div style="border-top:1px solid var(--border);padding-top:10px;">
                    <div style="font-size:10px;font-weight:700;color:var(--danger);text-transform:uppercase;letter-spacing:.05em;"><i class="fa-solid fa-triangle-exclamation"></i> Emergencia</div>
                    <div><?= htmlspecialchars($paciente['contacto_emergencia_nombre']) ?></div>
                    <div style="color:var(--text-muted);font-size:12px;"><?= htmlspecialchars($paciente['contacto_emergencia_parentesco'] ?? '') ?> · <?= htmlspecialchars($paciente['contacto_emergencia_telefono'] ?? '') ?></div>
                </div>
                <?php endif; ?>

                <?php if (!empty($paciente['medico_nombre'])): ?>
                <div style="border-top:1px solid var(--border);padding-top:10px;">
                    <div style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;">Médico tratante</div>
                    <div>Dr. <?= htmlspecialchars($paciente['medico_nombre'].' '.$paciente['medico_ap']) ?></div>
                    <div style="font-size:12px;color:var(--text-muted);"><?= htmlspecialchars($paciente['medico_especialidad'] ?? '') ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Citas -->
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fa-regular fa-calendar"></i> Citas</span>
                <a href="citas.php?nueva=1&paciente_id=<?= $id ?>" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus"></i></a>
            </div>
            <div class="card-body" style="padding:0;">
                <?php if (empty($citas)): ?>
                <div class="empty-state" style="padding:20px;"><i class="fa-regular fa-calendar-xmark"></i><p style="margin:6px 0 0;">Sin citas</p></div>
                <?php else: ?>
                <?php foreach ($citas as $c):
                    $badges = ['pendiente'=>'badge-yellow','confirmada'=>'badge-green','cancelada'=>'badge-red','completada'=>'badge-blue']; ?>
                <div style="padding:10px 14px;border-bottom:1px solid var(--border);font-size:12px;">
                    <div style="display:flex;justify-content:space-between;">
                        <span style="font-weight:600;"><?= date('d/m/Y', strtotime($c['fecha'])) ?> <?= substr($c['hora'],0,5) ?></span>
                        <span class="badge <?= isset($badges[$c['estado']]) ? $badges[$c['estado']] : 'badge-gray' ?>"><?= ucfirst($c['estado']) ?></span>
                    </div>
                    <?php if (!empty($c['motivo'])): ?><div style="color:var(--text-muted);margin-top:2px;"><?= htmlspecialchars($c['motivo']) ?></div><?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Columna derecha -->
    <div style="display:flex;flex-direction:column;gap:16px;">

        <!-- Historiales clínicos -->
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fa-solid fa-folder-open"></i> Historiales Clínicos</span>
                <a href="seleccionar_historial.php?paciente_id=<?= $id ?>" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus"></i> Nuevo</a>
            </div>
            <div class="card-body" style="padding:12px;">
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:10px;">
                <?php foreach ($historiales as $key => $h): ?>
                <div class="historial-card" style="--card-color:<?= $h['info']['color'] ?>;">
                    <div class="historial-card-barra"></div>
                    <div class="historial-card-icono"><i class="fa-solid <?= $h['info']['icono'] ?>"></i></div>
                    <div class="historial-card-nombre"><?= $h['info']['nombre'] ?></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:6px;">
                        <span class="badge <?= $h['cantidad']>0 ? 'badge-green' : 'badge-gray' ?>" style="font-size:11px;">
                            <?= $h['cantidad'] ?> registro<?= $h['cantidad']!==1?'s':'' ?>
                        </span>
                        <div style="display:flex;gap:4px;">
                            <?php if ($h['cantidad'] > 0): ?>
                            <a href="ver_historial.php?tipo=<?= $key ?>&id=<?= $h['registros'][0]['id'] ?>&paciente_id=<?= $id ?>" class="btn btn-sm btn-secondary" style="padding:3px 7px;font-size:10px;" title="Ver último">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="../controlador/DescargarPDF.php?tipo=<?= $key ?>&id=<?= $h['registros'][0]['id'] ?>&paciente_id=<?= $id ?>" class="btn btn-sm btn-secondary" style="padding:3px 7px;font-size:10px;" title="PDF">
                                <i class="fa-solid fa-file-pdf"></i>
                            </a>
                            <?php endif; ?>
                            <a href="seleccionar_historial.php?paciente_id=<?= $id ?>&tipo=<?= $key ?>" class="btn btn-sm btn-primary" style="padding:3px 7px;font-size:10px;" title="Nuevo">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                    <?php if (!empty($h['registros'])): ?>
                    <div style="font-size:10px;color:var(--text-muted);margin-top:4px;">Último: <?= date('d/m/Y', strtotime($h['registros'][0]['created_at'])) ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Últimos resultados -->
        <?php if (!empty($resultados)): ?>
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fa-solid fa-flask-vial"></i> Últimos resultados de estudios</span>
                <a href="resultados_estudio.php?paciente_id=<?= $id ?>" class="btn btn-sm btn-primary">Ver todos</a>
            </div>
            <div class="card-body" style="padding:0;">
                <?php foreach ($resultados as $r): ?>
                <div style="padding:12px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;">
                    <div style="width:34px;height:34px;border-radius:8px;background:#f0f4ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--primary);">
                        <i class="fa-solid fa-flask-vial"></i>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600;font-size:13px;"><?= htmlspecialchars($r['nombre_estudio']) ?></div>
                        <div style="font-size:12px;color:var(--text-muted);"><?= date('d/m/Y', strtotime($r['fecha_estudio'])) ?><?= !empty($r['institucion']) ? ' · '.$r['institucion'] : '' ?></div>
                    </div>
                    <a href="../controlador/DescargarPDF.php?tipo=resultado&id=<?= $r['id'] ?>&paciente_id=<?= $id ?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-file-pdf"></i></a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Último resumen de consulta -->
        <?php if ($resumen): ?>
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fa-solid fa-file-lines"></i> Último resumen de consulta</span>
                <a href="resumen_consulta.php?paciente_id=<?= $id ?>" class="btn btn-sm btn-primary">Ver todos</a>
            </div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div>
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Fecha</div>
                        <div><?= date('d/m/Y', strtotime($resumen['fecha'])) ?> · <?= htmlspecialchars($resumen['motivo'] ?? '') ?></div>
                    </div>
                    <?php if (!empty($resumen['diagnostico'])): ?>
                    <div>
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Diagnóstico</div>
                        <div><?= htmlspecialchars($resumen['diagnostico']) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($resumen['cuidados'])): ?>
                    <div style="grid-column:1/-1;">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Cuidados indicados</div>
                        <div style="background:#f8fafc;border-radius:8px;padding:10px 12px;font-size:13px;"><?= nl2br(htmlspecialchars($resumen['cuidados'])) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($resumen['proximos_pasos'])): ?>
                    <div style="grid-column:1/-1;">
                        <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:4px;">Próximos pasos</div>
                        <div><?= nl2br(htmlspecialchars($resumen['proximos_pasos'])) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
