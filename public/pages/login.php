<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["user"] ?? "";
    $pass = $_POST["password"] ?? "";

    $usuarios = $db->$mongoUserCollection;
    $resultado = $usuarios->findOne(["username" => $user]);

    if ($resultado && password_verify($pass, $resultado["password"])) {
        $_SESSION["user"] = $user;
        header("Location: dashboard.php");
        exit();
    } else {
        $erro = "Usuário ou senha inválidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
</style>
<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if (!empty($erro)): ?>
        <p class="erro"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="user" placeholder="Usuário" required>
        <input type="password" name="password" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>
</div>

</body>
</html>
