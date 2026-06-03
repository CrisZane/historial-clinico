<?php
$titulo_pagina = 'Importar historial desde PDF';
require_once __DIR__ . '/../includes/auth.php';
requiereRol('medico','admin','admin_supremo','secretaria','enfermera');
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Historial.php';

$paciente_id = (int)($_GET['paciente_id'] ?? 0);
$paciente = null;
if ($paciente_id) {
    $paciente = (new Paciente())->obtenerPorId($paciente_id);
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if ($paciente): ?>
<div class="patient-info-bar">
    <i class="fa-solid fa-user" style="color:var(--primary);"></i>
    <strong>Paciente:</strong>
    <?= htmlspecialchars($paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno']??'')) ?>
    <span class="text-muted">(Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?>)</span>
    <a href="pacientes.php" style="margin-left:auto;color:var(--primary);font-size:12px;text-decoration:none;"><i class="fa-solid fa-arrows-rotate"></i> Cambiar</a>
</div>
<?php else: ?>
<div class="patient-warning-bar">
    <i class="fa-solid fa-triangle-exclamation" style="color:var(--warning);"></i>
    Selecciona un paciente antes de importar el PDF.
    <a href="pacientes.php" class="btn btn-primary btn-sm" style="margin-left:auto;">Buscar paciente</a>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">

    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-file-pdf" style="color:#d93025;"></i> Subir PDF del historial</span>
        </div>
        <div class="card-body">

            <div class="pdf-drop-zone" id="dropZone" onclick="document.getElementById('pdfInput').click()">
                <div id="dropContent">
                    <div class="pdf-drop-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                    <div class="pdf-drop-title">Arrastra el PDF aquí o haz clic</div>
                    <div class="pdf-drop-sub">Acepta historiales clínicos, notas médicas, resultados de laboratorio, etc.</div>
                </div>
                <div id="dropSelected" style="display:none;">
                    <i class="fa-solid fa-file-pdf" style="font-size:36px;color:#d93025;margin-bottom:8px;"></i>
                    <div id="fileName" style="font-weight:700;font-size:14px;color:var(--text);"></div>
                    <div id="fileSize" style="font-size:12px;color:var(--text-muted);margin-top:4px;"></div>
                </div>
            </div>
            <input type="file" id="pdfInput" accept=".pdf" style="display:none;">

            <button id="btnAnalizar" class="btn btn-primary" style="width:100%;margin-top:16px;justify-content:center;" disabled onclick="analizarPDF()">
                <i class="fa-solid fa-cloud-arrow-up"></i> Subir archivo
            </button>
        </div>
    </div>

    <!-- UI Modal-style Results -->
    <div class="card" id="resultadoCard" style="display:none; overflow:hidden; grid-column: 1 / -1; margin-top:20px;">
        <div style="background:linear-gradient(to right, #eff6ff, #ffffff);padding:28px 32px;border-bottom:1px solid #dbeafe;display:flex;align-items:center;gap:20px;">
            <div style="width:64px;height:64px;background:#22c55e;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:32px;box-shadow:0 8px 16px rgba(34,197,94,0.25);">
                <i class="fa-solid fa-check"></i>
            </div>
            <div>
                <h2 style="margin:0;color:#0f172a;font-size:24px;font-weight:800;letter-spacing:-0.02em;">PDF importado correctamente</h2>
                <p style="margin:6px 0 0;color:#64748b;font-size:15px;">El documento se procesó con éxito y la IA estructuró la información en los módulos correspondientes.</p>
            </div>
        </div>
        
        <div style="padding:32px;display:grid;grid-template-columns:1fr 1fr;gap:24px;background:#f8fafc;">
            <!-- Tarjeta Detectados -->
            <div style="background:#fff;border-radius:16px;padding:24px;box-shadow:0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -2px rgba(0,0,0,0.05);border:1px solid #e2e8f0;position:relative;overflow:hidden;">
                <div style="position:absolute;top:0;left:0;width:5px;height:100%;background:#3b82f6;"></div>
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
                    <div style="background:#eff6ff;color:#3b82f6;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;">
                        <i class="fa-solid fa-file-medical"></i>
                    </div>
                    <div>
                        <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">Información detectada</h3>
                        <p style="margin:2px 0 0;font-size:12.5px;color:#64748b;">Módulos que se llenarán automáticamente</p>
                    </div>
                </div>
                <div id="vistaPreviaDatos" style="margin-top:16px;display:flex;flex-direction:column;max-height:280px;overflow-y:auto;padding-right:6px;"></div>
            </div>

            <!-- Tarjeta Ignorados -->
            <div style="background:#fff;border-radius:16px;padding:24px;box-shadow:0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -2px rgba(0,0,0,0.05);border:1px solid #e2e8f0;position:relative;overflow:hidden;">
                <div style="position:absolute;top:0;left:0;width:5px;height:100%;background:#f59e0b;"></div>
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
                    <div style="background:#fff7ed;color:#f59e0b;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;">
                        <i class="fa-solid fa-file-circle-exclamation"></i>
                    </div>
                    <div>
                        <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">Información ignorada</h3>
                        <p style="margin:2px 0 0;font-size:12.5px;color:#64748b;">Ruido o elementos no procesables</p>
                    </div>
                </div>
                <div id="tagsIgnorados" style="display:flex;flex-direction:column;gap:8px;max-height:120px;overflow-y:auto;font-size:13px;color:#92400e;padding-right:8px;"></div>
            </div>
        </div>

        <div style="padding:20px 32px;background:#fff;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;">
            <div id="lblResumenIA" style="font-size:13px;color:#64748b;font-style:italic;max-width:50%;"></div>
            <div style="display:flex;gap:12px;">
                <button class="btn btn-secondary" style="padding:10px 24px;" onclick="window.location.reload()">Cancelar</button>
                <button class="btn btn-primary btn-lg" onclick="guardarTodoAJAX()" id="btnGuardarFinal" style="padding:10px 32px;font-size:15px;gap:10px;background:#1e40af;">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar todo <i class="fa-solid fa-arrow-right" style="font-size:12px;"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div id="loadingOverlay" style="display:none;position:fixed;inset:0;background:rgba(6,17,43,.7);z-index:9999;align-items:center;justify-content:center;flex-direction:column;gap:16px;backdrop-filter:blur(4px);">
    <div style="width:56px;height:56px;border:4px solid rgba(255,255,255,.15);border-top-color:#4d8ef5;border-radius:50%;animation:spin 0.8s linear infinite;"></div>
    <div style="color:#fff;font-size:15px;font-weight:600;" id="loadingMsg">Analizando PDF con IA...</div>
</div>

<style>
@keyframes spin { to { transform: rotate(360deg); } }
.campo-extraido { background:#fafbff; border:1px solid var(--border); border-radius:8px; padding:10px 12px; margin-bottom:8px; }
.campo-extraido-label { font-size:10.5px;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px; }
.campo-extraido-valor { font-size:13px;color:var(--text);font-weight:500; }
</style>

<script>
let pdfBase64 = '';
let datosExtraidos = {};

const dropZone = document.getElementById('dropZone');
const pdfInput = document.getElementById('pdfInput');
const btnAnalizar = document.getElementById('btnAnalizar');

dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file && file.type === 'application/pdf') cargarArchivo(file);
});

