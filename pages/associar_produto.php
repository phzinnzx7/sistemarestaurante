<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Associar Produto — Atlas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
$login = $_GET['login'] ?? '';
$permitidos = ['Proprietário' => '1234', 'Gerente' => '12345', 'Garçom' => '123456'];

if (!isset($permitidos[$login])) {
    header("Location: ../login.php");
    exit();
}

require_once '../produtos.php';

$pedidos = [
    ['mesa' => 1, 'produto' => 'Frango Grelhado', 'quantidade' => 2, 'subtotal' => 70.00],
    ['mesa' => 2, 'produto' => 'Coca-Cola',        'quantidade' => 3, 'subtotal' => 24.00],
];

$mensagem = '';

if (isset($_POST['numeroMesa'])) {
    $produtoSelecionado = null;
    foreach ($produtos as $p) {
        if ($p['id'] == $_POST['codProduto']) {
            $produtoSelecionado = $p;
        }
    }
    if ($produtoSelecionado != null) {
        $pedidos[] = [
            'mesa'       => $_POST['numeroMesa'],
            'produto'    => $produtoSelecionado['nome'],
            'quantidade' => $_POST['quantidade'],
            'subtotal'   => $produtoSelecionado['valor'] * $_POST['quantidade']
        ];
        $mensagem = "Produto associado à mesa " . $_POST['numeroMesa'] . " com sucesso!";
    }
}

if ($login == 'Proprietário') {
    $voltar = 'proprietario';
} elseif ($login == 'Gerente') {
    $voltar = 'gerente';
} else {
    $voltar = 'garcom';
}
?>
    <div class="card card-wide">
        <h1>Associar Produto</h1>

        <?php if ($mensagem != ''): ?>
            <p class="msg-ok"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form method="POST" action="?login=<?php echo $login; ?>">
            <input type="number" name="numeroMesa" placeholder="Número da mesa" required>
            <label>Produto</label>
            <select name="codProduto" required>
                <option value="">Selecione</option>
                <?php foreach ($produtos as $p): ?>
                    <option value="<?php echo $p['id']; ?>">
                        <?php echo $p['nome']; ?> — R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="quantidade" placeholder="Quantidade" min="1" required>
            <input type="submit" value="Salvar">
        </form>

        <hr class="divisor">
        <p class="subtitulo">Cardápio</p>
        <div class="produtos-grid">
            <?php foreach ($produtos as $p): ?>
                <div class="produto-card">
                    <img src="<?php echo $p['img']; ?>" alt="<?php echo $p['nome']; ?>">
                    <div class="produto-info">
                        <p class="produto-nome"><?php echo $p['nome']; ?></p>
                        <p class="produto-preco">R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?></p>
                        <p class="produto-categoria"><?php echo $p['categoria']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <hr class="divisor">
        <p class="subtitulo">Pedidos realizados</p>
        <table>
            <tr><th>Mesa</th><th>Produto</th><th>Qtd</th><th>Subtotal</th></tr>
            <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td><?php echo $p['mesa']; ?></td>
                    <td><?php echo $p['produto']; ?></td>
                    <td><?php echo $p['quantidade']; ?></td>
                    <td>R$ <?php echo number_format($p['subtotal'], 2, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>