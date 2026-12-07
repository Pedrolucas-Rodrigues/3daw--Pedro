<?php
// Configure conforme seu XAMPP. No XAMPP padrão, root geralmente não possui senha.
$host = 'localhost'; $dbname = 'albergue_almeida'; $user = 'root'; $password = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco. Confira config/conexao.php e importe database/albergue.sql.');
}
