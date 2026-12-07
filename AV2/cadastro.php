<?php
require_once __DIR__.'/../config/conexao.php'; require_once __DIR__.'/../includes/auth.php';
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('cadastro.php'); check_csrf();
$nome=trim($_POST['nome']??''); $email=strtolower(trim($_POST['email']??'')); $telefone=trim($_POST['telefone']??''); $senha=$_POST['senha']??''; $conf=$_POST['confirmar_senha']??'';
if($nome===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($senha)<8||$senha!==$conf){flash('Confira os dados. A senha precisa ter ao menos 8 caracteres.','error');redirect('cadastro.php');}
try{$stmt=$pdo->prepare('INSERT INTO usuarios(nome,email,telefone,senha,tipo_usuario) VALUES(?,?,?,?,\'cliente\')');$stmt->execute([$nome,$email,$telefone,password_hash($senha,PASSWORD_DEFAULT)]);flash('Conta criada! Faça login para continuar.');redirect('login.php');}catch(PDOException $e){flash('Esse e-mail já está cadastrado ou houve um erro.','error');redirect('cadastro.php');}
