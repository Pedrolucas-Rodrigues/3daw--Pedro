<?php
require_once __DIR__ . '/../config/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $path=''): string { return BASE_URL . ($path ? '/' . ltrim($path, '/') : ''); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('Solicitação inválida (CSRF). Atualize a página e tente novamente.'); }
}
function require_login(): void { if (empty($_SESSION['user'])) redirect('login.php'); }
function require_client(): void { require_login(); if ($_SESSION['user']['tipo_usuario'] !== 'cliente') redirect('admin/index.php'); }
function require_admin(): void { require_login(); if ($_SESSION['user']['tipo_usuario'] !== 'admin') redirect('cliente/index.php'); }
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="notice '.h($f['type']).'">'.h($f['message']).'</div>'; unset($_SESSION['flash']); }
}
function money($value): string { return 'R$ ' . number_format((float)$value, 2, ',', '.'); }
