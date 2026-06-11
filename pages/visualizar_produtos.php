<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos — Atlas</title>
    <link rel="stylesheet" href="../css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php
$login = $_GET['login'] ?? '';
$permitidos = ['Proprietário' => '1234', 'Gerente' => '12345'];

if (!isset($permitidos[$login])) {
    header("Location: ../login.php");
    exit();
}

require_once '../produtos.php';

$mensagem      = '';
$produtoEditar = null;

if (isset($_GET['excluir'])) {
    $mensagem = "Produto excluído com sucesso!";
}

if (isset($_POST['alterar'])) {
    $mensagem = "Produto alterado com sucesso!";
}

if (isset($_GET['editar'])) {
    foreach ($produtos as $p) {
        if ($p['id'] == $_GET['editar']) {
            $produtoEditar = $p;
        }
    }
}

$voltar = ($login == 'Proprietário') ? 'proprietario' : 'gerente';
?>
    <div class="card card-wide">
        <h1>Produtos</h1>

        <?php if ($mensagem != ''): ?>
            <p class="msg-ok"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <div class="produtos-grid">
            <?php foreach ($produtos as $p): ?>
                <div class="produto-card">
                    <img src="<?php echo $p['img']; ?>" alt="<?php echo $p['nome']; ?>">
                    <div class="produto-info">
                        <p class="produto-nome"><?php echo $p['nome']; ?></p>
                        <p class="produto-preco">R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?></p>
                        <p class="produto-categoria"><?php echo $p['categoria']; ?> — <?php echo $p['porcao']; ?></p>
                        <p style="margin-top:8px">
                            <a class="alterar" href="?login=<?php echo $login; ?>&editar=<?php echo $p['id']; ?>">Alterar</a>
                            <a class="excluir" href="?login=<?php echo $login; ?>&excluir=<?php echo $p['id']; ?>" onclick="return confirm('Excluir este produto?')">Excluir</a>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($produtoEditar != null): ?>
            <hr class="divisor">
            <h1 style="font-size:1.1rem; margin-bottom:14px">Alterar Produto</h1>
            <form method="POST" action="?login=<?php echo $login; ?>">
                <input type="hidden" name="id"       value="<?php echo $produtoEditar['id']; ?>">
                <input type="text"   name="nome"     value="<?php echo $produtoEditar['nome']; ?>"   required>
                <input type="text"   name="porcao"   value="<?php echo $produtoEditar['porcao']; ?>" required>
                <input type="number" name="valor"    value="<?php echo $produtoEditar['valor']; ?>"  step="0.01" required>
                <select name="categoria" required>
                    <option value="Massas"     <?php if ($produtoEditar['categoria']=='Massas')     echo 'selected'; ?>>Massas</option>
                    <option value="Sobremesas" <?php if ($produtoEditar['categoria']=='Sobremesas') echo 'selected'; ?>>Sobremesas</option>
                    <option value="Bebidas"    <?php if ($produtoEditar['categoria']=='Bebidas')    echo 'selected'; ?>>Bebidas</option>
                    <option value="Refeições"  <?php if ($produtoEditar['categoria']=='Refeições')  echo 'selected'; ?>>Refeições</option>
                </select>
                <input type="submit" name="alterar" value="Salvar Alterações">
            </form>
        <?php endif; ?>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>