<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: ../index.php");
    exit();
}

$deviceId = $_GET["device_id"] ?? "";

$page = isset($_GET["page"]) ? max(1, intval($_GET["page"])) : 1;

$limit = 20;
$skip = ($page-1)*$limit;

$collection = $db->readings;

$cursor = $collection->find(
    [
        "reading_type" => "status_change",
        "metadata.device_ref" => $deviceId
    ],
    [
        "sort"  => ["timestamp" => -1],
        "skip"  => $skip,
        "limit" => $limit
    ]
);

$leituras = $cursor->toArray();

$totalLeituras = $collection->countDocuments([
    "reading_type" => "status_change",
    "metadata.device_ref" => $deviceId
]);

$totalPages = ceil($totalLeituras / $limit);

$laneRef = $leituras[0]["metadata"]["lane_ref"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Mudanças de Estado – <?php echo htmlspecialchars($deviceId); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Status Change – Dispositivo <?php echo htmlspecialchars($deviceId); ?></h2>
    <a href="devices.php?lane_id=<?php echo urlencode($laneRef); ?>" class="btn btn-back">
        ⬅ Voltar
    </a>
    <?php if (empty($leituras)): ?>
        <p>Nenhuma leitura encontrada.</p>
    <?php else: ?>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Timestamp</th>
                <th>Estado Atual</th>
                <th>Duração (s)</th>
                <th>Phase ID</th>
                <th>Local</th>
                <th>Lane</th>
            </tr>
        </thead>
        <tbody>

            <?php foreach ($leituras as $l): ?>
                <tr>
                    <td><?php
                    $d = new DateTime($l["timestamp"]);
                    $d->setTimezone(new DateTimeZone("America/Sao_Paulo"));
                    echo $d->format("d/m/Y H:i:s");
                ?></td>
                    <td><?php echo $l["current_state"]; ?></td>
                    <td><?php echo $l["phase_duration_s"]; ?></td>
                    <td><?php echo $l["phase_id"]; ?></td>
                    <td><?php echo $l["metadata"]["location_ref"]; ?></td>
                    <td><?php echo $l["metadata"]["lane_ref"]; ?></td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a class="page-btn" href="?device_id=<?php echo urlencode($deviceId); ?>&page=<?php echo $page - 1; ?>">⬅ Anterior</a>
        <?php endif; ?>

        <span class="page-info">Página <?php echo $page; ?> de <?php echo $totalPages; ?></span>

        <?php if ($page < $totalPages): ?>
            <a class="page-btn" href="?device_id=<?php echo urlencode($deviceId); ?>&page=<?php echo $page + 1; ?>">Próxima ➡</a>
        <?php endif; ?>
    </div>

    <?php endif; ?>

    <br>
</div>

<style>
.pagination {
    margin-top: 20px;
    display: flex;
    justify-content: center;
    gap: 15px;
    align-items: center;
}

.page-btn {
    padding: 6px 14px;
    background: #007bff;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}
.page-btn:hover {
    background: #0056b3;
}

.page-info {
    font-weight: bold;
}

.btn-back {
    background-color: #555;
}
.btn-back:hover {
    background-color: #333;
}
</style>

</body>
</html>
