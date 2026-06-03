<?php
$titulo_pagina = 'Historia Clínica General';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../modelo/Paciente.php';
require_once __DIR__ . '/../../modelo/conexion.php';

$paciente_id = (int)($_GET['paciente_id'] ?? 0);
if (!$paciente_id) { header('Location: ../seleccionar_historial.php'); exit; }

$pacModel = new Paciente();
$paciente = $pacModel->obtenerPorId($paciente_id);
if (!$paciente) { header('Location: ../pacientes.php'); exit; }


// Solo el médico asignado, su secretaria o un admin pueden acceder a este expediente
$esAdmin      = in_array($_SESSION['usuario_rol'], ['admin','admin_supremo']);
$esSecretaria = ($_SESSION['usuario_rol'] === 'secretaria');
$medicoSesion = $esSecretaria ? ($_SESSION['medico_asignado_id'] ?? 0) : $_SESSION['usuario_id'];
if (!$esAdmin && (int)($paciente['medico_id'] ?? 0) !== (int)$medicoSesion) {
    header('Location: ../../paginas/pacientes.php'); exit;
}
$db  = Conexion::getInstance()->getConexion();
$nac = new DateTime($paciente['fecha_nacimiento']);
$edad = $nac->diff(new DateTime())->y;

// Cargar AHF existentes del paciente
$ahf = $db->prepare("SELECT * FROM antecedentes_heredo_familiares WHERE paciente_id=? ORDER BY enfermedad");
$ahf->execute([$paciente_id]);
$ahf_lista = $ahf->fetchAll();

// Cargar APNP existentes
$apnp_stmt = $db->prepare("SELECT * FROM antecedentes_no_patologicos WHERE paciente_id=? LIMIT 1");
$apnp_stmt->execute([$paciente_id]);
$apnp = $apnp_stmt->fetch() ?: [];

// Alergias existentes
$ale_stmt = $db->prepare("SELECT * FROM alergias WHERE paciente_id=? AND activa=1");
$ale_stmt->execute([$paciente_id]);
$alergias = $ale_stmt->fetchAll();
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<?php include __DIR__ . '/../../includes/paciente_contexto.php'; ?>

