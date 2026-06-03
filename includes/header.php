<?php
$script_dir = dirname($_SERVER['SCRIPT_FILENAME']);
$doc_root   = $_SERVER['DOCUMENT_ROOT'];
$relative   = ltrim(str_replace($doc_root, '', $script_dir), '/');
$depth      = $relative === '' ? 0 : count(explode('/', $relative));
$base       = str_repeat('../', $depth);

$rol           = $_SESSION['usuario_rol'] ?? '';
$nombre_sesion = $_SESSION['usuario_nombre'] ?? '';
$titulo_pagina = $titulo_pagina ?? 'SIHC';

function navActivo($buscar) {
    return strpos($_SERVER['PHP_SELF'], $buscar) !== false ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo_pagina) ?> — SIHC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>estilo/estilo.css?v=7.0">
</head>
<body>
<div class="app-layout">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">S</div>
            <div class="logo-text">
                <span class="logo-main">SIHC</span>
                <span class="logo-sub">Historial Clínico</span>
            </div>
        </div>

        <nav class="sidebar-nav">

            <?php if ($rol === 'admin_supremo'): ?>
                <a href="<?= $base ?>paginas/dashboard/supremo.php"  class="nav-item <?= navActivo('supremo') ?>"><i class="fa-solid fa-gauge-high"></i><span>Inicio</span></a>
                <a href="<?= $base ?>paginas/dashboard/medicos.php"  class="nav-item <?= navActivo('medicos') ?>"><i class="fa-solid fa-user-doctor"></i><span>Médicos</span></a>
                <a href="<?= $base ?>paginas/pacientes.php"          class="nav-item <?= navActivo('pacientes') ?>"><i class="fa-solid fa-users"></i><span>Pacientes</span></a>
                <a href="<?= $base ?>paginas/ver_todo.php"           class="nav-item <?= navActivo('ver_todo') ?>"><i class="fa-solid fa-table-list"></i><span>Ver todo</span></a>
                <a href="<?= $base ?>paginas/papelera.php"           class="nav-item nav-item--danger <?= navActivo('papelera') ?>"><i class="fa-solid fa-trash-can"></i><span>Eliminar</span></a>


            <?php elseif ($rol === 'admin'): ?>
                <a href="<?= $base ?>paginas/dashboard/admin.php"    class="nav-item <?= navActivo('admin') ?>"><i class="fa-solid fa-gauge-high"></i><span>Inicio</span></a>
                <a href="<?= $base ?>paginas/dashboard/medicos.php"  class="nav-item <?= navActivo('medicos') ?>"><i class="fa-solid fa-user-doctor"></i><span>Médicos</span></a>
                <a href="<?= $base ?>paginas/pacientes.php"          class="nav-item <?= navActivo('pacientes') ?>"><i class="fa-solid fa-users"></i><span>Pacientes</span></a>
                <a href="<?= $base ?>paginas/ver_todo.php"           class="nav-item <?= navActivo('ver_todo') ?>"><i class="fa-solid fa-table-list"></i><span>Ver todo</span></a>
                <a href="<?= $base ?>paginas/papelera.php"           class="nav-item nav-item--danger <?= navActivo('papelera') ?>"><i class="fa-solid fa-trash-can"></i><span>Eliminar</span></a>


            <?php elseif ($rol === 'paciente'): ?>
                <a href="<?= $base ?>paginas/dashboard/paciente.php" class="nav-item <?= navActivo('paciente') ?>"><i class="fa-solid fa-house-medical"></i><span>Mi espacio</span></a>
                <a href="<?= $base ?>paginas/mis_citas.php"          class="nav-item <?= navActivo('mis_citas') ?>"><i class="fa-regular fa-calendar"></i><span>Mis citas</span></a>

            <?php elseif ($rol === 'secretaria'): ?>
                <a href="<?= $base ?>paginas/dashboard/secretaria.php" class="nav-item <?= navActivo('secretaria') ?>"><i class="fa-solid fa-gauge-high"></i><span>Inicio</span></a>
                <a href="<?= $base ?>paginas/pacientes.php"            class="nav-item <?= navActivo('pacientes') ?>"><i class="fa-solid fa-users"></i><span>Pacientes</span></a>
                <a href="<?= $base ?>paginas/nuevo_paciente.php"       class="nav-item <?= navActivo('nuevo_paciente') ?>"><i class="fa-solid fa-user-plus"></i><span>Nuevo paciente</span></a>
                <a href="<?= $base ?>paginas/citas.php"                class="nav-item <?= navActivo('citas') ?>"><i class="fa-regular fa-calendar-check"></i><span>Citas</span></a>


            <?php else: ?>
                <a href="<?= $base ?>paginas/dashboard/medico.php"   class="nav-item <?= navActivo('medico') ?>"><i class="fa-solid fa-gauge-high"></i><span>Inicio</span></a>
                <a href="<?= $base ?>paginas/pacientes.php"          class="nav-item <?= navActivo('pacientes') ?>"><i class="fa-solid fa-users"></i><span>Mis pacientes</span></a>
                <a href="<?= $base ?>paginas/nuevo_paciente.php"     class="nav-item <?= navActivo('nuevo_paciente') ?>"><i class="fa-solid fa-user-plus"></i><span>Nuevo paciente</span></a>
                <a href="<?= $base ?>paginas/citas.php"              class="nav-item <?= navActivo('citas') ?>"><i class="fa-regular fa-calendar-check"></i><span>Citas</span></a>

            <?php endif; ?>

            <div class="nav-separator"><span>SISTEMA</span></div>
            <a href="<?= $base ?>controlador/Logout.php" class="nav-item nav-item--logout"><i class="fa-solid fa-right-from-bracket"></i><span>Cerrar sesión</span></a>
        </nav>

        <div class="sidebar-user">
            <div class="user-avatar"><?= strtoupper(substr($nombre_sesion, 0, 2)) ?></div>
            <div class="user-info">
                <span class="user-name"><?= htmlspecialchars($nombre_sesion) ?></span>
                <span class="user-role"><?= ucfirst(str_replace('_', ' ', $rol)) ?></span>
            </div>
        </div>
    </aside>

    <main class="main-content" id="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <h1 class="page-title"><?= htmlspecialchars($titulo_pagina) ?></h1>
            </div>
            <div class="topbar-right">
                <span class="fecha-actual"><i class="fa-regular fa-calendar"></i> <?= date('d/m/Y') ?></span>
            </div>
        </div>
        <div class="content-wrapper">
