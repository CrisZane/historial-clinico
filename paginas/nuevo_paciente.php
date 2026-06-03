<?php
$titulo_pagina = 'Nuevo Paciente';
require_once __DIR__ . '/../includes/auth.php';
$flash_ok  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
$flash_err = $_SESSION['flash_err'] ?? ''; unset($_SESSION['flash_err']);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if ($flash_ok): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($flash_ok) ?></div>
<?php endif; ?>
<?php if ($flash_err): ?>
<div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($flash_err) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-user-plus" style="color:#16a34a;"></i> Registro de Nuevo Paciente</span>
    </div>
    <div class="card-body">
        <form action="../controlador/GuardarPaciente.php" method="POST" id="form-paciente">

            <!-- ── DATOS PERSONALES ── -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-id-card"></i> Datos Personales</div>
                <div class="form-grid form-grid-3">
                    <div class="form-group">
                        <label>Nombre(s) <span class="required">*</span></label>
                        <input type="text" id="p_nombre" name="nombre" required
                               oninput="generarCURP()" style="text-transform:uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Apellido Paterno <span class="required">*</span></label>
                        <input type="text" id="p_ap_pat" name="apellido_paterno" required
                               oninput="generarCURP()" style="text-transform:uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Apellido Materno</label>
                        <input type="text" id="p_ap_mat" name="apellido_materno"
                               oninput="generarCURP()" style="text-transform:uppercase;">
                    </div>
                    <div class="form-group">
                        <label>Fecha de Nacimiento <span class="required">*</span></label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required
                               onchange="generarCURP(); calcularEdad(this);">
                    </div>
                    <div class="form-group">
                        <label>Sexo <span class="required">*</span></label>
                        <select id="p_sexo" name="sexo" required onchange="generarCURP()">
                            <option value="">Seleccionar...</option>
                            <option value="masculino">Masculino</option>
                            <option value="femenino">Femenino</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estado de Nacimiento <span class="required">*</span></label>
                        <select id="p_estado_nac" name="estado_nacimiento" onchange="generarCURP()">
                            <option value="">Seleccionar...</option>
                            <?php
                            $estados = [
                                'AS'=>'Aguascalientes','BC'=>'Baja California','BS'=>'Baja California Sur',
                                'CC'=>'Campeche','CS'=>'Chiapas','CH'=>'Chihuahua','DF'=>'Ciudad de México',
                                'CO'=>'Coahuila','CL'=>'Colima','DG'=>'Durango','MC'=>'Estado de México',
                                'GT'=>'Guanajuato','GR'=>'Guerrero','HG'=>'Hidalgo','JC'=>'Jalisco',
                                'MN'=>'Michoacán','MS'=>'Morelos','NT'=>'Nayarit','NL'=>'Nuevo León',
                                'OC'=>'Oaxaca','PL'=>'Puebla','QT'=>'Querétaro','QR'=>'Quintana Roo',
                                'SP'=>'San Luis Potosí','SL'=>'Sinaloa','SR'=>'Sonora','TC'=>'Tabasco',
                                'TS'=>'Tamaulipas','TL'=>'Tlaxcala','VZ'=>'Veracruz','YN'=>'Yucatán',
                                'ZS'=>'Zacatecas','NE'=>'Nacido en el extranjero'
                            ];
                            foreach ($estados as $codigo => $nombre):
                            ?>
                            <option value="<?= $codigo ?>"><?= $nombre ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- CURP con generador automático -->
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>
                            CURP
                            <span id="curp-status" style="font-size:11px;color:#16a34a;margin-left:8px;"></span>
                        </label>
                        <div style="display:flex;gap:8px;align-items:center;">
                            <input type="text" id="curp" name="curp" maxlength="18"
                                   style="text-transform:uppercase;flex:1;letter-spacing:.08em;font-family:monospace;font-size:14px;"
                                   placeholder="Se genera automáticamente o escríbelo manualmente"
                                   oninput="this.value=this.value.toUpperCase(); validarCURP(this.value);">
                            <button type="button" onclick="generarCURP(true)"
                                    style="padding:8px 14px;background:#1a56db;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:13px;white-space:nowrap;">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Generar
                            </button>
                        </div>
                        <div style="font-size:11px;color:#64748b;margin-top:4px;">
                            Se calcula automáticamente con nombre, apellidos, fecha de nacimiento, sexo y estado. Puedes editarlo si es diferente.
                        </div>
                    </div>

                    <div class="form-group">
                        <label>NSS — Número de Seguro Social (IMSS)</label>
                        <input type="text" name="numero_seguro_social" maxlength="30"
                               style="text-transform:uppercase;"
                               placeholder="11 dígitos numéricos o letras">
                    </div>
                    <div class="form-group">
                        <label>Estado Civil</label>
                        <select name="estado_civil">
                            <option value="soltero">Soltero(a)</option>
                            <option value="casado">Casado(a)</option>
                            <option value="divorciado">Divorciado(a)</option>
                            <option value="viudo">Viudo(a)</option>
                            <option value="union_libre">Unión Libre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Escolaridad</label>
                        <select name="escolaridad">
                            <option value="">Seleccionar...</option>
                            <option>Sin escolaridad</option>
                            <option>Primaria incompleta</option>
                            <option>Primaria completa</option>
                            <option>Secundaria</option>
                            <option>Preparatoria/Bachillerato</option>
                            <option>Técnico/Tecnológico</option>
                            <option>Licenciatura</option>
                            <option>Posgrado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ocupación</label>
                        <input type="text" name="ocupacion">
                    </div>
                    <div class="form-group">
                        <label>Religión</label>
                        <input type="text" name="religion">
                    </div>
                </div>
            </div>

            <!-- ── DOMICILIO ── -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-location-dot"></i> Domicilio</div>
                <div class="form-grid form-grid-3">
                    <div class="form-group col-2">
                        <label>Calle</label>
                        <input type="text" name="calle">
                    </div>
                    <div class="form-group">
                        <label>Número Exterior</label>
                        <input type="text" name="numero_exterior">
                    </div>
                    <div class="form-group">
                        <label>Colonia</label>
                        <input type="text" name="colonia">
                    </div>
                    <div class="form-group">
                        <label>Municipio / Alcaldía</label>
                        <input type="text" name="municipio">
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado">
                            <option value="">Seleccionar...</option>
                            <?php foreach (['Aguascalientes','Baja California','Baja California Sur','Campeche','Chiapas','Chihuahua','Ciudad de México','Coahuila','Colima','Durango','Estado de México','Guanajuato','Guerrero','Hidalgo','Jalisco','Michoacán','Morelos','Nayarit','Nuevo León','Oaxaca','Puebla','Querétaro','Quintana Roo','San Luis Potosí','Sinaloa','Sonora','Tabasco','Tamaulipas','Tlaxcala','Veracruz','Yucatán','Zacatecas'] as $edo): ?>
                            <option><?= $edo ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Código Postal</label>
                        <input type="text" name="cp" maxlength="5" pattern="[0-9]{5}">
                    </div>
                </div>
            </div>

            <!-- ── CONTACTO ── -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-phone"></i> Contacto</div>
                <div class="form-grid form-grid-3">
                    <div class="form-group">
                        <label>Teléfono Casa</label>
                        <input type="tel" name="telefono_casa" maxlength="10" pattern="[0-9]{10}" placeholder="10 dígitos">
                    </div>
                    <div class="form-group">
                        <label>Teléfono Celular</label>
                        <input type="tel" name="telefono_celular" maxlength="10" pattern="[0-9]{10}" placeholder="10 dígitos">
                    </div>
                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="email">
                    </div>
                </div>
            </div>

            <!-- ── EMERGENCIA ── -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-triangle-exclamation"></i> Contacto de Emergencia</div>
                <div class="form-grid form-grid-3">
                    <div class="form-group">
                        <label>Nombre Completo</label>
                        <input type="text" name="contacto_emergencia_nombre">
                    </div>
                    <div class="form-group">
                        <label>Parentesco</label>
                        <input type="text" name="contacto_emergencia_parentesco" placeholder="Ej: Esposo/a, Hijo/a, Padre/Madre">
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="tel" name="contacto_emergencia_telefono" maxlength="10">
                    </div>
                </div>
            </div>

            <!-- ── DERECHOHABIENCIA ── -->
            <div class="form-section">
                <div class="form-section-title"><i class="fa-solid fa-shield-halved"></i> Derechohabiencia</div>
                <div class="form-grid form-grid-2">
                    <div class="form-group">
                        <label>Institución</label>
                        <select name="derechohabiencia">
                            <option value="Ninguno">Ninguno / Particular</option>
                            <option value="IMSS">IMSS</option>
                            <option value="ISSSTE">ISSSTE</option>
                            <option value="Seguro Popular">Seguro Popular / INSABI</option>
                            <option value="PEMEX">PEMEX</option>
                            <option value="SEDENA">SEDENA</option>
                            <option value="SEMAR">SEMAR</option>
                            <option value="Privado">Seguro Médico Privado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Número de Afiliación / Póliza</label>
                        <input type="text" name="numero_derechohabiencia">
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:10px;justify-content:flex-end;border-top:1px solid #e5e7eb;padding-top:20px;">
                <a href="pacientes.php" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fa-solid fa-floppy-disk"></i> Guardar Paciente
                </button>
            </div>

        </form>
    </div>
