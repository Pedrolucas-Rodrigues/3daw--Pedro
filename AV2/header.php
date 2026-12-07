<?php require_once __DIR__ . '/auth.php'; $pageTitle = $pageTitle ?? 'Albergue do Almeidão'; ?>
<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=h($pageTitle)?> | Albergue do Almeidão</title><link rel="stylesheet" href="<?=h(url('assets/css/style.css'))?>"></head><body>
<header class="site-header"><a class="brand" href="<?=h(url('index.php'))?>"><span class="brand-mark">A</span><span>Albergue do Almeidão<small>Seu lugar para descansar</small></span></a><nav>
<a href="<?=h(url('index.php'))?>">Início</a>
<?php if (!empty($_SESSION['user'])): ?>
<?php if ($_SESSION['user']['tipo_usuario']==='admin'): ?><a href="<?=h(url('admin/index.php'))?>">Administração</a><?php else: ?><a href="<?=h(url('cliente/index.php'))?>">Minha área</a><?php endif; ?>
<a href="<?=h(url('logout.php'))?>">Sair</a>
<?php else: ?><a href="<?=h(url('login.php'))?>">Entrar</a><a class="nav-cta" href="<?=h(url('cadastro.php'))?>">Criar conta</a><?php endif; ?>
</nav></header><main class="container"><?php show_flash(); ?>
