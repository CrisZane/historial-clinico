<?php
/**
 * DescargarPDF.php
 * Genera un PDF de cualquier historial o resultado usando HTML + CSS via ob_get_clean()
 * No requiere librerías externas — usa la salida HTML limpia y el encabezado Content-Type correcto.
 * En producción se puede reemplazar por mPDF o TCPDF para mejor soporte.
 */
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/conexion.php';

$tipo        = $_GET['tipo']        ?? '';
$id          = (int)($_GET['id']    ?? 0);
$paciente_id = (int)($_GET['paciente_id'] ?? 0);

if (!$tipo || (!$id && $tipo !== 'expediente_completo')) { die('Parámetros inválidos.'); }

$db       = Conexion::getInstance()->getConexion();
$pacModel = new Paciente();
$paciente = $pacModel->obtenerPorId($paciente_id);
if (!$paciente) { die('Paciente no encontrado.'); }

$esAdmin = tieneRol('admin','admin_supremo');
$esSecretaria = tieneRol('secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : ($_SESSION['usuario_id'] ?? 0);
if (!$esAdmin && (int)($paciente['medico_id'] ?? 0) !== (int)$medicoSesion) {
    die('Sin autorizacion para ver este expediente.');
}

$nac  = new DateTime($paciente['fecha_nacimiento']);
$edad = $nac->diff(new DateTime())->y;

// Obtener datos según el tipo
$datos   = [];
$titulo  = '';
$icono   = '';

if ($tipo === 'resultado') {
    $stmt = $db->prepare("SELECT r.*, u.nombre as doc_nombre, u.apellido_paterno as doc_ap, u.cedula_profesional, u.especialidad FROM resultados_estudio r LEFT JOIN usuarios u ON r.medico_id=u.id WHERE r.id=?");
    $stmt->execute([$id]);
    $datos  = $stmt->fetch();
    $titulo = 'Resultado: ' . ($datos['nombre_estudio'] ?? '');
    $icono  = '';
} else if ($tipo === 'expediente_completo') {
    $titulo = 'Expediente Clínico Completo';
    $icono = '';

    // Obtener alergias
    $stmtAle = $db->prepare("SELECT * FROM alergias WHERE paciente_id=? AND activa=1");
    $stmtAle->execute([$paciente_id]);
    $datos['alergias'] = $stmtAle->fetchAll();

    // Obtener último historial clínico general
    $stmtHC = $db->prepare("SELECT * FROM historia_clinica_general WHERE paciente_id=? ORDER BY created_at DESC LIMIT 1");
    $stmtHC->execute([$paciente_id]);
    $datos['hcg'] = $stmtHC->fetch() ?: [];

    // Datos del médico principal del paciente
    $stmtM = $db->prepare("SELECT nombre, apellido_paterno, cedula_profesional, especialidad, nombre_clinica, numero_consultorio, direccion_clinica FROM usuarios WHERE id=?");
    $stmtM->execute([$paciente['medico_id'] ?? 0]);
    $medico = $stmtM->fetch() ?: [];
} else {
    $histModel = new Historial();
    $datos     = $histModel->obtenerPorId($tipo, $id);
    $titulo    = Historial::$tipos[$tipo]['nombre'] ?? ucfirst($tipo);
    $icono     = '';

    // Datos del médico
    $stmtM = $db->prepare("SELECT nombre, apellido_paterno, cedula_profesional, especialidad, nombre_clinica, numero_consultorio, direccion_clinica FROM usuarios WHERE id=?");
    $stmtM->execute([$datos['medico_id'] ?? 0]);
    $medico = $stmtM->fetch() ?: [];
}

$nombreCompleto = $paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno']??'');

// Función helper para mostrar campo
function campo($lbl, $val, $class = '') {
    if (!$val && $val !== '0') return '';
    return '<div class="campo '.$class.'"><span class="campo-lbl">'.$lbl.'</span><span class="campo-val">'.htmlspecialchars($val).'</span></div>';
}
function campoBig($lbl, $val) {
    if (!$val) return '';
    return '<div class="campo-big"><div class="campo-lbl">'.$lbl.'</div><div class="campo-texto">'.nl2br(htmlspecialchars($val)).'</div></div>';
}

// Header PDF
header('Content-Type: text/html; charset=UTF-8');
// Para forzar impresión directa descomenta:
// header('Content-Type: application/pdf');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($titulo) ?></title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Inter', sans-serif; font-size:12px; color:#334155; background:#f8fafc; }
  .page { max-width:850px; margin:20px auto; padding:40px; background:#fff; box-shadow:0 10px 25px rgba(0,0,0,0.05); border-radius:4px; }

  /* Encabezado membrete */
  .membrete { display:flex; justify-content:space-between; align-items:flex-start; border-bottom:3px solid #0f172a; padding-bottom:20px; margin-bottom:24px; }
  .membrete-logo { font-size:28px; font-weight:800; color:#0f172a; letter-spacing:-0.5px; }
  .membrete-subtitulo { font-size:12px; color:#64748b; font-weight:500; margin-top:2px; }
  .membrete-medico { text-align:right; font-size:12px; line-height:1.6; color:#475569; }
  .membrete-medico strong { font-size:14px; color:#0f172a; font-weight:700; }

  /* Título del documento */
  .doc-titulo { background:#f1f5f9; color:#0f172a; padding:12px 20px; border-radius:6px; font-size:15px; font-weight:800; margin-bottom:24px; text-transform:uppercase; letter-spacing:0.05em; text-align:center; border:1px solid #e2e8f0; }

  /* Datos del paciente */
  .paciente-bloque { background:#ffffff; border:2px solid #e2e8f0; border-radius:8px; padding:16px 20px; margin-bottom:30px; display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px 16px; }
  .paciente-dato { font-size:13px; color:#0f172a; font-weight:500; }
  .paciente-dato span:first-child { font-weight:700; color:#64748b; display:block; font-size:10px; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:2px; }

  /* Secciones del historial */
  .seccion { margin-bottom:24px; }
  .seccion-titulo { font-size:13px; font-weight:800; color:#0f172a; border-bottom:2px solid #e2e8f0; padding-bottom:6px; margin-bottom:12px; text-transform:uppercase; letter-spacing:.05em; }

  /* Campos */
  .campos-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px 24px; }
  .campos-grid-3 { grid-template-columns:1fr 1fr 1fr; }
  .campo { display:flex; align-items:center; border-bottom:1px dashed #e2e8f0; padding-bottom:4px; }
  .campo-lbl { font-weight:600; color:#64748b; white-space:nowrap; width:140px; font-size:11px; text-transform:uppercase; }
  .campo-val { color:#0f172a; font-weight:500; flex:1; text-align:right; }
  .campo-big { margin-bottom:12px; }
  .campo-big .campo-lbl { display:block; font-weight:700; color:#64748b; font-size:11px; text-transform:uppercase; margin-bottom:4px; letter-spacing:0.02em; }
  .campo-big .campo-texto { color:#334155; line-height:1.6; text-align:justify; }

  /* Escala de dolor */
  .dolor-barra { display:flex; gap:4px; margin-top:6px; align-items:center; }
  .dolor-caja { width:28px; height:24px; border-radius:4px; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; color:#fff; }

  /* Firma */
  .firma-bloque { margin-top:60px; display:flex; justify-content:center; }
  .firma-linea { text-align:center; border-top:1px solid #0f172a; padding-top:8px; min-width:280px; font-size:12px; color:#475569; line-height:1.5; }
  .firma-linea strong { color:#0f172a; font-size:14px; }

  /* Footer página */
  .footer-doc { margin-top:40px; padding-top:16px; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; font-size:10px; color:#94a3b8; font-weight:500; }

  /* Print */
  @media print {
    body { background:#fff; margin:0; padding:0; }
    .page { box-shadow:none; margin:0; padding:10mm; max-width:100%; border-radius:0; }
    .no-print { display:none !important; }
    @page { margin:0; }
  }
  .no-print { text-align:center; padding:20px; background:#1e293b; color:#fff; position:sticky; top:0; z-index:100; box-shadow:0 4px 6px rgba(0,0,0,0.1); }
  .btn-print { background:#2563eb; color:#fff; border:none; padding:12px 28px; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; margin-right:12px; transition:background 0.2s; }
  .btn-print:hover { background:#1d4ed8; }
  .btn-back  { background:#475569; color:#fff; border:none; padding:12px 28px; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; transition:background 0.2s; }
  .btn-back:hover { background:#334155; }
</style>
</head>
<body>

<div class="no-print">
    <button class="btn-print" onclick="window.print()">Imprimir / Guardar PDF</button>
    <button class="btn-back"  onclick="history.back()">← Regresar</button>
</div>

<div class="page">

    <!-- Membrete -->
    <div class="membrete">
        <div>
            <div class="membrete-logo">SIHC</div>
            <div class="membrete-subtitulo">Sistema Integral de Historial Clínico</div>
            <?php if (!empty($medico['nombre_clinica'])): ?>
            <div class="membrete-subtitulo" style="margin-top:2px;"><?= htmlspecialchars($medico['nombre_clinica']) ?><?= !empty($medico['numero_consultorio']) ? ' — Consultorio '.$medico['numero_consultorio'] : '' ?></div>
            <?php endif; ?>
        </div>
        <div class="membrete-medico">
            <?php if (!empty($medico)): ?>
            <strong>Dr. <?= htmlspecialchars($medico['nombre'].' '.$medico['apellido_paterno']) ?></strong><br>
            <?= htmlspecialchars($medico['especialidad'] ?? 'Medicina General') ?><br>
            <?php if ($medico['cedula_profesional']): ?>Cédula: <?= htmlspecialchars($medico['cedula_profesional']) ?><br><?php endif; ?>
            <?php elseif (!empty($datos['doc_nombre'])): ?>
            <strong>Dr. <?= htmlspecialchars($datos['doc_nombre'].' '.$datos['doc_ap']) ?></strong><br>
            <?= htmlspecialchars($datos['especialidad'] ?? '') ?><br>
            <?php if ($datos['cedula_profesional']): ?>Cédula: <?= htmlspecialchars($datos['cedula_profesional']) ?><br><?php endif; ?>
            <?php endif; ?>
            Fecha: <?= date('d/m/Y') ?>
        </div>
    </div>

    <!-- Título del documento -->
    <div class="doc-titulo">
        <?= $icono ?> <?= htmlspecialchars($titulo) ?>
    </div>

    <!-- Datos del paciente -->
    <div class="paciente-bloque">
        <div class="paciente-dato"><span>Paciente</span><?= htmlspecialchars($nombreCompleto) ?></div>
        <div class="paciente-dato"><span>Expediente</span><?= htmlspecialchars($paciente['numero_expediente']) ?></div>
        <div class="paciente-dato"><span>Fecha nac. / Edad</span><?= date('d/m/Y', strtotime($paciente['fecha_nacimiento'])) ?> — <?= $edad ?> años</div>
        <div class="paciente-dato"><span>Sexo</span><?= ucfirst($paciente['sexo']) ?></div>
        <?php if ($paciente['curp']): ?><div class="paciente-dato"><span>CURP</span><?= htmlspecialchars($paciente['curp']) ?></div><?php endif; ?>
        <div class="paciente-dato"><span>Derechohabiencia</span><?= htmlspecialchars($paciente['derechohabiencia'] ?? '—') ?></div>
    </div>

    <?php if ($tipo === 'expediente_completo'): ?>
    <!-- Resumen General del Expediente -->
    <?php
    $histModel2 = new Historial();
    $resumen = $histModel2->obtenerHistorialesPaciente($paciente_id);
    $tieneRegistros = false;
    foreach ($resumen as $r) { if ($r['cantidad'] > 0) { $tieneRegistros = true; break; } }
    if ($tieneRegistros): ?>
    <div class="seccion">
        <div class="seccion-titulo">Resumen General del Expediente</div>
        <table style="width:100%;border-collapse:collapse;font-size:11px;margin-bottom:14px;">
            <tr style="background:#1a56db;color:#fff;">
                <th style="padding:6px 10px;text-align:left;">Tipo</th>
                <th style="padding:6px 10px;text-align:center;">Cantidad</th>
                <th style="padding:6px 10px;text-align:left;">Ultimo registro</th>
            </tr>
            <?php foreach ($resumen as $key => $r):
                if ($r['cantidad'] === 0) continue;
                $ultimo = !empty($r['registros'][0]['created_at']) ? date('d/m/Y', strtotime($r['registros'][0]['created_at'])) : '—';
            ?>
            <tr style="border-bottom:1px solid #e2e8f0;">
                <td style="padding:5px 10px;"><?= htmlspecialchars($r['info']['nombre']) ?></td>
                <td style="padding:5px 10px;text-align:center;"><?= $r['cantidad'] ?></td>
                <td style="padding:5px 10px;"><?= $ultimo ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php endif; ?>

    <!-- Alergias -->
    <?php if (!empty($datos['alergias'])): ?>
    <div class="seccion">
        <div class="seccion-titulo" style="color:#dc2626;border-bottom-color:#fca5a5;">Alergias Activas</div>
        <div class="campos-grid campos-grid-3">
            <?php foreach ($datos['alergias'] as $al): ?>
                <div class="campo" style="background:#fef2f2;padding:6px;border-radius:4px;border:1px solid #fecaca;display:block;">
                    <strong style="color:#b91c1c;display:block;margin-bottom:2px;"><?= htmlspecialchars($al['alergeno']) ?></strong>
                    <div style="font-size:10px;color:#7f1d1d;"><?= $al['tipo'] ?> — <?= $al['severidad'] ?></div>
                    <?php if(!empty($al['reaccion'])): ?><div style="font-size:10px;color:#7f1d1d;margin-top:2px;">Reacción: <?= htmlspecialchars($al['reaccion']) ?></div><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Última Historia Clínica General -->
    <?php if (!empty($datos['hcg'])): $hcg = $datos['hcg']; ?>
    <div class="seccion">
        <div class="seccion-titulo">Última Historia Clínica General (<?= date('d/m/Y', strtotime($hcg['created_at'])) ?>)</div>
        <div class="campos-grid">
            <?= campo('Motivo Consulta', $hcg['motivo_consulta'] ?? '') ?>
            <?= campo('Diagnóstico', $hcg['diagnostico'] ?? '') ?>
            <?= campo('CIE-10', $hcg['cie10_codigo'] ?? '') ?>
        </div>
        
        <div style="margin-top:12px;">
            <div style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:6px;text-transform:uppercase;">Signos Vitales</div>
            <div class="campos-grid campos-grid-3" style="background:#f8fafc;padding:10px;border-radius:6px;border:1px solid #e2e8f0;">
                <?= campo('Peso (kg)', $hcg['ef_peso'] ?? '') ?>
                <?= campo('Talla (m)', $hcg['ef_talla'] ?? '') ?>
                <?= campo('Temp (°C)', $hcg['ef_temperatura'] ?? '') ?>
                <?= campo('TA Sistólica', $hcg['ef_ta_sistolica'] ?? '') ?>
                <?= campo('TA Diastólica', $hcg['ef_ta_diastolica'] ?? '') ?>
                <?= campo('Frec. Cardíaca', $hcg['ef_fc'] ?? '') ?>
                <?= campo('Frec. Resp.', $hcg['ef_fr'] ?? '') ?>
                <?= campo('SpO2 (%)', $hcg['ef_spo2'] ?? '') ?>
                <?= campo('Glucosa', $hcg['ef_glucosa'] ?? '') ?>
            </div>
        </div>

        <div style="margin-top:12px;">
            <?= campoBig('Padecimiento Actual', $hcg['padecimiento_actual'] ?? '') ?>
            <?= campoBig('Plan Terapéutico', $hcg['plan_terapeutico'] ?? '') ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>


    <?php if ($tipo === 'resultado'): ?>
    <!-- ===== RESULTADO DE ESTUDIO ===== -->
    <div class="seccion">
        <div class="seccion-titulo">Datos del estudio</div>
        <div class="campos-grid">
            <?= campo('Nombre', $datos['nombre_estudio']) ?>
            <?= campo('Fecha', date('d/m/Y', strtotime($datos['fecha_estudio']))) ?>
            <?= campo('Institución', $datos['institucion']) ?>
        </div>
    </div>

    <?php if ($datos['resultados_json']): ?>
    <div class="seccion">
        <div class="seccion-titulo">Resultados</div>
        <div class="campos-grid campos-grid-3">
        <?php
        $lab = json_decode($datos['resultados_json'], true) ?: [];
        foreach ($lab as $k => $v):
            echo campo(ucfirst(str_replace('_',' ',$k)), $v);
        endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?= campoBig('Resultados (texto)', $datos['resultados_texto']) ?>
    <?= campoBig('Hallazgos', $datos['hallazgos']) ?>
    <?= campoBig('Impresión diagnóstica', $datos['impresion_diagnostica']) ?>
    <?= campoBig('Interpretación del médico tratante', $datos['interpretacion_medico']) ?>
    <?= campoBig('Conducta a seguir', $datos['conducta']) ?>

    <?php elseif ($tipo === 'historia_clinica_general'): ?>
    <!-- ===== HISTORIA CLÍNICA GENERAL ===== -->

    <?php if ($datos['escala_dolor'] !== null): ?>
    <div class="seccion">
        <div class="seccion-titulo">Escala de Dolor</div>
        <div class="dolor-barra">
        <?php for ($i = 0; $i <= 10; $i++):
            $activo = (int)$datos['escala_dolor'] === $i;
            $bg = $i <= 3 ? '#16a34a' : ($i <= 6 ? '#f59e0b' : '#dc2626');
            $opacity = $activo ? '1' : '0.25';
        ?>
        <div class="dolor-caja" style="background:<?= $bg ?>;opacity:<?= $opacity ?>;<?= $activo ? 'transform:scale(1.15);' : '' ?>"><?= $i ?></div>
        <?php endfor; ?>
        <span style="margin-left:10px;font-weight:700;"><?= $datos['escala_dolor'] ?>/10 — <?= $datos['tipo_dolor'] ?? '' ?></span>
        <?php if ($datos['ubicacion_dolor'] ?? ''): ?>
        <span style="color:#64748b;margin-left:6px;">• <?= htmlspecialchars($datos['ubicacion_dolor']) ?></span>
        <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?= campoBig('Motivo de consulta', $datos['motivo_consulta'] ?? '') ?>
    <?= campoBig('Padecimiento actual', $datos['padecimiento_actual'] ?? '') ?>

    <?php if (!empty($datos['ahf_notas']) || !empty($datos['app_diabetes'])): ?>
    <div class="seccion">
        <div class="seccion-titulo">Antecedentes</div>
        <?= campoBig('AHF — Notas', $datos['ahf_notas'] ?? '') ?>
        <?php
        $apps = [];
        if (!empty($datos['app_diabetes']))     $apps[] = 'Diabetes Mellitus';
        if (!empty($datos['app_hipertension'])) $apps[] = 'Hipertensión Arterial';
        if (!empty($datos['app_asma']))         $apps[] = 'Asma/EPOC';
        if (!empty($datos['app_transfusiones']))$apps[] = 'Transfusiones previas';
        if ($apps) echo campo('APP', implode(', ', $apps));
        ?>
        <?= campoBig('Cirugías previas', $datos['app_cirugias_previas'] ?? '') ?>
        <?= campoBig('Medicamentos actuales', $datos['app_medicamentos'] ?? '') ?>
    </div>
    <?php endif; ?>

    <div class="seccion">
        <div class="seccion-titulo">Signos Vitales</div>
        <div class="campos-grid campos-grid-3">
            <?= campo('Peso', $datos['ef_peso'] ? $datos['ef_peso'].' kg' : '') ?>
            <?= campo('Talla', $datos['ef_talla'] ? $datos['ef_talla'].' cm' : '') ?>
            <?= campo('IMC', $datos['ef_imc']) ?>
            <?= campo('TA', ($datos['ef_ta_sistolica'] && $datos['ef_ta_diastolica']) ? $datos['ef_ta_sistolica'].'/'.$datos['ef_ta_diastolica'].' mmHg' : '') ?>
            <?= campo('FC', $datos['ef_fc'] ? $datos['ef_fc'].' lpm' : '') ?>
            <?= campo('FR', $datos['ef_fr'] ? $datos['ef_fr'].' rpm' : '') ?>
            <?= campo('Temperatura', $datos['ef_temperatura'] ? $datos['ef_temperatura'].' °C' : '') ?>
            <?= campo('SpO2', $datos['ef_spo2'] ? $datos['ef_spo2'].' %' : '') ?>
            <?= campo('Glucosa', $datos['ef_glucosa'] ? $datos['ef_glucosa'].' mg/dL' : '') ?>
        </div>
    </div>

    <?= campoBig('Exploración — Hábitus exterior', $datos['ef_habitus_exterior'] ?? '') ?>
    <?= campoBig('Exploración — Tórax', $datos['ef_torax'] ?? '') ?>
    <?= campoBig('Exploración — Abdomen', $datos['ef_abdomen'] ?? '') ?>

    <div class="seccion">
        <div class="seccion-titulo">Diagnóstico y Plan Terapéutico</div>
        <?= campoBig('Diagnóstico', $datos['diagnostico'] ?? '') ?>
        <?= campo('CIE-10', $datos['cie10_codigo'] ?? '') ?>
        <?= campo('Pronóstico', $datos['pronostico'] ?? '') ?>
        <?= campoBig('Plan terapéutico', $datos['plan_terapeutico'] ?? '') ?>
    </div>

    <?php else: ?>
    <!-- ===== OTROS TIPOS (genérico) ===== -->
    <div class="seccion">
        <div class="seccion-titulo">Contenido del documento</div>
        <?php foreach ($datos as $k => $v):
            if (in_array($k, ['id','paciente_id','medico_id','created_at','updated_at'])) continue;
            if (!$v) continue;
            $lbl = ucwords(str_replace('_',' ',$k));
            if (strlen($v) > 80 || strpos($v,"\n") !== false):
                echo campoBig($lbl, $v);
            else:
                echo campo($lbl, $v);
            endif;
        endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Metodología / Fuente de Información -->
    <div class="seccion" style="margin-top: 30px; background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 4px solid #3b82f6;">
        <div class="seccion-titulo" style="border:none; margin-bottom: 6px; font-size: 11px; color: #1e3a8a;">Fuente de Información y Metodología Clínica</div>
        <div class="campo-texto" style="font-size: 10px; color: #475569; line-height: 1.5; text-align: justify;">
            La información clínica estructurada en el presente documento ha sido obtenida mediante interrogatorio directo (anamnesis), exploración física y/o el análisis retrospectivo de notas médicas, valoraciones y estudios previos aportados por el paciente. La estructuración y codificación de los datos se realiza en estricto apego a los lineamientos técnicos de la <strong>NOM-004-SSA3-2012, Del Expediente Clínico</strong>. El sistema procesa y clasifica los hallazgos clínicos asegurando la integridad, confidencialidad y continuidad de la atención médica.
        </div>
    </div>

    <!-- Firma -->
    <div class="firma-bloque">
        <div class="firma-linea">
            <?php if (!empty($medico)): ?>
            Dr. <?= htmlspecialchars($medico['nombre'].' '.$medico['apellido_paterno']) ?><br>
            <?= htmlspecialchars($medico['especialidad'] ?? 'Médico General') ?><br>
            <?php if ($medico['cedula_profesional']): ?>Cédula: <?= htmlspecialchars($medico['cedula_profesional']) ?><?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-doc">
        <span>SIHC — Sistema Integral de Historial Clínico</span>
        <span>Generado el <?= date('d/m/Y H:i') ?> · Expediente <?= htmlspecialchars($paciente['numero_expediente']) ?></span>
    </div>

</div><!-- fin page -->
</body>
</html>