</div>

<script>
// ── Tablas para CURP ──────────────────────────────────────────────────────────
const VOCALES    = 'AEIOU';
const CONSONANTES = 'BCDFGHJKLMNPQRSTVWXYZ';

// Palabras inconvenientes CURP (se reemplazan según RENAPO)
const INCONVENIENTES = ['BACA','BAKA','BUEI','BUEY','CACA','CACO','CAGA','CAGO','CAKA','CAKO',
    'COGE','COGI','COJA','COJE','COJI','COJO','COLA','CULO','FALO','FETO','GETA','GUEI','GUEY',
    'JETA','JOTO','KACA','KACO','KAGA','KAGO','KAKA','KAKO','KOGE','KOGI','KOJA','KOJE','KOJI',
    'KOJO','KOLA','KULO','LELO','LOCA','LOCO','LOKA','LOKO','MAME','MAMO','MEAR','MEAS','MEON',
    'MIAR','MION','MOCO','MOKO','MULA','MULO','NACA','NACO','PEDA','PEDO','PENE','PIPI','PITO',
    'POPO','PUTA','PUTO','QULO','RATA','ROBA','ROBE','ROBO','RUIN','SENO','TETA','VACA','VAGA',
    'VAGO','VAKA','VUEI','VUEY','WUEI','WUEY'];

