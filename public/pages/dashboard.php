<?php
session_start();

// impedir acesso sem login
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">

    <header class="topbar">
        <h1>Sistema IoT</h1>
        <div class="user-box">
            <span>👋 Olá, <?php echo htmlspecialchars($_SESSION["user"]); ?></span>
            <a class="logout-btn" href="logout.php">Sair</a>
        </div>
    </header>

    <main class="content">

        <h2>Dashboard</h2>
        <p>Bem-vindo ao painel principal do sistema IoT.</p>

        <div class="cards">
            <h3>Locations</h3>
            <p><a href="locations.php">Ver locations</a></p>
        </div>

    </main>

</div>

</body>
</html>
