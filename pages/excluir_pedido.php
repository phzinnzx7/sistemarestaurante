<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Pedido — Atlas</title>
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

$pedidos = [
    ['id' => 1, 'mesa' => 1, 'produto' => 'Frango Grelhado',    'quantidade' => 2, 'subtotal' => 70.00],
    ['id' => 2, 'mesa' => 1, 'produto' => 'Coca-Cola',          'quantidade' => 2, 'subtotal' => 16.00],
    ['id' => 3, 'mesa' => 2, 'produto' => 'Macarrão Bolonhesa', 'quantidade' => 1, 'subtotal' => 28.00],
    ['id' => 4, 'mesa' => 2, 'produto' => 'Suco de Laranja',    'quantidade' => 2, 'subtotal' => 20.00],
];

$mensagem    = '';
$pedidosMesa = [];

if (isset($_GET['excluir'])) {
    $mensagem = "Pedido excluído com sucesso!";
}

if (isset($_GET['mesa'])) {
    foreach ($pedidos as $p) {
        if ($p['mesa'] == $_GET['mesa'] && $p['id'] != ($_GET['excluir'] ?? -1)) {
            $pedidosMesa[] = $p;
        }
    }
    if (count($pedidosMesa) == 0 && !isset($_GET['excluir'])) {
        $mensagem = "Nenhum pedido encontrado para essa mesa.";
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
    <div class="card">
        <h1>Excluir Pedido</h1>

        <?php if ($mensagem != ''): ?>
            <p class="<?php echo strpos($mensagem, 'sucesso') !== false ? 'msg-ok' : 'msg-erro'; ?>">
                <?php echo $mensagem; ?>
            </p>
        <?php endif; ?>

        <form method="GET" action="">
            <input type="hidden" name="login" value="<?php echo $login; ?>">
            <input type="number" name="mesa" placeholder="Número da mesa" required>
            <input type="submit" value="Buscar">
        </form>

        <?php if (count($pedidosMesa) > 0): ?>
            <hr class="divisor">
            <p class="subtitulo">Pedidos da mesa <?php echo $_GET['mesa']; ?></p>
            <table>
                <tr><th>Produto</th><th>Qtd</th><th>Subtotal</th><th>Ação</th></tr>
                <?php foreach ($pedidosMesa as $p): ?>
                    <tr>
                        <td><?php echo $p['produto']; ?></td>
                        <td><?php echo $p['quantidade']; ?></td>
                        <td>R$ <?php echo number_format($p['subtotal'], 2, ',', '.'); ?></td>
                        <td>
                            <a class="excluir" href="?login=<?php echo $login; ?>&mesa=<?php echo $p['mesa']; ?>&excluir=<?php echo $p['id']; ?>"
                               onclick="return confirm('Excluir este pedido?')">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>