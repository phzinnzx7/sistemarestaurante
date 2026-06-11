<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Garçom — Atlas</title>
    <link rel="stylesheet" href="../css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php
require_once '../usuario.php';

$login = $_GET['login'] ?? '';
$permitidos = ['Proprietário' => '1234', 'Gerente' => '12345'];

if (!isset($permitidos[$login])) {
    header("Location: ../login.php");
    exit();
}

$garcons = [
    new Usuario('João Mendes', '1995-05-10', '(85) 98111-1111', 'Rua A, 100', 33344455566),
    new Usuario('Pedro Alves', '1998-11-20', '(85) 98222-2222', 'Rua B, 200', 44455566677),
    new Usuario('Ana Souza',   '2000-02-14', '(85) 98333-3333', 'Rua C, 300', 55566677788),
];

$mensagem = '';

if (isset($_POST['nome'])) {
    $garcons[] = new Usuario(
        $_POST['nome'], $_POST['dataNasc'],
        $_POST['telefone'], $_POST['endereco'], $_POST['cpf']
    );
    $mensagem = "Garçom cadastrado com sucesso!";
}

$voltar = ($login == 'Proprietário') ? 'proprietario' : 'gerente';
?>
    <div class="card">
        <h1>Cadastrar Garçom</h1>

        <?php if ($mensagem != ''): ?>
            <p class="msg-ok"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form method="POST" action="?login=<?php echo $login; ?>">
            <input type="text"   name="nome"         placeholder="Nome completo" required>
            <input type="text"   name="telefone"     placeholder="Telefone (88 99445-1284)" required>
            <input type="text"   name="endereco"     placeholder="Endereço"      required>
            <input type="text" name="cpf"          placeholder="CPF (111.222.333-44)" required>
            <label> Data de Nascimento: </label>
            <input type="date"   name="dataNasc" required>
            <label>Escolaridade</label>
            <select name="escolaridade" required>
                <option value="">Selecione</option>
                <option value="Fundamental">Fundamental</option>
                <option value="Médio">Médio</option>
                <option value="Superior">Superior</option>
            </select>
            <input type="submit" value="Salvar">
        </form>

        <hr class="divisor">
        <p class="subtitulo">Garçons cadastrados</p>
        <table>
            <tr><th>Nome</th><th>Telefone</th><th>Endereço</th></tr>
            <?php foreach ($garcons as $g): ?>
                <tr>
                    <td><?php echo $g->nome; ?></td>
                    <td><?php echo $g->telefone; ?></td>
                    <td><?php echo $g->endereco; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a class="voltar" href="<?php echo $voltar; ?>.php?login=<?php echo $login; ?>">Voltar</a>
    </div>
</body>
</html>