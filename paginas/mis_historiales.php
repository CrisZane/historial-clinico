<?php
$titulo_pagina = 'Mis Historiales Llenados';
require_once __DIR__ . '/../includes/auth.php';
requiereRol('medico','enfermera','recepcionista','laboratorista','admin','admin_supremo');
require_once __DIR__ . '/../modelo/Historial.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/conexion.php';

$db = Conexion::getInstance()->getConexion();
$medicoId = $_SESSION['usuario_id'];
$esAdmin  = tieneRol('admin','admin_supremo');

$filtroTipo  = $_GET['tipo']  ?? '';
$filtroPac   = trim($_GET['pac'] ?? '');
$filtroFecha = $_GET['fecha'] ?? '';

$registros = [];
$totalPorTipo = [];

foreach (Historial::$tipos as $clave => $info) {
    $tabla = $info['tabla'];
    try {
        $where = $esAdmin ? '1=1' : 'h.medico_id = :mid';
        $params = $esAdmin ? [] : [':mid' => $medicoId];

        if ($filtroTipo && $filtroTipo !== $clave) continue;
        if ($filtroFecha) {
            $where .= ' AND DATE(h.created_at) = :fecha';
            $params[':fecha'] = $filtroFecha;
        }

        $sql = "SELECT h.id, h.paciente_id, h.created_at,
                       p.nombre, p.apellido_paterno, p.apellido_materno, p.numero_expediente
                FROM {$tabla} h
                INNER JOIN pacientes p ON p.id = h.paciente_id
                WHERE {$where}";

        if ($filtroPac) {
            $sql .= ' AND (p.nombre LIKE :q OR p.apellido_paterno LIKE :q OR p.numero_expediente LIKE :q)';
            $params[':q'] = "%{$filtroPac}%";
        }

        $sql .= ' ORDER BY h.created_at DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $filas = $stmt->fetchAll();

        $totalPorTipo[$clave] = count($filas);

        foreach ($filas as $fila) {
            $registros[] = array_merge($fila, [
                '_tipo_clave'   => $clave,
                '_tipo_nombre'  => $info['nombre'],
                '_tipo_color'   => $info['color'],
                '_tipo_icono'   => $info['icono'],
            ]);
        }
    } catch (Exception $e) {
        $totalPorTipo[$clave] = 0;
    }
}

usort($registros, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));

$flash = $_SESSION['flash_ok'] ?? null;
if ($flash) unset($_SESSION['flash_ok']);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<?php if ($flash): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<div style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;margin-bottom:20px;">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;flex:1;">
        <div class="search-box" style="max-width:260px;flex:1;">
            <i class="fa-solid fa-search"></i>
            <input type="text" name="pac" placeholder="Buscar paciente..." value="<?= htmlspecialchars($filtroPac) ?>">
        </div>
        <select name="tipo" style="border:1.5px solid var(--border-dark);border-radius:8px;padding:8px 12px;font-size:13px;color:var(--text);background:#fff;cursor:pointer;">
            <option value="">Todos los tipos</option>
            <?php foreach (Historial::$tipos as $k => $t): ?>
            <option value="<?= $k ?>" <?= $filtroTipo === $k ? 'selected' : '' ?>><?= htmlspecialchars($t['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="fecha" value="<?= htmlspecialchars($filtroFecha) ?>" style="border:1.5px solid var(--border-dark);border-radius:8px;padding:8px 12px;font-size:13px;color:var(--text);background:#fff;">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Filtrar</button>
        <?php if ($filtroTipo || $filtroPac || $filtroFecha): ?>
        <a href="mis_historiales.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i> Limpiar</a>
        <?php endif; ?>
    </form>
    <a href="seleccionar_historial.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Llenar nuevo</a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:10px;margin-bottom:22px;">
    <?php foreach (Historial::$tipos as $k => $t):
        $n = $totalPorTipo[$k] ?? 0;
        if (!$n && !$filtroTipo) continue;
    ?>
    <a href="?tipo=<?= $k ?>" style="text-decoration:none;">
        <div style="background:#fff;border:2px solid <?= $filtroTipo===$k ? $t['color'] : 'var(--border)' ?>;border-radius:10px;padding:12px 14px;display:flex;align-items:center;gap:10px;transition:border-color .15s;cursor:pointer;">
            <div style="width:32px;height:32px;border-radius:8px;background:<?= $t['color'] ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fa-solid <?= $t['icono'] ?>" style="color:#fff;font-size:14px;"></i>
            </div>
            <div>
                <div style="font-size:18px;font-weight:800;color:var(--text);line-height:1;"><?= $n ?></div>
                <div style="font-size:10.5px;color:var(--text-muted);line-height:1.3;margin-top:2px;"><?= $t['nombre'] ?></div>
            </div>
        </div>
    </a>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-clipboard-list" style="color:var(--primary);"></i> Historiales registrados (<?= count($registros) ?>)</span>
    </div>
    <div class="card-body card-body-flush">
        <?php if (empty($registros)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-file-medical"></i>
            <p>No se encontraron historiales<?= $filtroPac ? " para \"$filtroPac\"" : '' ?></p>
            <a href="seleccionar_historial.php" class="btn btn-primary btn-sm" style="margin-top:10px;"><i class="fa-solid fa-plus"></i> Llenar primer historial</a>
        </div>
        <?php else: ?>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Paciente</th>
                        <th>Expediente</th>
                        <th>Fecha y hora</th>
                        <th>Ver</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($registros as $r):
                    $nombrePac = trim($r['nombre'].' '.$r['apellido_paterno'].' '.($r['apellido_materno']??''));
                    $fechaFmt  = date('d/m/Y', strtotime($r['created_at']));
                    $horaFmt   = date('H:i', strtotime($r['created_at']));
                ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:28px;height:28px;border-radius:7px;background:<?= $r['_tipo_color'] ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fa-solid <?= $r['_tipo_icono'] ?>" style="color:#fff;font-size:12px;"></i>
                            </div>
                            <span style="font-size:12.5px;font-weight:600;"><?= htmlspecialchars($r['_tipo_nombre']) ?></span>
                        </div>
                    </td>
                    <td style="font-weight:500;"><?= htmlspecialchars($nombrePac) ?></td>
                    <td><span class="badge badge-blue"><?= htmlspecialchars($r['numero_expediente']) ?></span></td>
                    <td>
                        <span style="font-size:13px;"><?= $fechaFmt ?></span>
                        <span style="font-size:11.5px;color:var(--text-muted);margin-left:4px;"><?= $horaFmt ?></span>
                    </td>
                    <td>
                        <a href="ver_historial.php?tipo=<?= urlencode($r['_tipo_clave']) ?>&id=<?= $r['id'] ?>" class="btn btn-sm btn-secondary">
                            <i class="fa-solid fa-eye"></i> Ver
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
