<?php
$titulo_pagina = 'Resultados de Estudios';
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

// Historial de resultados guardados
$stmt = $db->prepare("SELECT * FROM resultados_estudio WHERE paciente_id = ? ORDER BY fecha_estudio DESC");
$stmt->execute([$paciente_id]);
$resultados = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if ($msg === 'ok'): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Resultado guardado correctamente.</div>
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

<div class="layout-main-form-lg">

    <!-- Formulario nuevo resultado -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-flask-vial"></i> Registrar resultado de estudio</span></div>
        <div class="card-body">
            <form action="../controlador/GuardarResultado.php" method="POST">
                <input type="hidden" name="paciente_id" value="<?= $paciente_id ?>">

                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label>Tipo de estudio <span class="required">*</span></label>
                        <select name="tipo" required onchange="mostrarCampos(this.value)">
                            <option value="">Seleccionar...</option>
                            <optgroup label="Laboratorio">
                                <option value="biometria_hematica">Biometría Hemática</option>
                                <option value="quimica_sanguinea">Química Sanguínea</option>
                                <option value="perfil_lipidico">Perfil Lipídico</option>
                                <option value="examen_general_orina">Examen General de Orina</option>
                                <option value="cultivo">Cultivo y Antibiograma</option>
                                <option value="laboratorio_otro">Otro laboratorio</option>
                            </optgroup>
                            <optgroup label="Gabinete">
                                <option value="rx_torax">Rx Tórax</option>
                                <option value="rx_otro">Rx otro segmento</option>
                                <option value="ultrasonido">Ultrasonido</option>
                                <option value="tomografia">Tomografía (TAC)</option>
                                <option value="resonancia">Resonancia Magnética</option>
                                <option value="electrocardiograma">Electrocardiograma</option>
                                <option value="endoscopia">Endoscopía</option>
                                <option value="gabinete_otro">Otro gabinete</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nombre del estudio <span class="required">*</span></label>
                        <input type="text" name="nombre_estudio" required placeholder="Ej: BH completa, Rx columna lumbar...">
                    </div>
                    <div class="form-group">
                        <label>Fecha del estudio <span class="required">*</span></label>
                        <input type="date" name="fecha_estudio" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Laboratorio / Institución</label>
                        <input type="text" name="institucion" placeholder="Ej: Lab. del Parque, IMSS...">
                    </div>
                </div>

                <!-- Campos dinámicos según tipo -->
                <div id="campos-lab" class="campos-estudio">
                    <div class="form-section-title" style="margin-top:14px;"><i class="fa-solid fa-flask"></i> Resultados de Laboratorio</div>
                    <div id="tabla-lab">
                        <!-- Se llena con JS según tipo -->
                    </div>
                    <div class="form-group" style="margin-top:10px;">
                        <label>Resultados en texto libre (adicional)</label>
                        <textarea name="resultados_texto" rows="4" placeholder="Copie o escriba los resultados completos aquí..."></textarea>
                    </div>
                </div>

                <div id="campos-imagen" class="campos-estudio" style="display:none;">
                    <div class="form-section-title" style="margin-top:14px;"><i class="fa-solid fa-x-ray"></i> Interpretación del estudio de imagen</div>
                    <div class="form-group"><label>Hallazgos / Descripción</label><textarea name="hallazgos" rows="4" placeholder="Describa los hallazgos del estudio..."></textarea></div>
                    <div class="form-group"><label>Impresión diagnóstica</label><textarea name="impresion_diagnostica" rows="2"></textarea></div>
                    <div class="form-group"><label>Médico que interpreta</label><input type="text" name="medico_interpreta" placeholder="Nombre del radiólogo o especialista"></div>
                </div>

                <div class="form-group" style="margin-top:14px;">
                    <label>Interpretación del médico tratante</label>
                    <textarea name="interpretacion_medico" rows="3" placeholder="Su interpretación clínica y relación con el caso del paciente..."></textarea>
                </div>
                <div class="form-group">
                    <label>Conducta a seguir</label>
                    <textarea name="conducta" rows="2" placeholder="Cambio de tratamiento, nuevos estudios, referencia..."></textarea>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;border-top:1px solid var(--border);padding-top:14px;">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar resultado</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Historial de resultados -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Resultados anteriores</span></div>
        <div class="card-body" style="padding:0;">
            <?php if (empty($resultados)): ?>
            <div class="empty-state"><i class="fa-solid fa-flask"></i><p>Sin resultados registrados</p></div>
            <?php else: ?>
            <?php foreach ($resultados as $r): ?>
            <div class="resultado-item">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="resultado-icono">
                        <?php
                        $iconos = ['rx_torax'=>'fa-lungs','ultrasonido'=>'fa-wave-square','tomografia'=>'fa-brain',
                                   'resonancia'=>'fa-magnet','electrocardiograma'=>'fa-heart-pulse',
                                   'biometria_hematica'=>'fa-droplet','quimica_sanguinea'=>'fa-flask','perfil_lipidico'=>'fa-chart-simple'];
                        $ico = $iconos[$r['tipo']] ?? 'fa-flask-vial';
                        echo "<i class='fa-solid $ico'></i>";
                        ?>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:600;font-size:13px;"><?= htmlspecialchars($r['nombre_estudio']) ?></div>
                        <div style="font-size:12px;color:var(--text-muted);"><?= date('d/m/Y', strtotime($r['fecha_estudio'])) ?> · <?= htmlspecialchars($r['institucion'] ?? '') ?></div>
                    </div>
                    <a href="../controlador/DescargarPDF.php?tipo=resultado&id=<?= $r['id'] ?>&paciente_id=<?= $paciente_id ?>" class="btn btn-sm btn-secondary" title="Descargar PDF">
                        <i class="fa-solid fa-file-pdf"></i>
                    </a>
                </div>
                <?php if ($r['interpretacion_medico']): ?>
                <div style="font-size:12px;color:var(--text-muted);margin-top:6px;padding-top:6px;border-top:1px solid var(--border);">
                    <i class="fa-solid fa-comment-medical"></i> <?= htmlspecialchars(substr($r['interpretacion_medico'],0,120)) ?>...
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Muestra campos de laboratorio o imagen según el tipo seleccionado
var tiposImagen = ['rx_torax','rx_otro','ultrasonido','tomografia','resonancia','electrocardiograma','endoscopia','gabinete_otro'];

