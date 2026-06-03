<?php
/** ArchivarUsuario.php — Archiva un usuario. Roles: admin, admin_supremo */
session_start();
require_once __DIR__.'/../includes/auth.php';
requiereRol('admin','admin_supremo');
require_once __DIR__.'/../modelo/Usuario.php';
$id=(int)($_GET['id']??$_POST['id']??0); $motivo=trim($_POST['motivo']??'Archivado por el administrador'); $tab=$_GET['tab']??$_POST['tab']??'doctores';
if(!$id){header("Location: ../paginas/papelera.php?tab=$tab");exit;}
(new Usuario())->archivarUsuario($id,$motivo);
$_SESSION['flash_ok']='Usuario archivado.'; header("Location: ../paginas/papelera.php?tab=$tab"); exit;
