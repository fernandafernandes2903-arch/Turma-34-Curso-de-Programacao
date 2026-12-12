<?php
require 'conexao.php';

$host = "localhost";
$banco = "loja_pdo1";
$usuario = "root";
$senha = "@11Sucesso";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
};

function limpar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

$mensagem = "";
$produto = null;

// SALVAR NOVO PRODUTO
if (isset($_POST['cadastrar'])) {

    $sql = "INSERT INTO produtos (nome, preco, quantidade)
            VALUES (:nome, :preco, :quantidade)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nome' => $_POST['nome'],
        ':preco' => $_POST['preco'],
        ':quantidade' => $_POST['quantidade']
    ]);

    header("Location: index.php?mensagem=cadastrado");
    exit;
}

// ATUALIZAR PRODUTO
if (isset($_POST['salvar'])) {

    $sql = "UPDATE produtos SET
            nome = :nome,
            preco = :preco,
            quantidade = :quantidade
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nome' => $_POST['nome'],
        ':preco' => $_POST['preco'],
        ':quantidade' => $_POST['quantidade'],
        ':id' => $_POST['id']
    ]);

    header("Location: index.php?id=" . (int)$_POST['id'] . "&mensagem=salvo");
    exit;
}

// EXCLUIR PRODUTO
if (isset($_POST['excluir'])) {

    $stmt = $pdo->prepare(
        "DELETE FROM produtos WHERE id = :id"
    );

    $stmt->execute([':id' => $_POST['id']]);

    header("Location: index.php?mensagem=excluido");
    exit;
}

// BUSCAR PRODUTO SELECIONADO
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $stmt = $pdo->prepare(
        "SELECT * FROM produtos WHERE id = :id"
    );

    $stmt->execute([':id' => $_GET['id']]);

    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
}

// LISTAR TODOS OS PRODUTOS
$stmt = $pdo->query(
    "SELECT * FROM produtos ORDER BY nome ASC"
);

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['mensagem'])) {
    $mensagens = [
        'cadastrado' => 'Produto cadastrado com sucesso!',
        'salvo' => 'Produto atualizado com sucesso!',
        'excluido' => 'Produto excluído com sucesso!'
    ];

    $mensagem = $mensagens[$_GET['mensagem']] ?? '';
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<title>Gerenciar Produtos</title>

<style>
body {
    font-family: Arial;
    background: #f1f1f1;
    padding: 30px;
}

.container {
    background: white;
    padding: 25px;
    max-width: 650px;
    margin: auto;
    border-radius: 10px;
}

h2 {
    color: #333;
}

select, input {
    width: 100%;
    padding: 12px;
    margin: 8px 0 15px;
    box-sizing: border-box;
}

button {
    padding: 12px 20px;
    border: none;
    cursor: pointer;
    color: white;
    border-radius: 5px;
    margin: 4px;
}

.selecionar {
    background: #2878c8;
}

.salvar {
    background: #168b45;
}

.excluir {
    background: #d93636;
}

.cadastrar {
    background: #7144a5;
}

.quadro {
    background: #f8f8f8;
    padding: 20px;
    border: 1px solid #ddd;
    margin-top: 20px;
    border-radius: 8px;
}

.mensagem {
    background: #d9f5df;
    padding: 12px;
    color: #17632b;
}
</style>
</head>

<body>

<div class="container">

<h2>Gerenciamento de Produtos</h2>

<?php if ($mensagem): ?>
    <p class="mensagem"><?= limpar($mensagem) ?></p>
<?php endif; ?>

<!-- SELEÇÃO DE PRODUTOS -->

<form method="GET" action="index.php">

<label>Selecione um produto:</label>

<select name="id" required>

    <option value="">Escolha um produto</option>

    <?php foreach ($produtos as $p): ?>

<option value="<?= $p['id'] ?>"
    <?= ($produto && $produto['id'] == $p['id']) ? 'selected' : '' ?>>
    <?= limpar($p['nome']) ?>
</option>

<?php endforeach; ?>

</select>

<button type="submit" class="selecionar">
    Selecionar produto
</button>

</form>

<!-- QUADRO DO PRODUTO SELECIONADO -->

<div class="quadro">

<h3>Dados do produto selecionado</h3>

<?php if ($produto): ?>

<form method="POST" action="index.php">

<input type="hidden" name="id"
       value="<?= $produto['id'] ?>">

<label>Nome do produto:</label>

<input type="text" name="nome"
       value="<?= limpar($produto['nome']) ?>" required>

<label>Preço:</label>

<input type="number" name="preco"
       step="0.01" min="0"
       value="<?= limpar($produto['preco']) ?>" required>

<label>Quantidade:</label>

<input type="number" name="quantidade"
       min="0"
       value="<?= limpar($produto['quantidade']) ?>" required>

<button type="submit" name="salvar" class="salvar">
    Salvar alterações
</button>

<button type="submit" name="excluir" class="excluir"
        onclick="return confirm('Deseja excluir este produto?')">
    Excluir produto
</button>

</form>

<?php else: ?>

<p>Selecione um produto na lista acima para visualizar seus dados.</p>

<?php endif; ?>

</div>

<!-- CADASTRAR NOVO PRODUTO -->

<div class="quadro">

<h3>Cadastrar novo produto</h3>

<form method="POST" action="index.php">

<label>Nome:</label>
<input type="text" name="nome" required>

<label>Preço:</label>
<input type="number" name="preco"
       step="0.01" min="0" required>

<label>Quantidade:</label>
<input type="number" name="quantidade"
       min="0" required>

<button type="submit" name="cadastrar" class="cadastrar">
    Cadastrar produto
</button>

</form>

</div>

</div>

</body>
</html>

    $sql = "SELECT * FROM produtos";

    $consulta = $pdo->query($sql);

    $produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

    foreach ($produtos as $produto) {

        echo "<br>Produto: " . $produto["nome"];
        echo " - Preço: R$ " . $produto["preco"];

    }

} catch (PDOException $erro) {

    echo "Erro: " . $erro->getMessage();

}

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $erro) {

    die("Erro na conexão: " . $erro->getMessage());

}

try {require __DIR__.'conexao.php'; echo 'conexao realizada!';}
catch (PDOException $e){
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Falha na conexão';};

$id = filter_input(INPUT_GET, 'id',
    FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400); exit;
};

$stmt = $pdo->prepare(
 'SELECT * FROM produtos WHERE id = :id');
$stmt->execute(['id' => $id]);
$produto = $stmt->fetch();

// CONSULTAR PRODUTOS

$sql = "SELECT * FROM produtos ORDER BY nome ASC";
$consulta = $pdo->query($sql);

$produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);



exit;