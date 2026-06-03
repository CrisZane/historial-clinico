<?php
$titulo_pagina = 'Ver Historial';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/Paciente.php';

$tipo = $_GET['tipo'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (!$tipo || !$id || !isset(Historial::$tipos[$tipo])) {
    header('Location: dashboard.php'); exit;
}

$historialModel = new Historial();
$registro = $historialModel->obtenerPorId($tipo, $id);
if (!$registro) { header('Location: dashboard.php'); exit; }

$infoTipo = Historial::$tipos[$tipo];
$paciente = (new Paciente())->obtenerPorId($registro['paciente_id']);
$edad = $paciente ? (new DateTime($paciente['fecha_nacimiento']))->diff(new DateTime())->y : '?';
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if (isset($_GET['exito'])): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Historial guardado correctamente.</div>
<?php endif; ?>

<!-- Header -->
<div class="paciente-header mb-6">
    <div style="display:flex;align-items:center;gap:14px;">
        <div class="historial-banner-icon">
            <i class="fa-solid <?= $infoTipo['icono'] ?>"></i>
        </div>
        <div>
            <div class="paciente-nombre"><?= htmlspecialchars($infoTipo['nombre']) ?></div>
            <?php if ($paciente): ?>
            <div class="paciente-expediente">
                <?= htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido_paterno'] . ' ' . ($paciente['apellido_materno'] ?? '')) ?>
                — <?= $edad ?> años — Exp. <?= htmlspecialchars($paciente['numero_expediente']) ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div style="display:flex;gap:8px;">
        <?php if ($paciente): ?>
        <a href="paciente.php?id=<?= $registro['paciente_id'] ?>" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Expediente</a>
        <?php endif; ?>
        <button onclick="window.print()" class="btn btn-secondary"><i class="fa-solid fa-print"></i> Imprimir</button>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">
            <i class="fa-solid fa-file-alt" style="color:<?= $infoTipo['color'] ?>;"></i>
            Registro del <?= date('d/m/Y H:i', strtotime($registro['created_at'])) ?>
        </span>
    </div>
    <div class="card-body">
        <div class="vh-field-grid">
        <?php
        $omitir = ['id', 'paciente_id', 'medico_id', 'created_at', 'updated_at'];
        foreach ($registro as $campo => $valor):
            if (in_array($campo, $omitir)) continue;
            if ($valor === null || $valor === '') continue;
            
            $label = ucwords(str_replace('_', ' ', $campo));
            
            // Try to decode JSON
            if (is_string($valor) && in_array($valor[0] ?? '', ['{', '['])) {
                $decoded = json_decode($valor, true);
                if ($decoded !== null) {
                    $valor = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                }
            }
            
            $isLong = strlen($valor) > 80;
        ?>
        <div class="vh-field<?= $isLong ? ' vh-field-wide' : '' ?>">
            <div class="vh-field-label">
                <?= htmlspecialchars($label) ?>
            </div>
            <div class="vh-field-value">
                <?= htmlspecialchars($valor) ?>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
