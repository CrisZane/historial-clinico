<?php
$titulo_pagina = 'Evolución del Paciente';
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

// Obtener signos vitales ordenados por fecha
$registros = [];
try {
    $stmt = $db->prepare("SELECT * FROM evolucion_signos WHERE paciente_id=? ORDER BY fecha ASC, id ASC");
    $stmt->execute([$paciente_id]);
    $registros = $stmt->fetchAll();
} catch (Exception $e) { $registros = []; }

// Preparar datos para Chart.js
$fechas = $ta_s = $ta_d = $fc_data = $glucosa_data = $dolor_data = $peso_data = [];
foreach ($registros as $r) {
    $fechas[]       = date('d/m/Y', strtotime($r['fecha']));
    $ta_s[]         = $r['ta_sistolica']  ? (int)$r['ta_sistolica']  : null;
    $ta_d[]         = $r['ta_diastolica'] ? (int)$r['ta_diastolica'] : null;
    $fc_data[]      = $r['fc']            ? (int)$r['fc']            : null;
    $glucosa_data[] = $r['glucosa']       ? (float)$r['glucosa']     : null;
    $dolor_data[]   = $r['escala_dolor']  !== null ? (int)$r['escala_dolor'] : null;
    $peso_data[]    = $r['peso']          ? (float)$r['peso']        : null;
}

$msg = $_GET['msg'] ?? '';
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<?php if ($msg === 'ok'): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Registro guardado.</div>
<?php endif; ?>

