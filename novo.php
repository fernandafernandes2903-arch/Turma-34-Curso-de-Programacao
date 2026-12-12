<? php
require 'conexao.php';
form method="post" action="novo.php">
    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" required>
    <br>
    <label for="preco">Preço:</label>
    <input type="number" name="preco" id="preco" min="0" step="0.01" required>
    <br>
    <button type="submit">Criar Produto</button>

   $preco = float filter_var($_POST['preco'], FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 0]]);
   $_SERVER['REQUEST_METHOD'] === 'POST';
   $nome = is_string filter_var($_POST['nome'], FILTER_SANITIZE_STRING), mb_strlen <= 100, trim;

   INSERT (int)$pdo->lastInsertId();

   if ($preco === false || $nome === false) {
    http_response_code(400);
    echo 'Nome e preço são obrigatórios.';
    exit;
}
if ($preco < 0) {
    http_response_code(400);
    echo 'O preço deve ser maior ou igual a zero.';
    exit;
}
if (http_response_code(500)) {
    echo "Código executado incorretamente";
}

header('Location: index.php'); exit;




