<?php
session_start();

if (!isset($_SESSION['farmacia'])) {
    $_SESSION['farmacia'] = [];
}

function buscarMedicamento($nome)
{
    $resultados = [];
    foreach ($_SESSION['farmacia'] as $med) {
        if (stripos($med['nome'], $nome) !== false) {
            $resultados[] = $med;
        }
    }
    return $resultados;
}

if (isset($_POST['acao']) && $_POST['acao'] === 'cadastrar') {
    $novo = [
        'id' => uniqid(),
        'nome' => ucfirst(trim($_POST['nome'])),
        'preco' => floatval($_POST['preco']),
        'quantidade' => intval($_POST['quantidade'])
    ];
    $_SESSION['farmacia'][] = $novo;
    $mensagem = "Medicamento '{$novo['nome']}' cadastrado com sucesso!";
}

if (isset($_POST['acao']) && $_POST['acao'] === 'editar') {
    foreach ($_SESSION['farmacia'] as &$med) {
        if ($med['id'] === $_POST['id']) {
            $med['nome'] = ucfirst(trim($_POST['nome']));
            $med['preco'] = floatval($_POST['preco']);
            $med['quantidade'] = intval($_POST['quantidade']);
            $mensagem = "Medicamento atualizado com sucesso!";
            break;
        }
    }
}

if (isset($_GET['excluir'])) {
    $_SESSION['farmacia'] = array_filter($_SESSION['farmacia'], function ($med) {
        return $med['id'] !== $_GET['excluir'];
    });
    $mensagem = "🗑️ Medicamento removido com sucesso!";
}

$busca = $_GET['busca'] ?? '';
$lista = $busca ? buscarMedicamento($busca) : $_SESSION['farmacia'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">

    <title>Farmácia - CRUD</title>

</head>
<body>
    <h1>Sistema de Farmácia</h1>

    <?php if (!empty($mensagem)): ?>
        <div class="msg"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <h2>Cadastrar / Editar Medicamento</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?= $_GET['editar'] ?? '' ?>">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br>

        <label>Preço (R$):</label><br>
        <input type="number" step="0.01" name="preco" required><br>

        <label>Quantidade:</label><br>
        <input type="number" name="quantidade" required><br>

        <button type="submit" name="acao" value="<?= isset($_GET['editar']) ? 'editar' : 'cadastrar' ?>" class="btn">
            <?= isset($_GET['editar']) ? 'Salvar Alterações' : 'Cadastrar' ?>
        </button>
    </form>

    <h2>Buscar Medicamento</h2>
    <form method="get">
        <input type="text" name="busca" placeholder="Digite o nome" value="<?= htmlspecialchars($busca) ?>">
        <button type="submit" class="btn">Buscar</button>
        <a href="farmacia.php" class="btn">Limpar</a>
    </form>

    <h2>Lista de Medicamentos</h2>
    <?php if (empty($lista)): ?>
        <p>Nenhum medicamento encontrado.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Nome</th>
                <th>Preço (R$)</th>
                <th>Quantidade</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($lista as $med): ?>
                <tr>
                    <td><?= htmlspecialchars($med['nome']) ?></td>
                    <td><?= number_format($med['preco'], 2, ',', '.') ?></td>
                    <td><?= $med['quantidade'] ?></td>
                    <td>
                        <a href="?editar=<?= $med['id'] ?>">Editar</a> |
                        <a href="?excluir=<?= $med['id'] ?>" class="excluir" onclick="return confirm('Excluir este medicamento?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>