<!-- Encabezado del paciente -->
<div class="paciente-header mb-4">
    <div style="display:flex;align-items:center;gap:14px;">
        <div class="paciente-avatar-lg"><?= strtoupper(substr($paciente['nombre'],0,1).substr($paciente['apellido_paterno'],0,1)) ?></div>
        <div>
            <div class="paciente-nombre"><?= htmlspecialchars($paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno']??'')) ?></div>
            <div class="paciente-expediente"><i class="fa-solid fa-folder"></i> <?= $paciente['numero_expediente'] ?> — <?= $edad ?> años</div>
        </div>
    </div>
    <a href="paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver al expediente</a>
</div>

<div class="layout-main-sidebar">

    <!-- Gráficas -->
    <div style="display:flex;flex-direction:column;gap:20px;">

        <?php if (count($registros) < 2): ?>
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fa-solid fa-chart-line"></i>
                    <p>Se necesitan al menos 2 registros para mostrar la gráfica de evolución.</p>
                </div>
            </div>
        </div>
        <?php else: ?>

        <!-- Tensión Arterial -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa-solid fa-heart-pulse"></i> Tensión Arterial (mmHg)</span></div>
            <div class="card-body"><canvas id="chartTA" height="100"></canvas></div>
        </div>

        <!-- Frecuencia cardíaca + Glucosa -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-heart"></i> Frec. Cardíaca (lpm)</span></div>
                <div class="card-body"><canvas id="chartFC" height="140"></canvas></div>
            </div>
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-droplet"></i> Glucosa (mg/dL)</span></div>
                <div class="card-body"><canvas id="chartGlucosa" height="140"></canvas></div>
            </div>
        </div>

        <!-- Dolor + Peso -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-face-dizzy"></i> Escala de Dolor (0-10)</span></div>
                <div class="card-body"><canvas id="chartDolor" height="140"></canvas></div>
            </div>
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-weight-scale"></i> Peso (kg)</span></div>
                <div class="card-body"><canvas id="chartPeso" height="140"></canvas></div>
            </div>
        </div>

        <?php endif; ?>
    </div>

    <!-- Panel derecho: registrar nuevo signo vital + tabla -->
    <div style="display:flex;flex-direction:column;gap:16px;">

        <!-- Formulario nuevo registro -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa-solid fa-plus"></i> Registrar signos vitales</span></div>
            <div class="card-body">
                <form action="../controlador/GuardarSignosVitales.php" method="POST">
                    <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">
                    <div class="form-group"><label>Fecha</label><input type="date" name="fecha" value="<?= date('Y-m-d') ?>"></div>
                    <div class="form-group"><label>TA Sistólica</label><input type="number" name="ta_sistolica" placeholder="mmHg"></div>
                    <div class="form-group"><label>TA Diastólica</label><input type="number" name="ta_diastolica" placeholder="mmHg"></div>
                    <div class="form-group"><label>FC (lpm)</label><input type="number" name="fc"></div>
                    <div class="form-group"><label>FR (rpm)</label><input type="number" name="fr"></div>
                    <div class="form-group"><label>Temperatura °C</label><input type="number" step="0.1" name="temperatura"></div>
                    <div class="form-group"><label>SpO2 (%)</label><input type="number" step="0.1" name="spo2"></div>
                    <div class="form-group"><label>Glucosa (mg/dL)</label><input type="number" step="0.1" name="glucosa"></div>
                    <div class="form-group"><label>Peso (kg)</label><input type="number" step="0.1" name="peso"></div>
                    <div class="form-group">
                        <label>Dolor (0-10)</label>
                        <input type="range" name="escala_dolor" min="0" max="10" step="1" value="0"
                               oninput="document.getElementById('dolor-val').textContent=this.value">
                        <div style="text-align:center;font-weight:700;color:var(--primary);" id="dolor-val">0</div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
                </form>
            </div>
        </div>

        <!-- Últimos registros en tabla -->
        <?php if (!empty($registros)): ?>
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa-solid fa-table"></i> Últimos registros</span></div>
            <div class="card-body" style="padding:0;overflow-x:auto;">
                <table class="data-table" style="font-size:12px;">
                    <thead><tr><th>Fecha</th><th>TA</th><th>FC</th><th>Gluc.</th><th>Dolor</th></tr></thead>
                    <tbody>
                    <?php foreach (array_slice(array_reverse($registros), 0, 8) as $r): ?>
                    <tr>
                        <td><?= date('d/m', strtotime($r['fecha'])) ?></td>
                        <td><?= $r['ta_sistolica'] ? $r['ta_sistolica'].'/'.$r['ta_diastolica'] : '—' ?></td>
                        <td><?= $r['fc'] ?? '—' ?></td>
                        <td><?= $r['glucosa'] ?? '—' ?></td>
                        <td><?= $r['escala_dolor'] !== null ? $r['escala_dolor'].'/10' : '—' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php if (count($registros) >= 2): ?>
<script>
var fechas   = <?= json_encode($fechas) ?>;
var ta_s     = <?= json_encode($ta_s) ?>;
var ta_d     = <?= json_encode($ta_d) ?>;
var fc       = <?= json_encode($fc_data) ?>;
var glucosa  = <?= json_encode($glucosa_data) ?>;
var dolor    = <?= json_encode($dolor_data) ?>;
var peso     = <?= json_encode($peso_data) ?>;

var opts = { responsive:true, plugins:{ legend:{position:'top'} }, scales:{ y:{ beginAtZero:false } } };

// TA
new Chart(document.getElementById('chartTA'), {
    type:'line',
    data:{ labels:fechas, datasets:[
        { label:'Sistólica', data:ta_s, borderColor:'#dc2626', backgroundColor:'rgba(220,38,38,.1)', tension:.3, fill:true },
        { label:'Diastólica', data:ta_d, borderColor:'#2563eb', backgroundColor:'rgba(37,99,235,.1)', tension:.3, fill:true }
    ]},
    options: Object.assign({}, opts, { plugins:{ legend:{position:'top'}, annotation:{
        annotations:{ lineAlta:{ type:'line', yMin:140, yMax:140, borderColor:'rgba(220,38,38,.4)', borderWidth:1, borderDash:[4,4], label:{content:'Límite HTA',display:true,position:'end'} } }
    }}})
});

// FC
new Chart(document.getElementById('chartFC'), {
    type:'line',
    data:{ labels:fechas, datasets:[{ label:'FC', data:fc, borderColor:'#dc2626', tension:.3, fill:false }]},
    options: opts
});

// Glucosa
new Chart(document.getElementById('chartGlucosa'), {
    type:'line',
    data:{ labels:fechas, datasets:[{ label:'Glucosa', data:glucosa, borderColor:'#f59e0b', backgroundColor:'rgba(245,158,11,.1)', tension:.3, fill:true }]},
    options: opts
});

// Dolor
new Chart(document.getElementById('chartDolor'), {
    type:'bar',
    data:{ labels:fechas, datasets:[{ label:'Dolor', data:dolor, backgroundColor: dolor.map(function(v){
        if (v===null) return 'transparent';
        return v<=3 ? '#16a34a' : v<=6 ? '#f59e0b' : '#dc2626';
    })}]},
    options: Object.assign({}, opts, { scales:{ y:{ min:0, max:10 }}})
});

// Peso
new Chart(document.getElementById('chartPeso'), {
    type:'line',
    data:{ labels:fechas, datasets:[{ label:'Peso (kg)', data:peso, borderColor:'#7c3aed', backgroundColor:'rgba(124,58,237,.1)', tension:.3, fill:true }]},
    options: opts
});
</script>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
