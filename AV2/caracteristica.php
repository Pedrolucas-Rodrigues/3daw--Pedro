<?php

$pdo = new PDO('sqlite:albergue.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("CREATE TABLE IF NOT EXISTS camas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    numero VARCHAR(20) NOT NULL,
    quarto VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
)");


if (isset($_GET['excluir'])) {
    $stmt = $pdo->prepare("DELETE FROM camas WHERE id = ?");
    $stmt->execute([$_GET['excluir']]);
    header("Location: index.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = $_POST['id'] ?? '';
    $numero = $_POST['numero'];
    $quarto = $_POST['quarto'];
    $status = $_POST['status'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE camas SET numero = ?, quarto = ?, status = ? WHERE id = ?");
        $stmt->execute([$numero, $quarto, $status, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO camas (numero, quarto, status) VALUES (?, ?, ?)");
        $stmt->execute([$numero, $quarto, $status]);
    }
    header("Location: index.php");
    exit;
}


$cama_editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare("SELECT * FROM camas WHERE id = ?");
    $stmt->execute([$_GET['editar']]);
    $cama_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}


$camas = $pdo->query("SELECT * FROM camas ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);








?>