<?php
require 'db.php';

$busca = $_GET['busca'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM materiais WHERE nome LIKE ?");
$stmt->execute(["%$busca%"]);
$materiais = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Farmácia Vila Boa</h1>
<form method="get">
    <input type="text" name="busca" placeholder="Buscar por nome..." value="<?= htmlspecialchars($busca) ?>">
    <button type="submit">Buscar</button>
    <a href="create.php">Adicionar</a>
</form>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th><th>Nome</th><th>Unidade</th><th>Estoque</th><th>Preço</th>
    </tr>
    <?php foreach ($materiais as $m): ?>
    <tr>
        <td><?= $m['id'] ?></td>
        <td><?= htmlspecialchars($m['nome']) ?></td>
        <td><?= htmlspecialchars($m['unidade']) ?></td>
        <td><?= $m['estoque_atual'] ?></td>
        <td>R$ <?= number_format($m['preco'], 2, ',', '.') ?></td>
        <td>
            <a href="edit.php?id=<?= $m['id'] ?>">Editar</a> |
            <a href="delete.php?id=<?= $m['id'] ?>" onclick="return confirm('Excluir este item?')">Excluir</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
