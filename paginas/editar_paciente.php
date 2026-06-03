<?php
$titulo_pagina = 'Editar Paciente';
require_once __DIR__ . '/../includes/auth.php';
requiereRol('medico','enfermera','recepcionista','admin','admin_supremo');
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/Usuario.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: pacientes.php'); exit; }

$pacModel = new Paciente();
$p        = $pacModel->obtenerPorId($id);
if (!$p) { header('Location: pacientes.php'); exit; }

// Solo el médico asignado o un admin puede editar
if (!tieneRol('admin','admin_supremo') && $p['medico_id'] != $_SESSION['usuario_id']) {
    header('Location: pacientes.php?error=acceso'); exit;
}

$usuModel = new Usuario();
$medicos  = $usuModel->obtenerMedicos();

$estados = ['Aguascalientes','Baja California','Baja California Sur','Campeche','Chiapas','Chihuahua','Ciudad de México','Coahuila','Colima','Durango','Estado de México','Guanajuato','Guerrero','Hidalgo','Jalisco','Michoacán','Morelos','Nayarit','Nuevo León','Oaxaca','Puebla','Querétaro','Quintana Roo','San Luis Potosí','Sinaloa','Sonora','Tabasco','Tamaulipas','Tlaxcala','Veracruz','Yucatán','Zacatecas'];
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if (!empty($_GET['ok'])): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Datos actualizados correctamente.</div>
<?php endif; ?>
<?php if (!empty($_GET['traspaso'])): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Paciente traspasado al nuevo médico.</div>
<?php endif; ?>

