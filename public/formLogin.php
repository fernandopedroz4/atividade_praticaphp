<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href= "../cssGlobal/formLogin.css">
</head>
<body>
<div class="formulario">
    <h1>Página de Login</h1>

    <?php
        if (isset($_SESSION['error'])) {
            ?>
                <p style="color:red"><?= $_SESSION['error'] ?></p>
            <?php
        }
        unset($_SESSION['error']);
    ?>
    <form action="login.php" method="post">
        <input type="text" name="usuario" placeholder="Usuário"><br><br>
        <input type="password" name="senha" placeholder="Senha"><br><br>
        <input type="submit" value="Entrar">
    </form>
    <a href="formCadastroUser.php">Cadastrar novo usuario</a>
</div>
</body>
</html>