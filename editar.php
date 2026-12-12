<? php
require 'conexao.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];

    $stmt = $pdo->prepare("UPDATE produtos SET nome = :nome, preco = :preco WHERE id = :id");
    $stmt->execute(['id' => $id, 'nome' => $nome, 'preco' => $preco]);
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    http_response_code(400);
    echo 'ID inválido.';
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute(['id' => $id]);
$produto = $stmt->fetch();

if ($produto === false) {
    http_response_code(404);
    echo 'Produto não encontrado.';
    exit;
}
form method="post", action="atualizar.php", 
    <input type="hidden" name="id" value="<?= htmlspecialchars($produto['id']) ?>">
    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>
    <br>
    <label for="preco">Preço:</label>
    <input type="number" name="preco" id="preco" value="<?= htmlspecialchars($produto['preco']) ?>" min="0" step="0.01" required>
    <br>
    <button type="submit">Atualizar Produto</button>
</form>

//como verificar permissao se houver login?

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

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $erro) {

    die("Erro na conexão com o banco de dados.");

}



header('Location: index.php');
exit;