<?php
require 'conexao.php';

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT); 
if (!$id || $id < 1) {
    http_response_code(400);
    echo 'ID inválido.';
    exit;
}
$sql = 'DELETE FROM produtos WHERE id = :id';

// $stmt->rowCount() === 1 → removido; === 0 → id inexistente.

// Proteção (como nos slides): POST + autorização + CSRF + confirmação se for irreversível.
$csrf = $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
//  campo hidden name="csrf" em todos os formulários de escrita;

$token = $_POST['csrf'] ?? '';
if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
    http_response_code(403);
    echo 'Token CSRF inválido.';
    exit;
}
// (Se a autenticação da Aula 19 estiver em uso, verificar session_start() + login.)


header('Location: index.php'); exit