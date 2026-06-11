<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garçom — Atlas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
$login = $_GET['login'] ?? '';
$garcons = ['Garçom' => '123456'];

if (!isset($garcons[$login])) {
    header("Location: ../login.php");
    exit();
}
?>
    <div class="card">
        <h1>Restaurante Atlas</h1>
        <p class="subtitulo">Login — <?php echo $login; ?></p>
        <hr class="divisor">

        <ul class="menu">
            <li><a href="abrir_conta.php?login=<?php echo $login; ?>">Abrir Conta</a></li>
            <li><a href="associar_produto.php?login=<?php echo $login; ?>">Associar Produto</a></li>
            <li><a href="cancelar_conta.php?login=<?php echo $login; ?>">Cancelar Conta</a></li>
            <li><a href="fechar_conta.php?login=<?php echo $login; ?>">Fechar Conta</a></li>
            <li><a href="excluir_pedido.php?login=<?php echo $login; ?>">Excluir Pedido</a></li>
            <li class="sair"><a href="../login.php">Sair</a></li>
        </ul>
    </div>
</body>
</html>