<div class="layout-edit-sidebar">

    <!-- Formulario de edición -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-pen"></i> Editar datos de <?= htmlspecialchars($p['nombre'].' '.$p['apellido_paterno']) ?></span>
            <span class="badge badge-blue"><?= $p['numero_expediente'] ?></span>
        </div>
        <div class="card-body">
            <form action="../controlador/ActualizarPaciente.php" method="POST">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">

                <div class="form-section">
                    <div class="form-section-title"><i class="fa-solid fa-id-card"></i> Datos Personales</div>
                    <div class="form-grid form-grid-3">
                        <div class="form-group">
                            <label>Nombre(s) <span class="required">*</span></label>
                            <input type="text" name="nombre" value="<?= htmlspecialchars($p['nombre']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Apellido Paterno <span class="required">*</span></label>
                            <input type="text" name="apellido_paterno" value="<?= htmlspecialchars($p['apellido_paterno']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Apellido Materno</label>
                            <input type="text" name="apellido_materno" value="<?= htmlspecialchars($p['apellido_materno'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Fecha de Nacimiento <span class="required">*</span></label>
                            <input type="date" name="fecha_nacimiento" value="<?= $p['fecha_nacimiento'] ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Sexo <span class="required">*</span></label>
                            <select name="sexo" required>
                                <option value="masculino" <?= $p['sexo']==='masculino'?'selected':'' ?>>Masculino</option>
                                <option value="femenino"  <?= $p['sexo']==='femenino' ?'selected':'' ?>>Femenino</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Estado Civil</label>
                            <select name="estado_civil">
                                <?php foreach (['soltero'=>'Soltero(a)','casado'=>'Casado(a)','divorciado'=>'Divorciado(a)','viudo'=>'Viudo(a)','union_libre'=>'Unión Libre'] as $val=>$lbl): ?>
                                <option value="<?= $val ?>" <?= $p['estado_civil']===$val?'selected':'' ?>><?= $lbl ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>CURP</label>
                            <input type="text" name="curp" maxlength="18" value="<?= htmlspecialchars($p['curp'] ?? '') ?>" style="text-transform:uppercase;">
                        </div>
                        <div class="form-group">
                            <label>NSS</label>
                            <input type="text" name="nss" value="<?= htmlspecialchars($p['nss'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Ocupación</label>
                            <input type="text" name="ocupacion" value="<?= htmlspecialchars($p['ocupacion'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Escolaridad</label>
                            <select name="escolaridad">
                                <?php foreach (['','Sin escolaridad','Primaria incompleta','Primaria completa','Secundaria','Preparatoria/Bachillerato','Técnico/Tecnológico','Licenciatura','Posgrado'] as $e): ?>
                                <option <?= $p['escolaridad']===$e?'selected':'' ?>><?= $e ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Derechohabiencia</label>
                            <select name="derechohabiencia">
                                <?php foreach (['IMSS','ISSSTE','Seguro Popular','PEMEX','SEDENA','SEMAR','Privado','Ninguno'] as $d): ?>
                                <option <?= $p['derechohabiencia']===$d?'selected':'' ?>><?= $d ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Núm. Afiliación</label>
                            <input type="text" name="numero_derechohabiencia" value="<?= htmlspecialchars($p['numero_derechohabiencia'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title"><i class="fa-solid fa-location-dot"></i> Domicilio</div>
                    <div class="form-grid form-grid-3">
                        <div class="form-group col-2">
                            <label>Calle</label>
                            <input type="text" name="calle" value="<?= htmlspecialchars($p['calle'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>No. Exterior</label>
                            <input type="text" name="numero_exterior" value="<?= htmlspecialchars($p['numero_exterior'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Colonia</label>
                            <input type="text" name="colonia" value="<?= htmlspecialchars($p['colonia'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Municipio</label>
                            <input type="text" name="municipio" value="<?= htmlspecialchars($p['municipio'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Estado</label>
                            <select name="estado">
                                <?php foreach ($estados as $e): ?>
                                <option <?= $p['estado']===$e?'selected':'' ?>><?= $e ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>CP</label>
                            <input type="text" name="cp" maxlength="5" value="<?= htmlspecialchars($p['cp'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title"><i class="fa-solid fa-phone"></i> Contacto</div>
                    <div class="form-grid form-grid-3">
                        <div class="form-group">
                            <label>Teléfono Celular</label>
                            <input type="tel" name="telefono_celular" value="<?= htmlspecialchars($p['telefono_celular'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Teléfono Casa</label>
                            <input type="tel" name="telefono_casa" value="<?= htmlspecialchars($p['telefono_casa'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($p['email'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Contacto emergencia</label>
                            <input type="text" name="contacto_emergencia_nombre" value="<?= htmlspecialchars($p['contacto_emergencia_nombre'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Parentesco</label>
                            <input type="text" name="contacto_emergencia_parentesco" value="<?= htmlspecialchars($p['contacto_emergencia_parentesco'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Tel. emergencia</label>
                            <input type="tel" name="contacto_emergencia_telefono" value="<?= htmlspecialchars($p['contacto_emergencia_telefono'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;border-top:1px solid var(--border);padding-top:16px;">
                    <a href="paciente.php?id=<?= $p['id'] ?>" class="btn btn-secondary"><i class="fa-solid fa-xmark"></i> Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Panel derecho: traspaso + archivar -->
    <div style="display:flex;flex-direction:column;gap:16px;">

        <!-- Traspaso de médico -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa-solid fa-right-left"></i> Traspasar a otro médico</span></div>
            <div class="card-body">
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">
                    El historial completo del paciente se transferirá al nuevo médico.
                </p>
                <form action="../controlador/TraspasoMedico.php" method="POST">
                    <input type="hidden" name="paciente_id" value="<?= $p['id'] ?>">
                    <div class="form-group">
                        <label>Médico destino</label>
                        <select name="medico_destino" required>
                            <option value="">Seleccionar médico...</option>
                            <?php foreach ($medicos as $m): ?>
                            <?php if ($m['id'] == $p['medico_id']) continue; // No mostrar el médico actual ?>
                            <option value="<?= $m['id'] ?>">
                                Dr. <?= htmlspecialchars($m['nombre'].' '.$m['apellido_paterno']) ?>
                                <?= $m['especialidad'] ? '— '.$m['especialidad'] : '' ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Motivo del traspaso</label>
                        <textarea name="motivo" rows="3" placeholder="Razón del traspaso..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning" style="width:100%;" data-confirm="¿Confirmar traspaso del paciente?">
                        <i class="fa-solid fa-right-left"></i> Traspasar
                    </button>
                </form>
            </div>
        </div>

        <!-- Archivar paciente -->
        <div class="card" style="border-color:#fca5a5;">
            <div class="card-header"><span class="card-title" style="color:var(--danger);"><i class="fa-solid fa-box-archive"></i> Archivar paciente</span></div>
            <div class="card-body">
                <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">
                    El expediente se archivará y no aparecerá en la lista activa. No se borra ningún dato.
                </p>
                <form action="../controlador/ArchivarPaciente.php" method="POST">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <div class="form-group">
                        <label>Motivo</label>
                        <input type="text" name="motivo" placeholder="Ej: Alta definitiva, cambio de clínica..." required>
                    </div>
                    <button type="submit" class="btn btn-danger" style="width:100%;" data-confirm="¿Archivar este expediente?">
                        <i class="fa-solid fa-box-archive"></i> Archivar expediente
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
