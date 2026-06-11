<?php

$usuarios = [
    'proprietario' => ['Proprietário' => '1234'],
    'gerente'      => ['Gerente'      => '12345'],
    'garcom'       => ['Garçom'       => '123456']
];

$erro = false;

if (isset($_POST['login'])) {
    $login = $_POST['login'];
    $senha = $_POST['senha'];
    $cargo = $_POST['cargo'];

    if (isset($usuarios[$cargo][$login]) && $usuarios[$cargo][$login] == $senha) {
        if ($cargo == 'proprietario') {
            header("Location: pages/proprietario.php?login=$login");
        } elseif ($cargo == 'gerente') {
            header("Location: pages/gerente.php?login=$login");
        } else {
            header("Location: pages/garcom.php?login=$login");
        }
        exit();
    } else {
        $erro = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurante Atlas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="card">
        <h1>Restaurante Atlas</h1>
        <p class="subtitulo">Faça login para continuar</p>

        <?php if ($erro): ?>
            <p class="msg-erro">Login ou senha inválidos!</p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="text"     name="login" placeholder="Login"  required>
            <input type="password" name="senha" placeholder="Senha"  required>
            <label>Cargo</label>
            <select name="cargo">
                <option value="proprietario">Proprietário</option>
                <option value="gerente">Gerente</option>
                <option value="garcom">Garçom</option>
            </select>
            <input type="submit" value="Entrar">
        </form>
    </div>
</body>
</html>