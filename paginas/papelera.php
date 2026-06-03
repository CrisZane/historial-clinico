<?php
$titulo_pagina = 'Eliminar y Archivados';
require_once __DIR__ . '/../includes/auth.php';
requiereRol('admin', 'admin_supremo');
require_once __DIR__ . '/../modelo/Usuario.php';
require_once __DIR__ . '/../modelo/Paciente.php';
require_once __DIR__ . '/../modelo/conexion.php';

$db = Conexion::getInstance()->getConexion();
try { $db->exec("DELETE FROM pacientes WHERE eliminado=1 AND fecha_eliminacion < DATE_SUB(NOW(),INTERVAL 15 DAY)"); } catch(Exception $e){}
try { $db->exec("DELETE FROM usuarios  WHERE eliminado=1 AND fecha_eliminacion < DATE_SUB(NOW(),INTERVAL 15 DAY)"); } catch(Exception $e){}

function fetchAll($db, $sql) { try { return $db->query($sql)->fetchAll(); } catch(Exception $e) { return []; } }

$pacientesArchivados = fetchAll($db, "SELECT p.*, u.nombre AS mn, u.apellido_paterno AS map FROM pacientes p LEFT JOIN usuarios u ON p.medico_id=u.id WHERE p.archivado=1 AND (p.eliminado=0 OR p.eliminado IS NULL) ORDER BY p.fecha_archivado DESC");
$pacientesPapelera   = fetchAll($db, "SELECT p.*, u.nombre AS mn, u.apellido_paterno AS map, DATEDIFF(DATE_ADD(p.fecha_eliminacion,INTERVAL 15 DAY),NOW()) AS dias FROM pacientes p LEFT JOIN usuarios u ON p.medico_id=u.id WHERE p.eliminado=1 ORDER BY p.fecha_eliminacion DESC");
$doctoresArchivados  = fetchAll($db, "SELECT * FROM usuarios WHERE rol IN ('medico','enfermera','recepcionista','laboratorista','secretaria') AND archivado=1 AND (eliminado=0 OR eliminado IS NULL) ORDER BY fecha_archivado DESC");
$doctoresPapelera    = fetchAll($db, "SELECT *, DATEDIFF(DATE_ADD(fecha_eliminacion,INTERVAL 15 DAY),NOW()) AS dias FROM usuarios WHERE rol IN ('medico','enfermera','recepcionista','laboratorista','secretaria') AND eliminado=1 ORDER BY fecha_eliminacion DESC");
$adminsArchivados    = fetchAll($db, "SELECT * FROM usuarios WHERE rol IN ('admin','admin_supremo') AND archivado=1 AND (eliminado=0 OR eliminado IS NULL) ORDER BY fecha_archivado DESC");
$adminsPapelera      = fetchAll($db, "SELECT *, DATEDIFF(DATE_ADD(fecha_eliminacion,INTERVAL 15 DAY),NOW()) AS dias FROM usuarios WHERE rol IN ('admin','admin_supremo') AND eliminado=1 ORDER BY fecha_eliminacion DESC");

