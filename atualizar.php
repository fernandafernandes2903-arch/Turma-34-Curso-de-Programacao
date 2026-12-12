<?php
require 'conexao.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    echo 'ID inválido.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];

    $stmt = $pdo->prepare("UPDATE produtos SET nome = :nome, preco = :preco WHERE id = :id");
    $stmt->execute(['nome' => $nome, 'preco' => $preco, 'id' => $id]);
}

$stmt = $pdo->prepare("SELECT 1 FROM produtos WHERE id = :id");
$stmt->execute(['id' => $id]);
if ($stmt->fetch() === false) {
    http_response_code(404);
    echo 'Produto não encontrado.';
    exit;
}

// Não bastar rowCount() === 0: pode ser "não existe" ou "nada mudou". Use o SELECT antes.

header('Location: index.php'); exit;