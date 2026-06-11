<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto — Atlas</title>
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

$mensagem = '';

if (isset($_POST['nome'])) {
    $produtos[] = [
        'id'        => count($produtos) + 1,
        'nome'      => $_POST['nome'],
        'porcao'    => $_POST['porcao'],
        'valor'     => $_POST['valor'],
        'categoria' => $_POST['categoria'],
        'img'       => '../images/' . $_POST['img']
    ];
    $mensagem = "Produto cadastrado com sucesso!";
}

$voltar = ($login == 'Proprietário') ? 'proprietario' : 'gerente';
?>
    <div class="card card-wide">
        <h1>Cadastrar Produto</h1>

        <?php if ($mensagem != ''): ?>
            <p class="msg-ok"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form method="POST" action="?login=<?php echo $login; ?>">
            <input type="text"   name="nome"      placeholder="Nome do produto"           required>
            <input type="text"   name="porcao"    placeholder="Porção / tamanho"          required>
            <input type="number" name="valor"     placeholder="Valor (R$)" step="0.01"    required>
            <label>Categoria</label>
            <select name="categoria" required>
                <option value="">Selecione</option>
                <option value="Massas">Massas</option>
                <option value="Sobremesas">Sobremesas</option>
                <option value="Bebidas">Bebidas</option>
                <option value="Refeições">Refeições</option>
            </select>
            <input type="text" name="img" placeholder="Nome da imagem (ex: frango-grelhado.jpg)" required>
            <input type="submit" value="Salvar">
        </form>

        <hr class="divisor">
        <p class="subtitulo">Produtos cadastrados</p>
        <div class="produtos-grid">
            <?php foreach ($produtos as $p): ?>
                <div class="produto-card">
                    <img src="<?php echo $p['img']; ?>" alt="<?php echo $p['nome']; ?>">
                    <div class="produto-info">
                        <p class="produto-nome"><?php echo $p['nome']; ?></p>
                        <p class="produto-preco">R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?></p>
                        <p class="produto-categoria"><?php echo $p['categoria']; ?> — <?php echo $p['porcao']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>