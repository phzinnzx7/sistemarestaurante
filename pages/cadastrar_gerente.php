<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Gerente — Atlas</title>
    <link rel="stylesheet" href="../css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php
require_once '../usuario.php';

$login = $_GET['login'] ?? '';
$proprietarios = ['Proprietário' => '1234'];

if (!isset($proprietarios[$login])) {
    header("Location: ../login.php");
    exit();
}

$gerentes = [
    new Usuario('Carlos Silva',  '1980-03-12', '(85) 99111-1111', 'Rua das Flores, 10', 11122233344),
    new Usuario('Fernanda Lima', '1990-07-25', '(85) 99222-2222', 'Av. Central, 200',   22233344455),
];

$mensagem = '';

if (isset($_POST['nome'])) {
    $gerentes[] = new Usuario(
        $_POST['nome'], $_POST['dataNasc'],
        $_POST['telefone'], $_POST['endereco'], $_POST['cpf']
    );
    $mensagem = "Gerente cadastrado com sucesso!";
}
?>
    <div class="card">
        <h1>Cadastrar Gerente</h1>

        <?php if ($mensagem != ''): ?>
            <p class="msg-ok"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form method="POST" action="?login=<?php echo $login; ?>">
            <input type="text"   name="nome"     placeholder="Nome completo" required>
            <input type="text"   name="telefone" placeholder="Telefone (88) 99888-7777" maxlength="15" required>
            <input type="text"   name="endereco" placeholder="Endereço"      required>
            <input type="text" name="cpf"      placeholder="CPF (111.222.333-44)" maxlength="14" required>
            <label> Data de Nascimento: </label>
            <input type="date"   name="dataNasc" required>
            <input type="submit" value="Salvar">
        </form>

        <hr class="divisor">
        <p class="subtitulo">Gerentes cadastrados</p>
        <table>
            <tr><th>Nome</th><th>Telefone</th><th>Endereço</th></tr>
            <?php foreach ($gerentes as $g): ?>
                <tr>
                    <td><?php echo $g->nome; ?></td>
                    <td><?php echo $g->telefone; ?></td>
                    <td><?php echo $g->endereco; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a class="voltar" href="proprietario.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>