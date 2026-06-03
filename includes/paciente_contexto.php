<?php
/** paciente_contexto.php — Barra persistente de contexto del paciente. */
if (!isset($paciente) || !$paciente) return;
$nombreContexto = htmlspecialchars(trim($paciente['nombre'].' '.$paciente['apellido_paterno'].' '.($paciente['apellido_materno']??'')));
$inicialesContexto = strtoupper(substr($paciente['nombre'],0,1).substr($paciente['apellido_paterno'],0,1));
?>
<div class="paciente-context-bar">
    <div class="paciente-context-info">
        <div class="paciente-avatar-sm"><?= $inicialesContexto ?></div>
        <div>
            <span class="paciente-context-name"><?= $nombreContexto ?></span>
            <span class="paciente-context-meta"><i class="fa-solid fa-folder"></i> <?= htmlspecialchars($paciente['numero_expediente']) ?> &middot; <?= $edad ?> a&ntilde;os &middot; <?= ucfirst($paciente['sexo']) ?></span>
        </div>
    </div>
    <a href="<?= $base ?? '../' ?>paginas/paciente.php?id=<?= $paciente_id ?>" class="btn btn-sm btn-secondary"><i class="fa-solid fa-arrow-left"></i> Expediente</a>
</div>