var camposLab = {
    'biometria_hematica': [
        ['Hemoglobina (g/dL)','hemoglobina'],['Hematocrito (%)','hematocrito'],['Leucocitos (/µL)','leucocitos'],
        ['Neutrófilos (%)','neutrofilos'],['Linfocitos (%)','linfocitos'],['Plaquetas (/µL)','plaquetas'],['VCM (fL)','vcm']
    ],
    'quimica_sanguinea': [
        ['Glucosa (mg/dL)','glucosa'],['Urea (mg/dL)','urea'],['Creatinina (mg/dL)','creatinina'],
        ['Ácido úrico (mg/dL)','acido_urico'],['TGO/AST (U/L)','tgo'],['TGP/ALT (U/L)','tgp'],['Bilirrubina total (mg/dL)','bilirrubina']
    ],
    'perfil_lipidico': [
        ['Colesterol total (mg/dL)','colesterol_total'],['HDL (mg/dL)','hdl'],['LDL (mg/dL)','ldl'],
        ['Triglicéridos (mg/dL)','trigliceridos'],['VLDL (mg/dL)','vldl']
    ],
    'examen_general_orina': [
        ['Color','color_orina'],['Aspecto','aspecto'],['pH','ph'],['Densidad','densidad'],
        ['Proteínas','proteinas'],['Glucosa','glucosa_orina'],['Sedimento','sedimento']
    ]
};

function mostrarCampos(tipo) {
    var esImagen = tiposImagen.indexOf(tipo) !== -1;
    document.getElementById('campos-lab').style.display    = esImagen ? 'none' : 'block';
    document.getElementById('campos-imagen').style.display = esImagen ? 'block' : 'none';

    var tablaLab = document.getElementById('tabla-lab');
    tablaLab.innerHTML = '';

    if (!esImagen && camposLab[tipo]) {
        var html = '<div class="form-grid form-grid-3" style="margin-bottom:10px;">';
        camposLab[tipo].forEach(function(c) {
            html += '<div class="form-group"><label>'+c[0]+'</label><input type="text" name="lab_'+c[1]+'" placeholder="Valor"></div>';
        });
        html += '</div>';
        tablaLab.innerHTML = html;
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