pdfInput.addEventListener('change', () => {
    if (pdfInput.files[0]) cargarArchivo(pdfInput.files[0]);
});

function cargarArchivo(file) {
    document.getElementById('dropContent').style.display = 'none';
    document.getElementById('dropSelected').style.display = 'block';
    document.getElementById('fileName').textContent = file.name;
    document.getElementById('fileSize').textContent = (file.size / 1024).toFixed(1) + ' KB';
    btnAnalizar.disabled = false;

    const reader = new FileReader();
    reader.onload = () => {
        pdfBase64 = reader.result.split(',')[1];
    };
    reader.readAsDataURL(file);
}

async function analizarPDF() {
    if (!pdfBase64) return;

    const loading = document.getElementById('loadingOverlay');
    loading.style.display = 'flex';
    document.getElementById('loadingMsg').textContent = 'Leyendo el PDF...';

    // ==============================================================
    // PON AQUÍ TU API KEY DE GOOGLE GEMINI (Obtenla en aistudio.google.com)
    // Reemplaza esto con tu API Key real de Google Gemini
    const GEMINI_API_KEY = 'AIzaSyCqDjiQCr8Gmx0dNZtVL0R6JnG7iinbIEg';
    
    if (GEMINI_API_KEY === 'TU_API_KEY_AQUI') {
        loading.style.display = 'none';
        alert("⚠️ FALTA LA CLAVE API:\\n\\n1. Entra a aistudio.google.com\\n2. Crea una API Key (es GRATIS)\\n3. Pégala en el archivo paginas/importar_pdf.php en la línea 141.");
        return;
    }

    // El tipo se detecta automáticamente por la IA

    setTimeout(() => { document.getElementById('loadingMsg').textContent = 'Extrayendo datos médicos con IA...'; }, 800);
    setTimeout(() => { document.getElementById('loadingMsg').textContent = 'Mapeando campos del historial...'; }, 2200);

    try {
    const prompt = `Eres un asistente médico experto de Inteligencia Artificial especializado en analizar documentos médicos.
Tu objetivo es leer minuciosamente el PDF proporcionado y extraer **toda la información clínica disponible**, sin omitir NADA.
No debes resumir excesivamente; si el documento tiene múltiples páginas, lee absolutamente todas y extrae los datos completos.

INSTRUCCIONES DE EXTRACCIÓN Y MAPEO:
El sistema SOLO cuenta con los siguientes módulos (formularios) para llenado automático:
1. "historia_clinica_general" (Claves permitidas: motivo_consulta, padecimiento_actual, ahf_notas, app_cirugias_previas, app_hospitalizaciones_previas, app_traumatismos, app_medicamentos_actuales, app_otros, tabaquismo_tiempo, alcoholismo_tiempo, toxicomanias_cual, alimentacion, actividad_fisica, ef_peso, ef_talla, ef_temperatura, ef_ta_sistolica, ef_ta_diastolica, ef_fc, ef_fr, ef_spo2, ef_glucosa, ef_habitus_exterior, ef_cabeza_cuello, ef_torax, ef_abdomen, ef_extremidades, ef_neurologico, diagnostico, cie10_codigo, pronostico, plan_terapeutico)
2. "receta_medica" (Claves permitidas: medicamentos, indicaciones_generales)
3. "nota_evolucion" (Claves permitidas: subjetivo, objetivo, analisis, plan_tratamiento)
4. "resultados_estudio" (Exclusivo para Análisis Clínicos o Laboratorios. Claves permitidas: tipo [usa 'quimica_sanguinea', 'biometria_hematica' o 'laboratorio_otro'], nombre_estudio, institucion, resultados_texto [AQUÍ PONDRÁS TODO EL TEXTO LARGO DE LOS RESULTADOS], impresion_diagnostica)

REGLA DE ORO MUY IMPORTANTE: NO CREES NINGÚN OTRO MÓDULO (ROOT KEY) QUE NO SEAN LOS 4 MENCIONADOS ARRIBA.
- Los datos personales del paciente (Nombre, Edad, Sexo, Médico) NO deben extraerse, ponlos en "datos_ignorados" porque el sistema ya los tiene.
- Si encuentras laboratorios, ponlos ESTRICTAMENTE en el módulo "resultados_estudio" y vacía todos los valores en la clave "resultados_texto".

Tu respuesta debe ser un objeto JSON válido y estricto con esta estructura EXACTA:
{
  "mapeo": {
    "historia_clinica_general": {
       "motivo_consulta": "Dolor abdominal intenso...",
       "ef_fc": "85",
       "app_otros": "El paciente presenta estudios de laboratorio que indican... (TODA LA INFORMACION EXTRA AQUI)"
    }
  },
  "datos_ignorados": ["Información inútil o datos personales básicos"],
  "resumen": "Resumen general de 1 oración del contenido procesado."
}`;

        const res = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=${GEMINI_API_KEY}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                contents: [{
                    parts: [
                        { text: prompt },
                        { inline_data: { mime_type: "application/pdf", data: pdfBase64 } }
                    ]
                }],
                generationConfig: { temperature: 0.1, responseMimeType: "application/json" }
            })
        });

        const data = await res.json();
        if (data.error) throw new Error(data.error.message);

        const texto = data.candidates?.[0]?.content?.parts?.[0]?.text || '{}';
        let json = JSON.parse(texto);

        loading.style.display = 'none';
        mostrarResultados(json);

    } catch (err) {
        console.warn("Error API", err);
        loading.style.display = 'none';
        alert("⚠️ Ocurrió un error al analizar el PDF con la Inteligencia Artificial.\n\nDetalle técnico: " + err.message + "\n\nPor favor intenta con un archivo más pequeño o verifica la conexión/API Key.");
    }
}

