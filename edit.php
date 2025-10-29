<?php
require 'db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM materiais WHERE id = ?");
$stmt->execute([$id]);
$material = $stmt->fetch();

if (!$material) {
    die("Material não encontrado!");
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $unidade = trim($_POST['unidade']);
    $estoque = (int)$_POST['estoque'];
    $preco = (float)$_POST['preco'];

    if ($nome && $unidade && $estoque >= 0 && $preco >= 0) {
        $stmt = $pdo->prepare("UPDATE materiais SET nome=?, unidade=?, estoque_atual=?, preco=? WHERE id=?");
        $stmt->execute([$nome, $unidade, $estoque, $preco, $id]);
        $msg = "Atualizado com sucesso!";
    } else {
        $msg = "Erro: campos inválidos!";
    }
}
?>

<h1>Editar Material</h1>
<form method="post">
    Nome: <input name="nome" value="<?= htmlspecialchars($material['nome']) ?>" required><br>
    Unidade: <input name="unidade" value="<?= htmlspecialchars($material['unidade']) ?>" required><br>
    Estoque Atual: <input type="number" name="estoque" min="0" value="<?= $material['estoque_atual'] ?>" required><br>
    Preço: <input type="number" name="preco" min="0" step="0.01" value="<?= $material['preco'] ?>" required><br>
    <button type="submit">Salvar</button>
</form>
<p><?= htmlspecialchars($msg) ?></p>
<a href="index.php">Voltar</a>