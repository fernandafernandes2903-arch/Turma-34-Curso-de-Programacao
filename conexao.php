<?php
$dsn = 'mysql:host=localhost;dbname=loja_pdo1;charset=utf8mb4';

$dbUser = 'root';
$dbPass = '@11Sucesso';

$dbUser = ($dbUser === false || $dbUser === '') ? 'root' : $dbUser;
$dbPass = ($dbPass === false) ? '' : $dbPass;

$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $opcoes);
} catch (PDOException $e) {
    // Log protegido; o usuário recebe apenas uma mensagem genérica.
    error_log('Falha na conexão PDO: ' . $e->getMessage());
    http_response_code(500);
    exit($e);
}