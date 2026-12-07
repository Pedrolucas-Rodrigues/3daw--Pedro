<?php
require_once __DIR__.'/../config/conexao.php'; require_once __DIR__.'/../includes/auth.php';
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('login.php'); check_csrf();
$email=strtolower(trim($_POST['email']??'')); $senha=$_POST['senha']??'';
$stmt=$pdo->prepare('SELECT id,nome,email,senha,tipo_usuario FROM usuarios WHERE email=?');$stmt->execute([$email]);$u=$stmt->fetch();
if(!$u||!password_verify($senha,$u['senha'])){flash('E-mail ou senha incorretos.','error');redirect('login.php');}
session_regenerate_id(true); $_SESSION['user']=['id'=>(int)$u['id'],'nome'=>$u['nome'],'email'=>$u['email'],'tipo_usuario'=>$u['tipo_usuario']];
redirect($u['tipo_usuario']==='admin'?'admin/index.php':'cliente/index.php');
