<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelar Conta — Atlas</title>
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

$contas = [
    ['id' => 1, 'numeroMesa' => 1, 'garcom' => 'João Mendes', 'horaAbertura' => '12:30', 'pedidos' => 0],
    ['id' => 2, 'numeroMesa' => 2, 'garcom' => 'Pedro Alves', 'horaAbertura' => '13:10', 'pedidos' => 2],
    ['id' => 3, 'numeroMesa' => 3, 'garcom' => 'Ana Souza',   'horaAbertura' => '19:45', 'pedidos' => 0],
];

$mensagem = '';

if (isset($_POST['numeroMesa'])) {
    $contaEncontrada = null;
    foreach ($contas as $c) {
        if ($c['numeroMesa'] == $_POST['numeroMesa']) {
            $contaEncontrada = $c;
        }
    }
    if ($contaEncontrada == null) {
        $mensagem = "Mesa " . $_POST['numeroMesa'] . " não encontrada.";
    } elseif ($contaEncontrada['pedidos'] > 0) {
        $mensagem = "Não é possível cancelar. A mesa " . $_POST['numeroMesa'] . " possui pedidos. Use Fechar Conta.";
    } else {
        $mensagem = "Conta da mesa " . $_POST['numeroMesa'] . " cancelada com sucesso!";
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
        <h1>Cancelar Conta</h1>
        <p class="subtitulo">Só é possível cancelar contas sem pedidos</p>

        <?php if ($mensagem != ''): ?>
            <p class="<?php echo strpos($mensagem, 'sucesso') !== false ? 'msg-ok' : 'msg-erro'; ?>">
                <?php echo $mensagem; ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="?login=<?php echo $login; ?>">
            <input type="number" name="numeroMesa" placeholder="Número da mesa" required>
            <input type="submit" value="Cancelar Conta">
        </form>

        <hr class="divisor">
        <p class="subtitulo">Contas abertas</p>
        <table>
            <tr><th>Mesa</th><th>Garçom</th><th>Hora</th><th>Pedidos</th></tr>
            <?php foreach ($contas as $c): ?>
                <tr>
                    <td><?php echo $c['numeroMesa']; ?></td>
                    <td><?php echo $c['garcom']; ?></td>
                    <td><?php echo $c['horaAbertura']; ?></td>
                    <td><?php echo $c['pedidos']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>