function mostrarResultados(datos) {
    datosExtraidos = datos;
    document.getElementById('resultadoCard').style.display = 'block';
    
    // Nombres legibles para los tipos
    const nombresTipos = {
        'historia_clinica_general': '<i class="fa-solid fa-stethoscope"></i> Historia General',
        'receta_medica': '<i class="fa-solid fa-pills"></i> Receta Médica',
        'nota_evolucion': '<i class="fa-solid fa-file-medical"></i> Nota de Evolución',
        'resultados_estudio': '<i class="fa-solid fa-flask-vial"></i> Resultados de Laboratorio'
    };

    const mapeo = datos.mapeo || {};
    let htmlDetectados = '';
    let contModulos = 0;
    
    for (const [tipo, campos] of Object.entries(mapeo)) {
        if (Object.keys(campos).length > 0) {
            contModulos++;
            const nombreLegible = nombresTipos[tipo] || tipo;
            
            let htmlCampos = '';
            for (const [clave, valor] of Object.entries(campos)) {
                let claveLegible = clave.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                htmlCampos += `<div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px dashed #e2e8f0;font-size:12.5px;"><span style="color:#64748b;font-weight:600;">${claveLegible}:</span> <span style="color:#0f172a;text-align:right;max-width:65%;font-weight:500;">${valor}</span></div>`;
            }

            htmlDetectados += `
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px;margin-bottom:10px;cursor:pointer;transition:background 0.2s;" 
                 onmouseover="this.style.background='#eff6ff'" 
                 onmouseout="this.style.background='#f8fafc'"
                 onclick="abrirFormularioPrefill('${tipo}')"
                 title="Clic para abrir el formulario y revisar">
                <div style="font-size:13px;font-weight:800;color:#1e40af;margin-bottom:8px;display:flex;align-items:center;justify-content:space-between;border-bottom:2px solid #bfdbfe;padding-bottom:4px;">
                    <span><i class="fa-solid fa-file-medical" style="margin-right:6px;"></i> ${nombreLegible}</span>
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:11px;opacity:0.6;"></i>
                </div>
                ${htmlCampos}
            </div>`;
        }
    }
    
    if (contModulos === 0) htmlDetectados = '<span style="color:#64748b;font-size:13px;">No se detectaron módulos estructurados.</span>';
    document.getElementById('vistaPreviaDatos').innerHTML = htmlDetectados;

    let htmlIgnorados = '';
    const ignorados = datos.datos_ignorados || [];
    if (ignorados.length > 0) {
        ignorados.forEach(ig => {
            htmlIgnorados += `<div style="color:#94a3b8;font-size:12px;margin-bottom:8px;display:flex;gap:6px;"><i class="fa-solid fa-xmark" style="color:#f87171;margin-top:2px;"></i> ${ig}</div>`;
        });
    } else {
        htmlIgnorados = '<span style="color:#64748b;font-size:13px;">No hubo datos ignorados.</span>';
    }
    document.getElementById('tagsIgnorados').innerHTML = htmlIgnorados;
    document.getElementById('lblResumenIA').textContent = datos.resumen || "Análisis completado exitosamente.";
}

