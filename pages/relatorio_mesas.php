<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Mesas — Atlas</title>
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

$contas = [
    ['numeroMesa' => 1, 'garcom' => 'João Mendes', 'dataAbertura' => '2026-06-01', 'horaAbertura' => '12:30', 'valorTotal' => 98.00,  'status' => 'fechada'],
    ['numeroMesa' => 2, 'garcom' => 'Pedro Alves', 'dataAbertura' => '2026-06-01', 'horaAbertura' => '13:10', 'valorTotal' => 60.00,  'status' => 'fechada'],
    ['numeroMesa' => 3, 'garcom' => 'Ana Souza',   'dataAbertura' => '2026-06-02', 'horaAbertura' => '19:45', 'valorTotal' => 120.00, 'status' => 'fechada'],
    ['numeroMesa' => 4, 'garcom' => 'João Mendes', 'dataAbertura' => '2026-06-02', 'horaAbertura' => '20:00', 'valorTotal' => 63.00,  'status' => 'aberta'],
];

$resultado = [];

if (isset($_POST['dataInicio'])) {
    foreach ($contas as $conta) {
        if ($conta['dataAbertura'] >= $_POST['dataInicio'] && $conta['dataAbertura'] <= $_POST['dataFim']) {
            $resultado[] = $conta;
        }
    }
}

$voltar = ($login == 'Proprietário') ? 'proprietario' : 'gerente';
?>
    <div class="card card-wide">
        <h1>Relatório de Mesas</h1>

        <form method="POST" action="?login=<?php echo $login; ?>">
            <label>Data início</label>
            <input type="date" name="dataInicio" required>
            <label>Data fim</label>
            <input type="date" name="dataFim" required>
            <input type="submit" value="Gerar Relatório">
        </form>

        <?php if (isset($_POST['dataInicio'])): ?>
            <?php if (count($resultado) > 0): ?>
                <table>
                    <tr><th>Mesa</th><th>Garçom</th><th>Data</th><th>Hora</th><th>Total</th><th>Status</th></tr>
                    <?php foreach ($resultado as $c): ?>
                        <tr>
                            <td><?php echo $c['numeroMesa']; ?></td>
                            <td><?php echo $c['garcom']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($c['dataAbertura'])); ?></td>
                            <td><?php echo $c['horaAbertura']; ?></td>
                            <td>R$ <?php echo number_format($c['valorTotal'], 2, ',', '.'); ?></td>
                            <td><?php echo ucfirst($c['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p class="msg-erro" style="margin-top:16px">Nenhuma conta encontrada no período.</p>
            <?php endif; ?>
        <?php endif; ?>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>