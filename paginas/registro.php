<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta — SIHC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../estilo/estilo.css">
</head>
<body class="registro-body">

    <div class="registro-caja">

        <div class="registro-encabezado">
            <h1>Crear cuenta</h1>
            <p>Selecciona tu tipo de acceso para comenzar</p>
        </div>

        <?php if (!empty($_GET['error'])): ?>
        <div class="registro-alerta registro-alerta-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?php
                $errores = [
                    'campos'   => 'Por favor llena todos los campos obligatorios.',
                    'email'    => 'El correo electrónico ya está registrado. Usa otro.',
                    'cedula'   => 'Esa cédula profesional ya está registrada en el sistema.',
                    'password' => 'Las contraseñas no coinciden. Verifica e intenta de nuevo.',
                    'corto'    => 'La contraseña debe tener al menos 8 caracteres.',
                    'db'       => 'Ocurrió un error al guardar. Intenta de nuevo.',
                ];
                echo $errores[$_GET['error']] ?? 'Error desconocido. Intenta de nuevo.';
            ?>
        </div>
        <?php endif; ?>

        <div class="registro-tarjeta">

            <!-- Solo Personal de salud y Administrador — Paciente eliminado -->
            <div class="rol-selector">
                <button type="button" class="rol-btn activo" onclick="cambiarRol('salud', this)">
                    <i class="fa-solid fa-user-nurse"></i>
                    <span>Personal de salud</span>
                </button>
                <button type="button" class="rol-btn" onclick="cambiarRol('admin', this)">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Administrador</span>
                </button>
            </div>

            <form action="../controlador/RegistrarUsuario.php" method="POST" id="form-registro">

                <input type="hidden" name="rol" id="campo-rol" value="salud">

                <!-- Datos personales -->
                <div class="registro-seccion">DATOS PERSONALES</div>

                <div class="campos-fila">
                    <div class="campo-grupo">
                        <label>NOMBRE(S) <span class="obligatorio">*</span></label>
                        <input type="text" name="nombre"
                               pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" title="Solo letras, sin números"
                               value="<?= htmlspecialchars($_GET['nombre'] ?? '') ?>" required>
                    </div>
                    <div class="campo-grupo">
                        <label>APELLIDO PATERNO <span class="obligatorio">*</span></label>
                        <input type="text" name="apellido_paterno"
                               pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]+" title="Solo letras, sin números"
                               value="<?= htmlspecialchars($_GET['apellido_paterno'] ?? '') ?>" required>
                    </div>
                </div>

                <!-- Personal salud: apellido materno y teléfono -->
                <div class="campos-fila bloque-salud">
                    <div class="campo-grupo">
                        <label>APELLIDO MATERNO</label>
                        <input type="text" name="apellido_materno"
                               pattern="[A-Za-záéíóúÁÉÍÓÚñÑ ]*" title="Solo letras, sin números">
                    </div>
                    <div class="campo-grupo">
                        <label>TELÉFONO</label>
                        <input type="tel" name="telefono" maxlength="10"
                               pattern="[0-9]{10}" title="10 dígitos numéricos"
                               placeholder="Ej: 2221234567">
                    </div>
                </div>

                <!-- Admin: solo teléfono -->
                <div class="campo-grupo bloque-admin" style="display:none;">
                    <label>TELÉFONO</label>
                    <input type="tel" name="telefono_admin" maxlength="10"
                           pattern="[0-9]{10}" title="10 dígitos numéricos"
                           placeholder="Ej: 2221234567">
                </div>

                <!-- Datos profesionales — solo personal de salud -->
                <div class="registro-seccion bloque-salud">DATOS PROFESIONALES</div>

                <div class="campos-fila bloque-salud">
                    <div class="campo-grupo">
                        <label>TIPO DE PERSONAL <span class="obligatorio">*</span></label>
                        <select name="tipo_personal">
                            <option value="medico">Médico</option>
                            <option value="enfermera">Enfermero/a</option>
                            <option value="recepcionista">Recepcionista</option>
                            <option value="laboratorista">Laboratorista</option>
                        </select>
                    </div>
                    <div class="campo-grupo">
                        <label>ESPECIALIDAD</label>
                        <select name="especialidad">
                            <option value="">— Sin especialidad —</option>
                            <?php
                            $especialidades = [
                                "Medicina General","Medicina Familiar","Medicina Interna",
                                "Pediatría","Ginecología y Obstetricia","Cirugía General",
                                "Traumatología y Ortopedia","Cardiología","Neurología",
                                "Psiquiatría","Dermatología","Oftalmología",
                                "Otorrinolaringología","Urología","Gastroenterología",
                                "Endocrinología","Neumología","Reumatología",
                                "Nefrología","Oncología","Anestesiología",
                                "Radiología e Imagen","Medicina de Urgencias","Geriatría",
                                "Infectología","Odontología General","Nutrición",
                                "Psicología Clínica","Enfermería","Otra",
                            ];
                            foreach ($especialidades as $esp) {
                                echo "<option value=\"$esp\">$esp</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="campo-grupo bloque-salud">
                    <label>CÉDULA PROFESIONAL</label>
                    <input type="text" name="cedula_profesional" maxlength="8"
                           pattern="[0-9]{1,8}" title="Máximo 8 dígitos numéricos"
                           placeholder="Ej: 12345678"
                           value="<?= htmlspecialchars($_GET['cedula_profesional'] ?? '') ?>">
                </div>

                <!-- Datos de acceso -->
                <div class="registro-seccion">DATOS DE ACCESO</div>

                <div class="campo-grupo">
                    <label>CORREO ELECTRÓNICO <span class="obligatorio">*</span></label>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($_GET['email'] ?? '') ?>" required>
                </div>

                <div class="campos-fila">
                    <div class="campo-grupo">
                        <label>CONTRASEÑA <span class="obligatorio">*</span></label>
                        <div class="input-con-ojo">
                            <input type="password" name="password" id="pwd1"
                                   placeholder="Mínimo 8 caracteres" required minlength="8">
                            <button type="button" onclick="verPassword('pwd1','ojo1')">
                                <i class="fa-regular fa-eye" id="ojo1"></i>
                            </button>
                        </div>
                    </div>
                    <div class="campo-grupo">
                        <label>CONFIRMAR <span class="obligatorio">*</span></label>
                        <div class="input-con-ojo">
                            <input type="password" name="password_confirmar" id="pwd2"
                                   placeholder="Repite la contraseña" required>
                            <button type="button" onclick="verPassword('pwd2','ojo2')">
                                <i class="fa-regular fa-eye" id="ojo2"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-crear-cuenta">
                    <i class="fa-solid fa-user-plus"></i> Crear cuenta
                </button>

            </form>
        </div>

        <div class="registro-pie">
            ¿Ya tienes cuenta? <a href="../index.php">Iniciar sesión</a>
        </div>

    </div>

    <script>
        function cambiarRol(rol, boton) {
            document.querySelectorAll('.rol-btn').forEach(b => b.classList.remove('activo'));
            boton.classList.add('activo');
            document.getElementById('campo-rol').value = rol;

            ['bloque-salud','bloque-admin'].forEach(cls => {
                document.querySelectorAll('.' + cls).forEach(el => el.style.display = 'none');
            });

            document.querySelectorAll('.bloque-' + rol).forEach(el => {
                el.style.display = el.classList.contains('campos-fila') ? 'grid' : '';
            });
        }

        function verPassword(campoId, ojoId) {
            var campo = document.getElementById(campoId);
            var ojo   = document.getElementById(ojoId);
            if (campo.type === 'password') {
                campo.type = 'text';
                ojo.className = 'fa-regular fa-eye-slash';
            } else {
                campo.type = 'password';
                ojo.className = 'fa-regular fa-eye';
            }
        }

        document.getElementById('pwd2').addEventListener('input', function() {
            var p1 = document.getElementById('pwd1').value;
            this.style.borderColor = (this.value.length > 0 && p1 !== this.value) ? '#dc2626' : '';
        });

        // Iniciar siempre en "salud"
        cambiarRol('salud', document.querySelector('.rol-btn.activo'));
    </script>

</body>
</html>