function abrirFormularioPrefill(tipo) {
    const pacId = <?= $paciente_id ?: 0 ?>;
    if (pacId === 0) {
        alert("Error: No hay paciente seleccionado.");
        return;
    }
    const datos = datosExtraidos.mapeo[tipo];
    if (datos) {
        sessionStorage.setItem('sihc_prefill_data', JSON.stringify(datos));
        if (tipo === 'resultados_estudio') {
            window.open(`resultados_estudio.php?paciente_id=${pacId}`, '_blank');
        } else {
            window.open(`historiales/${tipo}.php?paciente_id=${pacId}`, '_blank');
        }
    }
}

async function guardarTodoAJAX() {
    const btn = document.getElementById('btnGuardarFinal');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Guardando...';

    const pacId = <?= $paciente_id ?: 0 ?>;
    if (!pacId) {
        alert('Falta paciente.'); btn.disabled = false; return;
    }

    try {
        const res = await fetch('../api/guardar_multiples_historiales.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                paciente_id: pacId,
                mapeo: datosExtraidos.mapeo || {}
            })
        });
        const r = await res.json();
        
        if (r.ok) {
            btn.style.background = '#16a34a';
            btn.innerHTML = '<i class="fa-solid fa-check"></i> ' + r.mensaje;
            setTimeout(() => {
                window.location.href = 'paciente.php?id=' + pacId;
            }, 1200);
        } else {
            alert("Error al guardar: " + r.error);
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Guardar todo ahora';
        }
    } catch (e) {
        alert("Error de conexión.");
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Guardar todo ahora';
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
