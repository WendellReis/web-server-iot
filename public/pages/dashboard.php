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

    <!-- TOPO -->
    <header class="topbar">
        <h1>Sistema de Monitoramento de Trânsito</h1>

        <div class="user-box">
            <span><?php echo htmlspecialchars($_SESSION["user"]); ?></span>
            <a class="logout-btn" href="logout.php">Sair</a>
        </div>
    </header>

    <!-- CONTEÚDO -->
    <main class="content">

        <h2>Dashboard</h2>
        <p>Bem-vindo ao painel principal do sistema IoT.</p>

        <!-- GRID DE CARDS -->
        <div class="card-grid">

            <!-- CARD Locations -->
            <div class="card">
                <div class="card-icon">📍</div>
                <h3>Locations</h3>
                <p>Gerencie todos os pontos monitorados.</p>
                <a class="card-btn" href="locations.php">Acessar</a>
            </div>

            <!-- CARD Acidentes Abertos -->
            <div class="card card-alert">
                <div class="card-icon">🚨</div>
                <h3>Acidentes Abertos</h3>
                <p>Visualizar incidentes ativos no sistema.</p>
                <a class="card-btn danger" href="accidents_open.php">Ver Abertos</a>
            </div>

            <!-- CARD Acidentes Resolvidos -->
            <div class="card card-ok">
                <div class="card-icon">🚦</div>
                <h3>Consultar Fluxo Semafórico</h3>
                <p>Consultar as leituras de tráfego registradas em faixas de semáforos.</p>
                <a class="card-btn success" href="traffic_light_flow.php">Ver Fluxo</a>
            </div>

        </div>

    </main>

</div>

<!-- ESTILO EXCLUSIVO PARA O DASHBOARD -->
<style>

/* Container principal */
.dashboard-container {
    width: 100%;
}

/* Topbar — mantido exatamente como estava */
.topbar {
    display: flex;
    justify-content: space-between;
    background: #343a40;
    padding: 18px 25px;
    color: white;
    align-items: center;
}

/* ❗ Ajuste solicitado: espaçamento do conteúdo */
.content {
    margin: 30px auto;        /* margem superior */
    padding: 0 40px;          /* afastar das bordas laterais */
    max-width: 1400px;        /* evita estourar largura e scroll horizontal */
    box-sizing: border-box;   /* garante que padding não gere scroll */
}

.logout-btn {
    margin-left: 15px;
    background: #c0392b;
    padding: 7px 14px;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}
.logout-btn:hover {
    background: #922b21;
}

/* --- GRID DOS CARDS (máximo 3 por linha, sem overflow) --- */
.card-grid {
    margin-top: 25px;
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr)); /* evita estouro horizontal */
    gap: 25px;
    width: 100%;
}

/* Responsivo */
@media (max-width: 1100px) {
    .card-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

.user-box input {
    font-size: 18px;
}


@media (max-width: 700px) {
    .card-grid {
        grid-template-columns: 1fr;
    }
}

/* CARD BASE */

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 8px #00000022;
    text-align: center;
    overflow: hidden; /* evita transbordar */
}

.card-icon {
    font-size: 48px;
    margin-bottom: 10px;
}

.card h3 {
    margin: 10px 0;
    font-size: 22px;
}

.card p {
    font-size: 16px;
    color: #444;
    min-height: 40px;
}

/* Botões */
.card-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 18px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}
.card-btn:hover {
    background: #0056b3;
}

/* Destaques */
.card-alert {
    border-left: 6px solid #e74c3c;
}
.card-ok {
    border-left: 6px solid #2ecc71;
}

.card-btn.danger {
    background: #e74c3c;
}
.card-btn.danger:hover {
    background: #c0392b;
}

.card-btn.success {
    background: #2ecc71;
}
.card-btn.success:hover {
    background: #27ae60;
}

</style>


</body>
</html>
