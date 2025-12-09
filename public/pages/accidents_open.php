<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: ../index.php");
    exit();
}

$collection = $db->readings;

// -----------------------------------------------
// PAGINAÇÃO
// -----------------------------------------------
$items_per_page = 20;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$skip = ($page - 1) * $items_per_page;

// Contar total de documentos
$countPipeline = [
    ['$match' => [
        "incident_type" => "accident",
        "status" => "open"
    ]]
];

$total_items = count($collection->aggregate($countPipeline)->toArray());
$total_pages = max(1, ceil($total_items / $items_per_page));

// -----------------------------------------------
// PIPELINE COM SKIP E LIMIT
// -----------------------------------------------
$pipeline = [
    ['$match' => [
        "incident_type" => "accident",
        "status" => "open"
    ]],
    ['$lookup' => [
        "from" => "locations",
        "localField" => "metadata.location_ref",
        "foreignField" => "location_id",
        "as" => "location"
    ]],
    ['$lookup' => [
        "from" => "lanes",
        "localField" => "metadata.lane_ref",
        "foreignField" => "lane_id",
        "as" => "lane"
    ]],
    ['$project' => [
        "_id" => 1,
        "timestamp" => 1,
        "incident_type" => 1,
        "device_id" => '$metadata.device_ref',
        "image_url" => 1,
        "status" => 1,

        "location" => ['$arrayElemAt' => ['$location.description', 0]],
        "city" => ['$arrayElemAt' => ['$location.city', 0]],
        "state" => ['$arrayElemAt' => ['$location.state', 0]],

        "lane" => ['$arrayElemAt' => ['$lane.description', 0]],
        "direction" => ['$arrayElemAt' => ['$lane.direction', 0]],
    ]],

    // PAGINAÇÃO
    ['$skip' => $skip],
    ['$limit' => $items_per_page]
];

$acidentes = $collection->aggregate($pipeline)->toArray();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Acidentes Abertos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Acidentes Abertos</h2>
    <a href="dashboard.php" class="btn btn-back">⬅ Voltar</a>

    <?php if (empty($acidentes)): ?>
        <p>Nenhum acidente encontrado.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Local</th>
                    <th>Cidade</th>
                    <th>Estado</th>
                    <th>Pista</th>
                    <th>Sentido</th>
                    <th>Device</th>
                    <th>Imagem</th>
                    <th>Ação</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($acidentes as $a): ?>
                    <tr>
                        <td>
                        <?php
                            $d = new DateTime($a["timestamp"]);
                            $d->setTimezone(new DateTimeZone("America/Sao_Paulo"));
                            echo $d->format("d/m/Y H:i:s");
                        ?>
                        </td>

                        <td><?= htmlspecialchars($a["location"]) ?></td>
                        <td><?= htmlspecialchars($a["city"]) ?></td>
                        <td><?= htmlspecialchars($a["state"]) ?></td>

                        <td><?= htmlspecialchars($a["lane"]) ?></td>
                        <td><?= htmlspecialchars($a["direction"]) ?></td>

                        <td><?= htmlspecialchars($a["device_id"]) ?></td>

                        <td>
                            <?php if (!empty($a["image_url"])): ?>
                                <a href="<?= htmlspecialchars($a["image_url"]) ?>" target="_blank">Ver</a>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a class="btn-lanes" href="resolve_accident.php?id=<?= urlencode($a['_id']) ?>">
                                Resolver
                            </a>
                        </td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- PAGINAÇÃO -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a class="btn-search" href="?page=<?= $page - 1 ?>">⬅ Página Anterior</a>
            <?php endif; ?>

            <span class="page-number">Página <?= $page ?> de <?= $total_pages ?></span>

            <?php if ($page < $total_pages): ?>
                <a class="btn-search" href="?page=<?= $page + 1 ?>">Próxima Página ➜</a>
            <?php endif; ?>
        </div>

    <?php endif; ?>

</div>

<style>
/* Igual ao estilo da outra página */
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
