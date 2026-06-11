<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abrir Conta — Atlas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
$login = $_GET['login'] ?? '';

// Todos os cargos podem acessar páginas do garçom
$permitidos = ['Proprietário' => '1234', 'Gerente' => '12345', 'Garçom' => '123456'];

if (!isset($permitidos[$login])) {
    header("Location: ../login.php");
    exit();
}

$contas = [
    ['numeroMesa' => 1, 'garcom' => 'João Mendes', 'horaAbertura' => '12:30', 'status' => 'aberta'],
    ['numeroMesa' => 2, 'garcom' => 'Pedro Alves', 'horaAbertura' => '13:10', 'status' => 'aberta'],
];

$mensagem = '';

if (isset($_POST['numeroMesa'])) {
    $contas[] = [
        'numeroMesa'   => $_POST['numeroMesa'],
        'garcom'       => $login,
        'horaAbertura' => date('H:i'),
        'status'       => 'aberta'
    ];
    $mensagem = "Conta aberta para a mesa " . $_POST['numeroMesa'] . "!";
}

// Botão voltar leva para a página correta de acordo com o cargo
if ($login == 'Proprietário') {
    $voltar = 'proprietario';
} elseif ($login == 'Gerente') {
    $voltar = 'gerente';
} else {
    $voltar = 'garcom';
}
?>
    <div class="card">
        <h1>Abrir Conta</h1>

        <?php if ($mensagem != ''): ?>
            <p class="msg-ok"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form method="POST" action="?login=<?php echo $login; ?>">
            <input type="number" name="numeroMesa" placeholder="Número da mesa" required>
            <input type="submit" value="Abrir Conta">
        </form>

        <hr class="divisor">
        <p class="subtitulo">Contas abertas</p>
        <table>
            <tr><th>Mesa</th><th>Garçom</th><th>Hora</th><th>Status</th></tr>
            <?php foreach ($contas as $c): ?>
                <tr>
                    <td><?php echo $c['numeroMesa']; ?></td>
                    <td><?php echo $c['garcom']; ?></td>
                    <td><?php echo $c['horaAbertura']; ?></td>
                    <td><?php echo ucfirst($c['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>