$flash = $_SESSION['flash_ok'] ?? null; if ($flash) unset($_SESSION['flash_ok']);
$totalA = count($pacientesArchivados)+count($doctoresArchivados)+count($adminsArchivados);
$totalP = count($pacientesPapelera)+count($doctoresPapelera)+count($adminsPapelera);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<style>
.trash-layout{display:grid;grid-template-columns:1fr 1fr;gap:22px;align-items:start}
@media(max-width:900px){.trash-layout{grid-template-columns:1fr}}
.trash-panel{display:flex;flex-direction:column;gap:14px}
.trash-panel-hdr{display:flex;align-items:center;gap:10px;padding:13px 16px;border-radius:10px;font-weight:700;font-size:14.5px}
.trash-panel-hdr.arch{background:#edf2ff;color:#1e3a8a;border-left:4px solid var(--primary)}
.trash-panel-hdr.del{background:#fef2f2;color:#991b1b;border-left:4px solid var(--danger)}
.trash-panel-hdr .pc{margin-left:auto;font-size:11.5px;font-weight:600;background:rgba(0,0,0,.07);padding:2px 9px;border-radius:20px}
.trash-block{border:1px solid var(--border);border-radius:10px;overflow:hidden;background:#fff}
.trash-block-hdr{display:flex;align-items:center;gap:8px;padding:9px 13px;background:#fafbff;border-bottom:1px solid var(--border);font-size:12.5px;font-weight:700;color:var(--text)}
.bi{width:26px;height:26px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px}
.bi-b{background:#e0ecff;color:#0043a8}.bi-t{background:#ccfbf1;color:#0f766e}.bi-p{background:#ede9fe;color:#5b21b6}
.tr-row{display:flex;align-items:center;gap:9px;padding:9px 13px;border-bottom:1px solid #f1f5f9;transition:background .13s}
.tr-row:last-child{border-bottom:none}.tr-row:hover{background:#f7f9ff}
.tr-av{width:32px;height:32px;min-width:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff}
.tr-info{flex:1;min-width:0}
.tr-name{font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tr-sub{font-size:11px;color:var(--text-muted);margin-top:1px}
.tr-acts{display:flex;gap:5px;flex-shrink:0}
.cnt{font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px;background:#fef9c3;color:#92400e;white-space:nowrap}
.cnt.crit{background:#fee2e2;color:#991b1b}
.mini-empty{padding:18px;text-align:center;color:var(--text-muted);font-size:12.5px}
.mini-empty i{font-size:20px;display:block;margin-bottom:5px;opacity:.4}
</style>

<?php if ($flash): ?>
<div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:22px;">
    <div class="stat-card"><div class="stat-icon stat-icon-blue"><i class="fa-solid fa-archive"></i></div><div><div class="stat-value"><?= $totalA ?></div><div class="stat-label">Archivados</div></div></div>
    <div class="stat-card"><div class="stat-icon stat-icon-red"><i class="fa-solid fa-trash-can"></i></div><div><div class="stat-value"><?= $totalP ?></div><div class="stat-label">En papelera</div></div></div>
    <div class="stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#92400e,#f59e0b)"><i class="fa-solid fa-clock-rotate-left"></i></div><div><div class="stat-value">15</div><div class="stat-label">Días antes de borrar</div></div></div>
</div>

<div class="trash-layout">

    <div class="trash-panel">
        <div class="trash-panel-hdr arch"><i class="fa-solid fa-archive"></i> Archivados<span class="pc"><?= $totalA ?> registros</span></div>
        <p style="font-size:11.5px;color:var(--text-muted);margin:-6px 0 2px 2px;"><i class="fa-solid fa-info-circle"></i> Se conservan indefinidamente. Puedes restaurar o mover a papelera.</p>

        <div class="trash-block">
            <div class="trash-block-hdr"><div class="bi bi-b"><i class="fa-solid fa-users"></i></div> Pacientes <span class="badge badge-blue" style="margin-left:auto;"><?= count($pacientesArchivados) ?></span></div>
            <?php if (empty($pacientesArchivados)): ?><div class="mini-empty"><i class="fa-solid fa-archive"></i>Sin pacientes archivados</div>
            <?php else: foreach ($pacientesArchivados as $p):
                $n=trim($p['nombre'].' '.$p['apellido_paterno'].' '.($p['apellido_materno']??''));
                $i=strtoupper(substr($p['nombre'],0,1).substr($p['apellido_paterno'],0,1));
                $f=!empty($p['fecha_archivado'])?date('d/m/Y',strtotime($p['fecha_archivado'])):'—'; ?>
            <div class="tr-row">
                <div class="tr-av" style="background:#0052cc"><?= $i ?></div>
                <div class="tr-info">
                    <div class="tr-name"><?= htmlspecialchars($n) ?></div>
                    <div class="tr-sub">
                        <span class="badge badge-blue" style="font-size:10px"><?= htmlspecialchars($p['numero_expediente']) ?></span>
                        <?php if(!empty($p['mn'])): ?> · <span style="color:#0f766e;font-weight:600;"><i class="fa-solid fa-user-doctor"></i> Dr. <?= htmlspecialchars(trim($p['mn'].' '.$p['map'])) ?></span><?php endif; ?>
                        · Archivo: <?= $f ?>
                        <?php if(!empty($p['archivado_motivo'])): ?><div style="margin-top:2px;font-style:italic;color:#64748b;font-size:10.5px;"><i class="fa-solid fa-comment-dots"></i> Motivo: <?= htmlspecialchars($p['archivado_motivo']) ?></div><?php endif; ?>
                    </div>
                </div>
                <div class="tr-acts">
                    <a href="../controlador/EliminarRegistro.php?accion=restaurar_paciente_archivo&id=<?= $p['id'] ?>" class="btn btn-sm btn-primary" title="Restaurar"><i class="fa-solid fa-rotate-left"></i></a>
                    <a href="../controlador/EliminarRegistro.php?accion=mover_papelera_paciente&id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" title="Papelera" onclick="return confirm('¿Mover a papelera? Se borrará en 15 días.')"><i class="fa-solid fa-trash"></i></a>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>

        <div class="trash-block">
            <div class="trash-block-hdr"><div class="bi bi-t"><i class="fa-solid fa-user-doctor"></i></div> Doctores <span class="badge badge-blue" style="margin-left:auto;"><?= count($doctoresArchivados) ?></span></div>
            <?php if (empty($doctoresArchivados)): ?><div class="mini-empty"><i class="fa-solid fa-archive"></i>Sin doctores archivados</div>
            <?php else: foreach ($doctoresArchivados as $u):
                $n=trim($u['nombre'].' '.$u['apellido_paterno'].' '.($u['apellido_materno']??''));
                $i=strtoupper(substr($u['nombre'],0,1).substr($u['apellido_paterno'],0,1));
                $f=!empty($u['fecha_archivado'])?date('d/m/Y',strtotime($u['fecha_archivado'])):'—'; ?>
            <div class="tr-row">
                <div class="tr-av" style="background:#0f766e"><?= $i ?></div>
                <div class="tr-info"><div class="tr-name"><?= htmlspecialchars($n) ?></div><div class="tr-sub"><span class="badge badge-teal" style="font-size:10px"><?= ucfirst($u['rol']) ?></span> · <?= $f ?></div></div>
                <div class="tr-acts">
                    <a href="../controlador/EliminarRegistro.php?accion=restaurar_usuario_archivo&id=<?= $u['id'] ?>" class="btn btn-sm btn-primary" title="Restaurar"><i class="fa-solid fa-rotate-left"></i></a>
                    <a href="../controlador/EliminarRegistro.php?accion=mover_papelera_usuario&id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" title="Papelera" onclick="return confirm('¿Mover a papelera? Se borrará en 15 días.')"><i class="fa-solid fa-trash"></i></a>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>

        <div class="trash-block">
            <div class="trash-block-hdr"><div class="bi bi-p"><i class="fa-solid fa-shield-halved"></i></div> Administradores <span class="badge badge-purple" style="margin-left:auto;"><?= count($adminsArchivados) ?></span></div>
            <?php if (empty($adminsArchivados)): ?><div class="mini-empty"><i class="fa-solid fa-archive"></i>Sin admins archivados</div>
            <?php else: foreach ($adminsArchivados as $a):
                $n=trim($a['nombre'].' '.$a['apellido_paterno'].' '.($a['apellido_materno']??''));
                $i=strtoupper(substr($a['nombre'],0,1).substr($a['apellido_paterno'],0,1));
                $f=!empty($a['fecha_archivado'])?date('d/m/Y',strtotime($a['fecha_archivado'])):'—';
                $lbl=$a['rol']==='admin_supremo'?'Supremo':'Admin'; ?>
            <div class="tr-row">
                <div class="tr-av" style="background:#5b21b6"><?= $i ?></div>
                <div class="tr-info"><div class="tr-name"><?= htmlspecialchars($n) ?></div><div class="tr-sub"><span class="badge badge-purple" style="font-size:10px"><?= $lbl ?></span> · <?= $f ?></div></div>
                <div class="tr-acts">
                    <a href="../controlador/EliminarRegistro.php?accion=restaurar_usuario_archivo&id=<?= $a['id'] ?>" class="btn btn-sm btn-primary" title="Restaurar"><i class="fa-solid fa-rotate-left"></i></a>
                    <a href="../controlador/EliminarRegistro.php?accion=mover_papelera_usuario&id=<?= $a['id'] ?>" class="btn btn-sm btn-danger" title="Papelera" onclick="return confirm('¿Mover a papelera? Se borrará en 15 días.')"><i class="fa-solid fa-trash"></i></a>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <div class="trash-panel">
        <div class="trash-panel-hdr del"><i class="fa-solid fa-trash-can"></i> Papelera<span class="pc"><?= $totalP ?> registros</span></div>
        <p style="font-size:11.5px;color:var(--text-muted);margin:-6px 0 2px 2px;"><i class="fa-solid fa-clock"></i> Se eliminan permanente a los 15 días. El número muestra días restantes.</p>

        <?php
        $bloquesPapelera = [
            ['titulo'=>'Pacientes','items'=>$pacientesPapelera,'bi'=>'bi-b','icono'=>'fa-users','accion'=>'restaurar_paciente_papelera'],
            ['titulo'=>'Doctores', 'items'=>$doctoresPapelera, 'bi'=>'bi-t','icono'=>'fa-user-doctor','accion'=>'restaurar_usuario_papelera'],
            ['titulo'=>'Administradores','items'=>$adminsPapelera,'bi'=>'bi-p','icono'=>'fa-shield-halved','accion'=>'restaurar_usuario_papelera'],
        ];
        foreach ($bloquesPapelera as $bloque): ?>
        <div class="trash-block">
            <div class="trash-block-hdr"><div class="bi <?= $bloque['bi'] ?>"><i class="fa-solid <?= $bloque['icono'] ?>"></i></div> <?= $bloque['titulo'] ?> <span class="badge badge-red" style="margin-left:auto;"><?= count($bloque['items']) ?></span></div>
            <?php if (empty($bloque['items'])): ?><div class="mini-empty"><i class="fa-solid fa-trash-can"></i>Papelera vacía</div>
            <?php else: foreach ($bloque['items'] as $r):
                $n=trim($r['nombre'].' '.$r['apellido_paterno'].' '.($r['apellido_materno']??''));
                $ini=strtoupper(substr($r['nombre'],0,1).substr($r['apellido_paterno'],0,1));
                $dias=(int)($r['dias']??0); $crit=$dias<=3;
                $sub=isset($r['numero_expediente'])?"<span class='badge badge-gray' style='font-size:10px'>{$r['numero_expediente']}</span>":(isset($r['rol'])?ucfirst($r['rol']):'');
                $fechaEl=!empty($r['fecha_eliminacion'])?date('d/m/Y',strtotime($r['fecha_eliminacion'])):'—'; ?>
            <div class="tr-row">
                <div class="tr-av" style="background:#64748b"><?= $ini ?></div>
                <div class="tr-info">
                    <div class="tr-name"><?= htmlspecialchars($n) ?></div>
                    <div class="tr-sub">
                        <?= $sub ?> · Eliminación: <?= $fechaEl ?>
                        <?php if($bloque['titulo']==='Pacientes' && !empty($r['mn'])): ?>
                        <br><span style="color:#0f766e;font-weight:600;font-size:10.5px;"><i class="fa-solid fa-user-doctor"></i> Dr. <?= htmlspecialchars(trim($r['mn'].' '.$r['map'])) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="tr-acts">
                    <span class="cnt <?= $crit?'crit':'' ?>"><?= $dias ?>d</span>
                    <a href="../controlador/EliminarRegistro.php?accion=<?= $bloque['accion'] ?>&id=<?= $r['id'] ?>" class="btn btn-sm btn-primary" title="Restaurar"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
