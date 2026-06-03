<?php
$titulo_pagina = 'Crear cuenta de usuario';
require_once __DIR__ . '/../includes/auth.php';
requiereRol('admin','admin_supremo');
require_once __DIR__ . '/../modelo/Usuario.php';

$usuModel = new Usuario();
try {
    $medicos = $usuModel->obtenerSoloMedicos();
} catch (Exception $e) { $medicos = []; }

$flash_ok  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
$flash_err = $_SESSION['flash_err'] ?? ''; unset($_SESSION['flash_err']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'nombre'             => trim($_POST['nombre'] ?? ''),
        'apellido_paterno'   => trim($_POST['apellido_paterno'] ?? ''),
        'apellido_materno'   => trim($_POST['apellido_materno'] ?? ''),
        'email'              => trim($_POST['email'] ?? ''),
        'password'           => $_POST['password'] ?? '',
        'telefono'           => trim($_POST['telefono'] ?? ''),
        'rol'                => trim($_POST['rol'] ?? ''),
        'especialidad'       => trim($_POST['especialidad'] ?? ''),
        'cedula_profesional' => trim($_POST['cedula_profesional'] ?? ''),
        'medico_asignado_id' => $_POST['medico_asignado_id'] ?? null,
        'aprobado_por'       => $_SESSION['usuario_id'],
    ];

    // Validaciones básicas
    $errores = [];
    if (!preg_match('/^[A-Za-záéíóúÁÉÍÓÚñÑ ]+$/u', $datos['nombre']))        $errores[] = 'El nombre solo puede contener letras.';
    if (!preg_match('/^[A-Za-záéíóúÁÉÍÓÚñÑ ]+$/u', $datos['apellido_paterno'])) $errores[] = 'El apellido paterno solo puede contener letras.';
    if (!empty($datos['telefono']) && !preg_match('/^[0-9]{10}$/', $datos['telefono'])) $errores[] = 'El teléfono debe tener exactamente 10 dígitos.';
    if (!empty($datos['cedula_profesional']) && !preg_match('/^[0-9]{1,8}$/', $datos['cedula_profesional'])) $errores[] = 'La cédula debe tener máximo 8 dígitos numéricos.';
    if (strlen($datos['password']) < 8) $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    if ($datos['rol'] === 'secretaria' && empty($datos['medico_asignado_id'])) $errores[] = 'Debes asignar un médico a la secretaria.';

    if (empty($errores)) {
        if ($usuModel->crearPorAdmin($datos)) {
            $_SESSION['flash_ok'] = 'Cuenta creada correctamente para ' . htmlspecialchars($datos['nombre'] . ' ' . $datos['apellido_paterno']) . '.';
            header('Location: crear_usuario.php');
            exit;
        } else {
            $flash_err = 'Error al crear la cuenta. El correo o cédula pueden estar en uso.';
        }
    } else {
        $flash_err = implode(' ', $errores);
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if ($flash_ok): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($flash_ok) ?></div>
<?php endif; ?>
<?php if ($flash_err): ?>
<div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($flash_err) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><span class="card-title"><i class="fa-solid fa-user-plus"></i> Nueva cuenta de personal</span></div>
    <div class="card-body">
        <form method="POST" id="form-crear">
            <div class="form-grid form-grid-3">

                <div class="form-group">
                    <label>Nombre <span class="required">*</span></label>
                    <input type="text" name="nombre" placeholder="Ej: María" required
                           pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" title="Solo letras, sin números"
                           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Apellido paterno <span class="required">*</span></label>
                    <input type="text" name="apellido_paterno" placeholder="Ej: González" required
                           pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" title="Solo letras, sin números"
                           value="<?= htmlspecialchars($_POST['apellido_paterno'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Apellido materno</label>
                    <input type="text" name="apellido_materno" placeholder="Ej: Ramírez"
                           pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]*" title="Solo letras, sin números"
                           value="<?= htmlspecialchars($_POST['apellido_materno'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Correo electrónico <span class="required">*</span></label>
                    <input type="email" name="email" placeholder="correo@hospital.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="tel" name="telefono" placeholder="Ej: 2221234567"
                           pattern="[0-9]{10}" maxlength="10" title="10 dígitos numéricos"
                           value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Contraseña temporal <span class="required">*</span></label>
                    <input type="password" name="password" placeholder="Mínimo 8 caracteres" required minlength="8">
                </div>

                <div class="form-group">
                    <label>Rol <span class="required">*</span></label>
                    <select name="rol" required id="sel-rol" onchange="toggleCamposRol()">
                        <option value="">Seleccionar rol...</option>
                        <option value="medico"          <?= (($_POST['rol']??'')==='medico')?'selected':'' ?>>Médico</option>
                        <option value="enfermera"       <?= (($_POST['rol']??'')==='enfermera')?'selected':'' ?>>Enfermera</option>
                        <option value="recepcionista"   <?= (($_POST['rol']??'')==='recepcionista')?'selected':'' ?>>Recepcionista</option>
                        <option value="laboratorista"   <?= (($_POST['rol']??'')==='laboratorista')?'selected':'' ?>>Laboratorista</option>
                        <option value="secretaria"      <?= (($_POST['rol']??'')==='secretaria')?'selected':'' ?>>Secretaria</option>
                        <option value="admin"           <?= (($_POST['rol']??'')==='admin')?'selected':'' ?>>Administrador</option>
                    </select>
                </div>
                <div class="form-group" id="campo-especialidad">
                    <label>Especialidad</label>
                    <input type="text" name="especialidad" placeholder="Ej: Cardiología"
                           value="<?= htmlspecialchars($_POST['especialidad'] ?? '') ?>">
                </div>
                <div class="form-group" id="campo-cedula">
                    <label>Cédula profesional</label>
                    <input type="text" name="cedula_profesional" placeholder="Ej: 12345678"
                           pattern="[0-9]{1,8}" maxlength="8" title="Máximo 8 dígitos numéricos"
                           value="<?= htmlspecialchars($_POST['cedula_profesional'] ?? '') ?>">
                </div>

                <!-- Solo visible si rol = secretaria -->
                <div class="form-group" id="campo-medico" style="display:none; grid-column: 1/-1;">
                    <label>Médico asignado <span class="required">*</span></label>
                    <select name="medico_asignado_id" id="sel-medico">
                        <option value="">Seleccionar médico...</option>
                        <?php foreach ($medicos as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= (($_POST['medico_asignado_id']??'')==$m['id'])?'selected':'' ?>>
                            <?= htmlspecialchars(Usuario::nombreCompleto($m)) ?> — <?= htmlspecialchars($m['especialidad'] ?? '') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top:16px;">
                <i class="fa-solid fa-user-plus"></i> Crear cuenta
            </button>
        </form>
    </div>
</div>

<script>
function toggleCamposRol() {
    const rol = document.getElementById('sel-rol').value;
    const campMedico = document.getElementById('campo-medico');
    const selMedico  = document.getElementById('sel-medico');
    campMedico.style.display = (rol === 'secretaria') ? '' : 'none';
    selMedico.required = (rol === 'secretaria');
}
toggleCamposRol();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
