<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit();
}

$devicesCol = $db->devices;

// ------------------------------------------------------
// PAGINAÇÃO
// ------------------------------------------------------
$items_per_page = 20;
$page = isset($_GET["page"]) ? max(1, intval($_GET["page"])) : 1;
$skip = ($page - 1) * $items_per_page;

// ------------------------------------------------------
// BUSCA
// ------------------------------------------------------
$search = $_GET["search"] ?? "";

$query = ["device_type" => "traffic_light"];

if (!empty($search)) {
    $query["device_id"] = ['$regex' => $search, '$options' => "i"];
}

// Contar total de itens
$total_items = $devicesCol->countDocuments($query);
$total_pages = max(1, ceil($total_items / $items_per_page));

// Buscar página atual
$cursor = $devicesCol->find(
    $query,
    [
        "skip" => $skip,
        "limit" => $items_per_page
    ]
);

$semaforos = $cursor->toArray();

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Semáforos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Fluxo Semafórico</h2>

    <a href="dashboard.php" class="btn btn-back">
        ⬅ Voltar
    </a>

    <div class="search-box">
        <form method="GET">
            <input 
                type="text" 
                name="search" 
                placeholder="Pesquisar por device_id..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <button class="btn-lanes" type="submit">Buscar</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Device ID</th>
                <th>Modelo</th>
                <th>Local</th>
                <th>Lane</th>
                <th>Status</th>
                <th>Selecionar</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($semaforos as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s->device_id) ?></td>
                    <td><?= htmlspecialchars($s->model) ?></td>
                    <td><?= htmlspecialchars($s->location_ref ?? '-') ?></td>
                    <td><?= htmlspecialchars($s->lane_ref ?? '-') ?></td>
                    <td><?= htmlspecialchars($s->status) ?></td>
                    <td>
                        <a 
                            class="btn-lanes"
                            href="flow.php?device_id=<?= urlencode($s->device_id) ?>"
                        >
                            Ver Histórico
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- PAGINAÇÃO -->
    <div class="pagination">

        <?php if ($page > 1): ?>
            <a 
                class="btn-search"
                href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>"
            >
                ⬅ Página Anterior
            </a>
        <?php endif; ?>

        <span class="page-number">
            Página <?= $page ?> de <?= $total_pages ?>
        </span>

        <?php if ($page < $total_pages): ?>
            <a 
                class="btn-search"
                href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>"
            >
                Próxima Página ➜
            </a>
        <?php endif; ?>

    </div>

</div>

<style>
.pagination {
    margin-top: 18px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px;
}

.page-number {
    font-size: 15px;
    font-weight: bold;
}

.btn-search {
    background: #28a745;
    color: #fff;
    padding: 7px 14px;
    border-radius: 6px;
    text-decoration: none;
}

.btn-search:hover {
    background: #1e7e34;
}

.btn-lanes {
    background: #007bff;
    padding: 7px 14px;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
}

.btn-lanes:hover {
    background: #0056b3;
}
</style>

</body>
</html>
