<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Comissões — Atlas</title>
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

$garcons = [
    ['nome' => 'João Mendes', 'totalVendido' => 1850.00],
    ['nome' => 'Pedro Alves', 'totalVendido' => 2300.00],
    ['nome' => 'Ana Souza',   'totalVendido' => 980.00],
];

$resultado = [];

if (isset($_POST['mes'])) {
    foreach ($garcons as $g) {
        $resultado[] = [
            'nome'         => $g['nome'],
            'totalVendido' => $g['totalVendido'],
            'comissao'     => $g['totalVendido'] * 0.10
        ];
    }
}

$voltar = ($login == 'Proprietário') ? 'proprietario' : 'gerente';
?>
    <div class="card">
        <h1>Comissões</h1>
        <p class="subtitulo">10% sobre o total vendido no mês</p>

        <form method="POST" action="?login=<?php echo $login; ?>">
            <label>Mês</label>
            <select name="mes" required>
                <option value="">Selecione</option>
                <option value="01">Janeiro</option>
                <option value="02">Fevereiro</option>
                <option value="03">Março</option>
                <option value="04">Abril</option>
                <option value="05">Maio</option>
                <option value="06">Junho</option>
                <option value="07">Julho</option>
                <option value="08">Agosto</option>
                <option value="09">Setembro</option>
                <option value="10">Outubro</option>
                <option value="11">Novembro</option>
                <option value="12">Dezembro</option>
            </select>
            <input type="number" name="ano" placeholder="Ano (ex: 2026)" required>
            <input type="submit" value="Gerar">
        </form>

        <?php if (count($resultado) > 0): ?>
            <table>
                <tr><th>Garçom</th><th>Total Vendido</th><th>Comissão (10%)</th></tr>
                <?php foreach ($resultado as $r): ?>
                    <tr>
                        <td><?php echo $r['nome']; ?></td>
                        <td>R$ <?php echo number_format($r['totalVendido'], 2, ',', '.'); ?></td>
                        <td>R$ <?php echo number_format($r['comissao'],     2, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>