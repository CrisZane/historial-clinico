<?php
// Forzar HTTPS — redirige si alguien entra por HTTP
if (!empty($_SERVER['HTTP_HOST']) && 
    (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') &&
    (!isset($_SERVER['HTTP_X_FORWARDED_PROTO']) || $_SERVER['HTTP_X_FORWARDED_PROTO'] !== 'https')) {
    $url = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header('Location: ' . $url, true, 301);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIHC — Inicio de Sesión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="estilo/estilo.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-logo">
            <div class="login-logo-icon">
S
            </div>
            <h1>SIHC</h1>
            <p>Sistema Integral de Historial Clínico</p>
        </div>

        <?php
        session_start();
        if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert-login-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
        </div>
        <?php unset($_SESSION['flash_error']); endif; ?>

        <?php if (!empty($_GET['error'])): ?>
        <div class="alert-login-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            Credenciales incorrectas o cuenta pendiente de aprobación.
        </div>
        <?php endif; ?>

        <?php if (!empty($_GET['registro']) && $_GET['registro'] === 'ok'): ?>
        <div class="alert-login-success">
            <i class="fa-solid fa-circle-check"></i>
            <div>
                <strong>¡Cuenta creada correctamente!</strong>
                Tu registro está pendiente de aprobación. Un administrador revisará tu información y te dará acceso pronto.
            </div>
        </div>
        <?php endif; ?>

        <div class="login-card">
            <form action="controlador/LoginController.php" method="POST">
                <div class="form-group form-group-sm">
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" placeholder="usuario@clinica.com" required autocomplete="email">
                </div>
                <div class="form-group form-group-md">
                    <label>Contraseña</label>
                    <div class="pwd-toggle-wrapper">
                        <input type="password" name="password" id="pwd" placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" onclick="togglePwd()" class="pwd-toggle-btn">
                            <i class="fa-regular fa-eye" id="eye-icon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="login-btn">
                    <i class="fa-solid fa-right-to-bracket"></i> Iniciar Sesión
                </button>
            </form>
        </div>

        <!-- Link para registrarse — solo personal de salud y admins -->
        <div class="login-footer-link">
            ¿Eres personal del hospital y no tienes cuenta?
            <a href="paginas/registro.php">
                <i class="fa-solid fa-user-plus"></i> Crear cuenta
            </a>
        </div>

    </div>
    <script>
    function togglePwd() {
        const pwd  = document.getElementById('pwd');
        const icon = document.getElementById('eye-icon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.className = 'fa-regular fa-eye-slash';
        } else {
            pwd.type = 'password';
            icon.className = 'fa-regular fa-eye';
        }
    }
    </script>
</body>
</html>