<!-- Encabezado del paciente en el formulario -->
<div class="card mb-6 historial-banner hb-general">
        <div class="historial-banner-icon">
            <i class="fa-solid fa-file-medical"></i>
        </div>
        <div>
            <div class="historial-banner-title">Historia Clínica General</div>
            <div class="historial-banner-sub">
                <?= htmlspecialchars($paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno']??'')) ?>
                — <?= $edad ?> años — Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?>
            </div>
        </div>
        <div style="margin-left:auto;" class="historial-banner-sub">NOM-004-SSA3-2012</div>
</div>

<div class="card">
<div class="card-body">
<form action="../../controlador/GuardarHistorial.php" method="POST">
    <input type="hidden" name="tipo_historial"    value="historia_clinica_general">
    <input type="hidden" name="paciente_id"       value="<?= $paciente_id ?>">
    <input type="hidden" name="fecha_elaboracion" value="<?= date('Y-m-d') ?>">

    <!-- 1. MOTIVO DE CONSULTA -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-comment-medical"></i> 1. Motivo de Consulta</div>
        <div class="form-group">
            <label>Motivo principal <span class="required">*</span></label>
            <textarea name="motivo_consulta" rows="2" required placeholder="Describa el motivo de la consulta..."></textarea>
        </div>
    </div>

    <!-- 2. ESCALA DE DOLOR -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-face-dizzy"></i> 2. Escala de Dolor</div>
        <div class="escala-dolor-wrapper">
            <label style="font-size:13px;color:var(--text-muted);margin-bottom:10px;display:block;">Nivel de dolor (0 = sin dolor, 10 = dolor insoportable)</label>
            <div class="escala-dolor-btns">
                <?php for ($i = 0; $i <= 10; $i++):
                    $color = $i <= 3 ? '#16a34a' : ($i <= 6 ? '#f59e0b' : '#dc2626');
                ?>
                <button type="button" class="dolor-btn" data-val="<?= $i ?>" style="--dolor-color:<?= $color ?>;" onclick="seleccionarDolor(<?= $i ?>)">
                    <?= $i ?>
                </button>
                <?php endfor; ?>
            </div>
            <input type="hidden" name="escala_dolor" id="input-dolor" value="">
            <div id="dolor-label" class="dolor-label-texto"></div>
        </div>
        <div class="form-grid form-grid-2" style="margin-top:14px;">
            <div class="form-group">
                <label>Tipo de dolor</label>
                <select name="tipo_dolor">
                    <option value="">— Sin dolor —</option>
                    <option>Punzante</option><option>Opresivo</option><option>Quemante</option>
                    <option>Cólico</option><option>Sordo</option><option>Pulsátil</option><option>Otro</option>
                </select>
            </div>
            <div class="form-group">
                <label>Ubicación del dolor</label>
                <input type="text" name="ubicacion_dolor" placeholder="Ej: Epigastrio, hemitórax derecho...">
            </div>
        </div>
    </div>

    <!-- 3. AHF CON ACORDEÓN POR FAMILIAR -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-dna"></i> 3. Antecedentes Heredo-Familiares</div>

        <!-- AHF ya registrados -->
        <?php if (!empty($ahf_lista)): ?>
        <div class="ahf-lista" style="margin-bottom:14px;">
            <?php foreach ($ahf_lista as $a): ?>
            <div class="ahf-tag">
                <i class="fa-solid fa-user-group"></i>
                <strong><?= htmlspecialchars($a['enfermedad']) ?></strong>
                — <?= str_replace('_',' ', $a['familiar']) ?>
                <?php if ($a['descripcion']): ?><span style="color:var(--text-muted);">(<?= htmlspecialchars($a['descripcion']) ?>)</span><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Acordeón por familiar -->
        <div class="ahf-acordeon">
            <?php
            $familiares = [
                'madre'           => ['Madre',           'fa-person-dress'],
                'padre'           => ['Padre',           'fa-person'],
                'abuelo_paterno'  => ['Abuelo Paterno',  'fa-person'],
                'abuela_paterna'  => ['Abuela Paterna',  'fa-person-dress'],
                'abuelo_materno'  => ['Abuelo Materno',  'fa-person'],
                'abuela_materna'  => ['Abuela Materna',  'fa-person-dress'],
                'hermano'         => ['Hermano',         'fa-person'],
                'hermana'         => ['Hermana',         'fa-person-dress'],
                'otro'            => ['Otro familiar',   'fa-users'],
            ];
            foreach ($familiares as $val => [$lbl, $ico]):
            ?>
            <div class="ahf-item">
                <button type="button" class="ahf-toggle" onclick="toggleAhf('ahf-<?= $val ?>')">
                    <i class="fa-solid <?= $ico ?>"></i> <?= $lbl ?>
                    <i class="fa-solid fa-chevron-down ahf-chevron"></i>
                </button>
                <div class="ahf-panel" id="ahf-<?= $val ?>">
                    <div class="form-grid form-grid-2" style="padding:14px;">
                        <div class="form-group">
                            <label>Enfermedad / padecimiento</label>
                            <input type="text" name="ahf[<?= $val ?>][enfermedad]" placeholder="Ej: Diabetes, Hipertensión, Cáncer...">
                        </div>
                        <div class="form-group">
                            <label>Descripción adicional</label>
                            <input type="text" name="ahf[<?= $val ?>][descripcion]" placeholder="Detalles opcionales">
                        </div>
                        <input type="hidden" name="ahf[<?= $val ?>][familiar]" value="<?= $val ?>">
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="form-group" style="margin-top:10px;">
            <label>Notas generales AHF</label>
            <textarea name="ahf_notas" rows="2" placeholder="Observaciones generales sobre antecedentes heredofamiliares..."></textarea>
        </div>
    </div>

    <!-- 4. APNP CON CANTIDAD Y TIEMPO -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-person"></i> 4. Antecedentes Personales No Patológicos</div>
        <div class="form-grid form-grid-2">

            <!-- Tabaquismo -->
            <div class="apnp-bloque">
                <label class="checkbox-item apnp-check">
                    <input type="checkbox" name="tabaquismo" id="chk-tab" onchange="toggleApnp('panel-tab',this)">
                    <strong>Tabaquismo</strong>
                </label>
                <div class="apnp-panel" id="panel-tab" style="display:none;">
                    <div class="form-group">
                        <label>Cantidad</label>
                        <input type="text" name="tabaquismo_cantidad" placeholder="Ej: 5 cigarros/día" value="<?= htmlspecialchars($apnp['tabaquismo_cantidad'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Tiempo de consumo</label>
                        <input type="text" name="tabaquismo_tiempo" placeholder="Ej: 10 años" value="<?= htmlspecialchars($apnp['tabaquismo_tiempo'] ?? '') ?>">
                    </div>
                    <label class="checkbox-item"><input type="checkbox" name="tabaquismo_ex" <?= !empty($apnp['tabaquismo_ex'])?'checked':'' ?>> Ex-fumador</label>
                </div>
            </div>

            <!-- Alcoholismo -->
            <div class="apnp-bloque">
                <label class="checkbox-item apnp-check">
                    <input type="checkbox" name="alcoholismo" id="chk-alc" onchange="toggleApnp('panel-alc',this)">
                    <strong>Alcoholismo</strong>
                </label>
                <div class="apnp-panel" id="panel-alc" style="display:none;">
                    <div class="form-group">
                        <label>Tipo de bebida</label>
                        <input type="text" name="alcoholismo_tipo" placeholder="Ej: Cerveza, destilados..." value="<?= htmlspecialchars($apnp['alcoholismo_tipo'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Cantidad</label>
                        <input type="text" name="alcoholismo_cantidad" placeholder="Ej: 2 cervezas/semana" value="<?= htmlspecialchars($apnp['alcoholismo_cantidad'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Tiempo de consumo</label>
                        <input type="text" name="alcoholismo_tiempo" placeholder="Ej: 5 años" value="<?= htmlspecialchars($apnp['alcoholismo_tiempo'] ?? '') ?>">
                    </div>
                    <label class="checkbox-item"><input type="checkbox" name="alcoholismo_ex" <?= !empty($apnp['alcoholismo_ex'])?'checked':'' ?>> Ex-consumidor</label>
                </div>
            </div>

            <!-- Toxicomanías -->
            <div class="apnp-bloque">
                <label class="checkbox-item apnp-check">
                    <input type="checkbox" name="toxicomanias" id="chk-tox" onchange="toggleApnp('panel-tox',this)">
                    <strong>Toxicomanías</strong>
                </label>
                <div class="apnp-panel" id="panel-tox" style="display:none;">
                    <div class="form-group">
                        <label>Sustancia</label>
                        <input type="text" name="toxicomanias_cual" placeholder="Ej: Cannabis, cocaína..." value="<?= htmlspecialchars($apnp['toxicomanias_cual'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Cantidad</label>
                        <input type="text" name="toxicomanias_cantidad" placeholder="Ej: Diario" value="<?= htmlspecialchars($apnp['toxicomanias_cantidad'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Tiempo de consumo</label>
                        <input type="text" name="toxicomanias_tiempo" placeholder="Ej: 2 años" value="<?= htmlspecialchars($apnp['toxicomanias_tiempo'] ?? '') ?>">
                    </div>
                    <label class="checkbox-item"><input type="checkbox" name="toxicomanias_ex" <?= !empty($apnp['toxicomanias_ex'])?'checked':'' ?>> Ex-consumidor</label>
                </div>
            </div>

            <!-- Otros hábitos -->
            <div class="apnp-bloque">
                <div style="font-size:13px;font-weight:600;margin-bottom:8px;">Otros hábitos</div>
                <div class="form-group">
                    <label>Alimentación</label>
                    <input type="text" name="alimentacion" placeholder="Descripción de dieta habitual" value="<?= htmlspecialchars($apnp['alimentacion'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Actividad física</label>
                    <input type="text" name="actividad_fisica" placeholder="Frecuencia y tipo de ejercicio" value="<?= htmlspecialchars($apnp['actividad_fisica'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- 5. ALERGIAS -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-triangle-exclamation"></i> 5. Alergias</div>

        <?php if (!empty($alergias)): ?>
        <div class="alergias-actuales" style="margin-bottom:14px;">
            <?php foreach ($alergias as $al): ?>
            <span class="badge badge-red" style="margin:2px;font-size:12px;padding:5px 10px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <?= htmlspecialchars($al['alergeno']) ?>
                (<?= $al['tipo'] ?> — <?= $al['severidad'] ?>)
            </span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div id="alergias-container">
            <div class="alergia-fila form-grid form-grid-4" style="margin-bottom:8px;">
                <div class="form-group">
                    <label>Alérgeno</label>
                    <input type="text" name="alergias[0][alergeno]" placeholder="Ej: Penicilina, Polen...">
                </div>
                <div class="form-group">
                    <label>Tipo</label>
                    <select name="alergias[0][tipo]">
                        <option value="medicamento">Medicamento</option>
                        <option value="alimento">Alimento</option>
                        <option value="ambiental">Ambiental</option>
                        <option value="material">Material</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Reacción</label>
                    <input type="text" name="alergias[0][reaccion]" placeholder="Ej: Urticaria, anafilaxia...">
                </div>
                <div class="form-group">
                    <label>Severidad</label>
                    <select name="alergias[0][severidad]">
                        <option value="leve">Leve</option>
                        <option value="moderada">Moderada</option>
                        <option value="grave">Grave</option>
                        <option value="anafilaxia">Anafilaxia</option>
                    </select>
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="agregarAlergia()">
            <i class="fa-solid fa-plus"></i> Agregar otra alergia
        </button>
    </div>

    <!-- 6. APP -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-notes-medical"></i> 6. Antecedentes Personales Patológicos</div>
        <div class="checkbox-group mb-4">
            <label class="checkbox-item"><input type="checkbox" name="app_diabetes">      Diabetes Mellitus</label>
            <label class="checkbox-item"><input type="checkbox" name="app_hipertension">  Hipertensión Arterial</label>
            <label class="checkbox-item"><input type="checkbox" name="app_asma">          Asma / EPOC</label>
            <label class="checkbox-item"><input type="checkbox" name="app_transfusiones"> Transfusiones previas</label>
        </div>
        <div class="form-grid form-grid-2">
            <div class="form-group"><label>Cirugías previas</label><textarea name="app_cirugias_previas" rows="2"></textarea></div>
            <div class="form-group"><label>Hospitalizaciones</label><textarea name="app_hospitalizaciones_previas" rows="2"></textarea></div>
            <div class="form-group"><label>Traumatismos (fracturas/accidentes)</label><textarea name="app_traumatismos" rows="2"></textarea></div>
            <div class="form-group"><label>Medicamentos actuales</label><textarea name="app_medicamentos_actuales" rows="2" placeholder="Nombre, dosis, frecuencia..."></textarea></div>
            <div class="form-group"><label>Otros antecedentes</label><textarea name="app_otros" rows="2"></textarea></div>
        </div>
    </div>

    <?php if (strtolower($paciente['sexo']) === 'femenino'): ?>
    <!-- AGO (Antecedentes Gineco-Obstétricos) -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-venus"></i> Antecedentes Gineco-Obstétricos (AGO)</div>
        <div class="form-grid form-grid-4">
            <div class="form-group"><label>Menarca (edad)</label><input type="text" name="ago_menarca" placeholder="Ej: 12 años"></div>
            <div class="form-group"><label>FUM (Fecha Última Menstruación)</label><input type="date" name="ago_fum"></div>
            <div class="form-group"><label>Gestas</label><input type="number" name="ago_gestas" min="0"></div>
            <div class="form-group"><label>Partos</label><input type="number" name="ago_partos" min="0"></div>
            <div class="form-group"><label>Cesáreas</label><input type="number" name="ago_cesareas" min="0"></div>
            <div class="form-group"><label>Abortos</label><input type="number" name="ago_abortos" min="0"></div>
            <div class="form-group col-2"><label>Método Anticonceptivo</label><input type="text" name="ago_anticonceptivos" placeholder="Ej: DIU, Implante, Ninguno..."></div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 7. PADECIMIENTO ACTUAL -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-stethoscope"></i> 7. Padecimiento Actual</div>
        <div class="form-group">
            <textarea name="padecimiento_actual" rows="4" placeholder="Inicio, evolución, síntomas acompañantes, factores que modifican el padecimiento..."></textarea>
        </div>
    </div>

    <!-- 7.5. INTERROGATORIO POR APARATOS Y SISTEMAS -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-clipboard-list"></i> Interrogatorio por Aparatos y Sistemas</div>
        <div class="form-grid form-grid-2">
            <div class="form-group"><label>Respiratorio</label><textarea name="ias_respiratorio" rows="2" placeholder="Tos, disnea, cianosis..."></textarea></div>
            <div class="form-group"><label>Cardiovascular</label><textarea name="ias_cardiovascular" rows="2" placeholder="Dolor precordial, palpitaciones, edemas..."></textarea></div>
            <div class="form-group"><label>Gastrointestinal</label><textarea name="ias_digestivo" rows="2" placeholder="Náuseas, vómitos, diarrea, constipación..."></textarea></div>
            <div class="form-group"><label>Genitourinario</label><textarea name="ias_genitourinario" rows="2" placeholder="Disuria, poliuria, hematuria..."></textarea></div>
            <div class="form-group"><label>Endocrino</label><textarea name="ias_endocrino" rows="2" placeholder="Polidipsia, polifagia, intolerancia al frío/calor..."></textarea></div>
            <div class="form-group"><label>Nervioso</label><textarea name="ias_neurologico" rows="2" placeholder="Cefalea, mareos, convulsiones..."></textarea></div>
            <div class="form-group"><label>Psiquiátrico</label><textarea name="ias_psiquiatrico" rows="2" placeholder="Ansiedad, depresión, alteraciones del sueño..."></textarea></div>
            <div class="form-group"><label>Musculoesquelético</label><textarea name="ias_musculoesqueletico" rows="2" placeholder="Dolor articular, debilidad, mialgias..."></textarea></div>
        </div>
    </div>

    <!-- 8. EXPLORACIÓN FÍSICA -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-heart-pulse"></i> 8. Signos Vitales y Exploración</div>
        <div class="form-grid form-grid-4">
            <div class="form-group"><label>Peso (kg)</label><input type="number" step="0.1" name="ef_peso"></div>
            <div class="form-group"><label>Talla (m o cm)</label><input type="number" step="0.01" name="ef_talla" id="ef_talla" oninput="calcIMC()"></div>
            <div class="form-group"><label>IMC</label><input type="number" step="0.01" name="ef_imc" id="ef_imc" readonly style="background:#f8fafc;"></div>
            <div class="form-group"><label>Temperatura °C</label><input type="number" step="0.1" name="ef_temperatura"></div>
            <div class="form-group"><label>TA Sistólica</label><input type="number" name="ef_ta_sistolica"></div>
            <div class="form-group"><label>TA Diastólica</label><input type="number" name="ef_ta_diastolica"></div>
            <div class="form-group"><label>FC (lpm)</label><input type="number" name="ef_fc"></div>
            <div class="form-group"><label>FR (rpm)</label><input type="number" name="ef_fr"></div>
            <div class="form-group"><label>SpO2 (%)</label><input type="number" step="0.1" name="ef_spo2"></div>
            <div class="form-group"><label>Glucosa (mg/dL)</label><input type="number" step="0.1" name="ef_glucosa"></div>
            <div class="form-group"><label>Perímetro abd. (cm)</label><input type="number" step="0.1" name="ef_perimetro_abdominal"></div>
            <div class="form-group"><label>Perímetro cef. (cm)</label><input type="number" step="0.1" name="ef_perimetro_cefalico"></div>
        </div>
        <div class="form-grid form-grid-2" style="margin-top:10px;">
            <div class="form-group"><label>Hábitus exterior</label><textarea name="ef_habitus_exterior" rows="2"></textarea></div>
            <div class="form-group"><label>Cabeza y cuello</label><textarea name="ef_cabeza_cuello" rows="2"></textarea></div>
            <div class="form-group"><label>Tórax</label><textarea name="ef_torax" rows="2"></textarea></div>
            <div class="form-group"><label>Abdomen</label><textarea name="ef_abdomen" rows="2"></textarea></div>
            <div class="form-group"><label>Extremidades</label><textarea name="ef_extremidades" rows="2"></textarea></div>
            <div class="form-group"><label>Neurológico</label><textarea name="ef_neurologico" rows="2"></textarea></div>
        </div>
    </div>

    <!-- 9. DIAGNÓSTICO Y PLAN -->
    <div class="form-section">
        <div class="form-section-title"><i class="fa-solid fa-clipboard-check"></i> 9. Diagnóstico y Plan Terapéutico</div>
        <div class="form-grid form-grid-2">
            <div class="form-group full">
                <label>Diagnóstico <span class="required">*</span></label>
                <textarea name="diagnostico" rows="3" required placeholder="Diagnóstico principal y diferenciales..."></textarea>
            </div>
            <div class="form-group"><label>Código CIE-10</label><input type="text" name="cie10_codigo" placeholder="Ej: E11.9"></div>
            <div class="form-group"><label>Pronóstico</label><input type="text" name="pronostico"></div>
            <div class="form-group full"><label>Plan terapéutico</label><textarea name="plan_terapeutico" rows="3"></textarea></div>
        </div>
    </div>

    <div class="form-action-bar">
        <a href="../paciente.php?id=<?= $paciente_id ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
        <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Guardar Historia Clínica</button>
    </div>

</form>
</div>
</div>

<script>
var contadorAlergias = 1;

// Agrega una fila más de alergia
function agregarAlergia() {
    var i = contadorAlergias++;
    var html = '<div class="alergia-fila form-grid form-grid-4" style="margin-bottom:8px;">' +
        '<div class="form-group"><input type="text" name="alergias['+i+'][alergeno]" placeholder="Alérgeno"></div>' +
        '<div class="form-group"><select name="alergias['+i+'][tipo]"><option value="medicamento">Medicamento</option><option value="alimento">Alimento</option><option value="ambiental">Ambiental</option><option value="material">Material</option><option value="otro">Otro</option></select></div>' +
        '<div class="form-group"><input type="text" name="alergias['+i+'][reaccion]" placeholder="Reacción"></div>' +
        '<div class="form-group"><select name="alergias['+i+'][severidad]"><option value="leve">Leve</option><option value="moderada">Moderada</option><option value="grave">Grave</option><option value="anafilaxia">Anafilaxia</option></select></div>' +
        '</div>';
    document.getElementById('alergias-container').insertAdjacentHTML('beforeend', html);
}

// Abre/cierra panel del familiar en AHF
function toggleAhf(id) {
    var panel = document.getElementById(id);
    var abierto = panel.style.display !== 'none';
    panel.style.display = abierto ? 'none' : 'block';
    var btn = panel.previousElementSibling;
    btn.querySelector('.ahf-chevron').style.transform = abierto ? '' : 'rotate(180deg)';
}

// Muestra/oculta panel de hábito
function toggleApnp(id, chk) {
    document.getElementById(id).style.display = chk.checked ? 'block' : 'none';
}

// Selecciona nivel de dolor y colorea el botón
var labelesDolor = ['Sin dolor','Muy leve','Leve','Leve-moderado','Moderado','Moderado','Moderado-intenso','Intenso','Muy intenso','Severo','Insoportable'];
function seleccionarDolor(val) {
    document.getElementById('input-dolor').value = val;
    document.querySelectorAll('.dolor-btn').forEach(function(b) {
        b.classList.toggle('dolor-btn-activo', parseInt(b.dataset.val) === val);
    });
    document.getElementById('dolor-label').textContent = val + ' — ' + labelesDolor[val];
}

// Calcula IMC automáticamente
function calcIMC() {
    var peso  = parseFloat(document.querySelector('[name="ef_peso"]').value);
    var talla = parseFloat(document.getElementById('ef_talla').value);
    if (peso > 0 && talla > 0) {
        var tallaM = talla > 3 ? talla / 100 : talla;
        document.getElementById('ef_imc').value = (peso / (tallaM * tallaM)).toFixed(2);
    }
}
document.querySelector('[name="ef_peso"]').addEventListener('input', calcIMC);
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
