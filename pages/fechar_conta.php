<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fechar Conta — Atlas</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/fechar_conta.css">
</head>
<body>
<?php
$login = $_GET['login'] ?? '';
$permitidos = ['Proprietário' => '1234', 'Gerente' => '12345', 'Garçom' => '123456'];

if (!isset($permitidos[$login])) {
    header("Location: ../login.php");
    exit();
}

$contas = [
    ['numeroMesa' => 1, 'garcom' => 'João Mendes', 'horaAbertura' => '12:30', 'valorTotal' => 98.00, 'pedidos' => [
        ['produto' => 'Frango Grelhado', 'quantidade' => 2, 'subtotal' => 70.00],
        ['produto' => 'Coca-Cola',       'quantidade' => 2, 'subtotal' => 16.00],
        ['produto' => 'Pudim',           'quantidade' => 1, 'subtotal' => 12.00],
    ]],
    ['numeroMesa' => 2, 'garcom' => 'Pedro Alves', 'horaAbertura' => '13:10', 'valorTotal' => 60.00, 'pedidos' => [
        ['produto' => 'Macarrão Bolonhesa', 'quantidade' => 1, 'subtotal' => 28.00],
        ['produto' => 'Suco de Laranja',    'quantidade' => 2, 'subtotal' => 20.00],
        ['produto' => 'Pudim',              'quantidade' => 1, 'subtotal' => 12.00],
    ]],
];

$mensagem    = '';
$contaAberta = null;

if (isset($_GET['mesa'])) {
    foreach ($contas as $c) {
        if ($c['numeroMesa'] == $_GET['mesa']) {
            $contaAberta = $c;
        }
    }
    if ($contaAberta == null) {
        $mensagem = "Mesa " . $_GET['mesa'] . " não encontrada.";
    }
}

if (isset($_POST['numeroMesa'])) {
    $mensagem    = "Conta da mesa " . $_POST['numeroMesa'] . " fechada com sucesso!";
    $contaAberta = null;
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
        <h1>Fechar Conta</h1>

        <?php if ($mensagem != ''): ?>
            <p class="<?php echo strpos($mensagem, 'sucesso') !== false ? 'msg-ok' : 'msg-erro'; ?>">
                <?php echo $mensagem; ?>
            </p>
        <?php endif; ?>

        <form method="GET" action="">
            <input type="hidden" name="login" value="<?php echo $login; ?>">
            <input type="number" name="mesa" placeholder="Número da mesa" required>
            <input type="submit" value="Buscar Mesa">
        </form>

        <?php if ($contaAberta != null): ?>
            <div class="comprovante">
                <h2>Restaurante Atlas</h2>
                <h2>COMPROVANTE</h2>
                <div class="linha"></div>
                <p>Mesa: <?php echo $contaAberta['numeroMesa']; ?></p>
                <p>Garçom: <?php echo $contaAberta['garcom']; ?></p>
                <p>Abertura: <?php echo $contaAberta['horaAbertura']; ?></p>
                <p>Data: <?php echo date('d/m/Y'); ?></p>
                <div class="linha"></div>
                <?php foreach ($contaAberta['pedidos'] as $p): ?>
                    <p><?php echo $p['produto']; ?> x<?php echo $p['quantidade']; ?> ... R$ <?php echo number_format($p['subtotal'], 2, ',', '.'); ?></p>
                <?php endforeach; ?>
                <div class="linha"></div>
                <p class="total">TOTAL: R$ <?php echo number_format($contaAberta['valorTotal'], 2, ',', '.'); ?></p>
                <div class="linha"></div>
                <p style="text-align:center; color:#b0a090; font-size:0.78rem">Obrigado pela visita!</p>
                <button class="btn-imprimir" onclick="window.print()">Imprimir Comprovante</button>
            </div>

            <form method="POST" action="?login=<?php echo $login; ?>" style="margin-top:16px">
                <input type="hidden" name="numeroMesa" value="<?php echo $contaAberta['numeroMesa']; ?>">
                <input type="submit" value="Fechar Conta">
            </form>
        <?php endif; ?>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>