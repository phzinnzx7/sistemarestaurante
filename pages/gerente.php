<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerente — Atlas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
$login = $_GET['login'] ?? '';
$gerentes = ['Gerente' => '12345'];

if (!isset($gerentes[$login])) {
    header("Location: ../login.php");
    exit();
}
?>
    <div class="card">
        <h1>Restaurante Atlas</h1>
        <p class="subtitulo">Login — <?php echo $login; ?></p>
        <hr class="divisor">

        <!-- Checkboxes das abas -->
        <input class="aba-radio" type="radio" name="abas" id="aba1" checked>
        <input class="aba-radio" type="radio" name="abas" id="aba2">

        <!-- Botões das abas -->
        <div class="abas">
            <label class="aba-label" for="aba1">Aba Gerente</label>
            <label class="aba-label" for="aba2">Aba Garçom</label>
        </div>

        <!-- Conteúdos -->
        <div class="conteudos">
            <div class="aba-conteudo conteudo1">
                <ul class="menu">
                    <li><a href="cadastrar_garcom.php?login=<?php echo $login; ?>">Cadastrar Garçom</a></li>
                    <li><a href="cadastrar_produto.php?login=<?php echo $login; ?>">Cadastrar Produto</a></li>
                    <li><a href="visualizar_produtos.php?login=<?php echo $login; ?>">Visualizar Produtos</a></li>
                    <li><a href="comissoes.php?login=<?php echo $login; ?>">Calcular Comissões</a></li>
                    <li><a href="relatorio_mesas.php?login=<?php echo $login; ?>">Relatório de Mesas</a></li>
                </ul>
            </div>
            <div class="aba-conteudo conteudo2">
                <ul class="menu">
                    <li><a href="abrir_conta.php?login=<?php echo $login; ?>">Abrir Conta</a></li>
                    <li><a href="associar_produto.php?login=<?php echo $login; ?>">Associar Produto</a></li>
                    <li><a href="cancelar_conta.php?login=<?php echo $login; ?>">Cancelar Conta</a></li>
                    <li><a href="fechar_conta.php?login=<?php echo $login; ?>">Fechar Conta</a></li>
                    <li><a href="excluir_pedido.php?login=<?php echo $login; ?>">Excluir Pedido</a></li>
                </ul>
            </div>
        </div>

        <ul class="menu" style="margin-top:20px">
            <li class="sair"><a href="../login.php">Sair</a></li>
        </ul>
    </div>
</body>
</html>