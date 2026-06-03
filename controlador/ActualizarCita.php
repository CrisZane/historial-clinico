<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header('Location: ../index.php'); exit; }

require_once __DIR__ . '/../modelo/conexion.php';
require_once __DIR__ . '/../modelo/Cita.php';

$id     = (int)($_GET['id']     ?? 0);
$estado = trim($_GET['estado']  ?? '');

$estadosValidos = ['pendiente','confirmada','cancelada','completada'];
if (!$id || !in_array($estado, $estadosValidos)) {
    header('Location: ../paginas/citas.php');
    exit;
}

$db   = Conexion::getInstance()->getConexion();
$stmt = $db->prepare("UPDATE citas SET estado=?, updated_at=NOW() WHERE id=?");
$stmt->execute([$estado, $id]);

$_SESSION['flash_ok'] = 'Cita actualizada a: ' . ucfirst($estado) . '.';
header('Location: ../paginas/citas.php');
exit;
