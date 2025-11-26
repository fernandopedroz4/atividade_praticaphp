<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuarios</title>
    <link rel="stylesheet" href= "formCadastruoUsuario.css">
</head>
<body>
    <h1>Pagina de cadastro de novos usuarios</h1>
    <form action="cadastroUser.php" method="post">
        <input type="text" name="username" placeholder="usuario"><br><br>
        <input type="password" name="senha" placeholder="senha"><br><br>
        <input type="submit" value="Entrar">
    </form>
</body>
</html>