function limpiar(str) {
    if (!str) return '';
    return str.toUpperCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // quitar acentos
        .replace(/[^A-Z]/g, '');
}

function primeraVocal(str, desde = 1) {
    for (let i = desde; i < str.length; i++) {
        if (VOCALES.includes(str[i])) return str[i];
    }
    return 'X';
}

function primeraConsonante(str, desde = 1) {
    for (let i = desde; i < str.length; i++) {
        if (CONSONANTES.includes(str[i])) return str[i];
    }
    return 'X';
}

function quitarParticulas(nombre) {
    const particulas = /^(DE LA |DE LOS |DE LAS |DEL |DE |LA |LAS |LOS |MC |MAC |VON |VAN )+/;
    return nombre.replace(particulas, '').trim();
}

function generarCURP(forzar = false) {
    const nombre  = limpiar(document.getElementById('p_nombre')?.value || '');
    const apPat   = limpiar(quitarParticulas(document.getElementById('p_ap_pat')?.value || ''));
    const apMat   = limpiar(quitarParticulas(document.getElementById('p_ap_mat')?.value || ''));
    const fechaVal= document.getElementById('fecha_nacimiento')?.value || '';
    const sexoVal = document.getElementById('p_sexo')?.value || '';
    const estadoVal = document.getElementById('p_estado_nac')?.value || '';

    if (!nombre || !apPat || !fechaVal || !sexoVal || !estadoVal) return;

    const fecha = new Date(fechaVal + 'T12:00:00');
    const yy = String(fecha.getFullYear()).slice(-2);
    const mm = String(fecha.getMonth() + 1).padStart(2, '0');
    const dd = String(fecha.getDate()).padStart(2, '0');
    const sexo = sexoVal === 'masculino' ? 'H' : 'M';

    // Parte 1: 4 letras (apellido paterno: inicial + 1ª vocal interna; apellido materno: inicial; nombre: inicial)
    let p1 = apPat[0] + primeraVocal(apPat) + (apMat[0] || 'X') + (nombre[0] || 'X');

    // Reemplazar palabras inconvenientes
    if (INCONVENIENTES.includes(p1)) p1 = p1[0] + 'X' + p1[2] + p1[3];

    // Parte 2: fecha AAMMDD
    const p2 = yy + mm + dd;

    // Parte 3: sexo + estado
    const p3 = sexo + estadoVal;

    // Parte 4: consonante interna apellido paterno + consonante interna apellido materno + consonante interna nombre
    const c1 = primeraConsonante(apPat);
    const c2 = apMat.length > 1 ? primeraConsonante(apMat) : 'X';
    const c3 = primeraConsonante(nombre);
    const p4 = c1 + c2 + c3;

    // Dígito verificador (0 para personas nacidas antes del 2000, A en adelante para el nuevo formato)
    const anio = fecha.getFullYear();
    const digito = anio >= 2000 ? 'A' : '0';

    const curpGenerada = p1 + p2 + p3 + p4 + digito;

    const campoExistente = document.getElementById('curp').value.trim();
    // Solo llenar si está vacío o si se forzó con el botón
    if (!campoExistente || forzar) {
        document.getElementById('curp').value = curpGenerada;
        validarCURP(curpGenerada);
        document.getElementById('curp-status').textContent = 'Generado automaticamente';
    }
}

function validarCURP(val) {
    const status = document.getElementById('curp-status');
    const campo  = document.getElementById('curp');
    if (!val) { status.textContent = ''; campo.style.borderColor = ''; return; }
    const regex = /^[A-Z]{4}[0-9]{6}[HM][A-Z]{2}[B-DF-HJ-NP-TV-Z]{3}[A-Z0-9][0-9]$/;
    if (regex.test(val)) {
        status.textContent = 'Formato valido';
        status.style.color = '#16a34a';
        campo.style.borderColor = '#16a34a';
    } else if (val.length === 18) {
        status.textContent = 'Formato incorrecto';
        status.style.color = '#f59e0b';
        campo.style.borderColor = '#f59e0b';
    } else {
        status.textContent = val.length + '/18 caracteres';
        status.style.color = '#64748b';
        campo.style.borderColor = '';
    }
}

function calcularEdad(input) {
    const nac = new Date(input.value + 'T12:00:00');
    const hoy = new Date();
    let edad = hoy.getFullYear() - nac.getFullYear();
    const m = hoy.getMonth() - nac.getMonth();
    if (m < 0 || (m === 0 && hoy.getDate() < nac.getDate())) edad--;
    const campo = document.getElementById('edad_actual');
    if (campo) campo.value = edad + ' años';
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
