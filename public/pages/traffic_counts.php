<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: ../index.php");
    exit();
}

$deviceId = $_GET["device_id"] ?? "";

// Página atual (default = 1)
$page = isset($_GET["page"]) ? max(1, intval($_GET["page"])) : 1;

$limit = 20;
$skip = ($page - 1) * $limit;

$collection = $db->readings;

// Buscar leituras deste device
$cursor = $collection->find(
    [
        "reading_type" => "traffic_count",
        "metadata.device_ref" => $deviceId
    ],
    [
        "sort" => ["timestamp" => -1],
        "skip" => $skip,
        "limit" => $limit
    ]
);

$leituras = $cursor->toArray();

// Contagem total
$totalLeituras = $collection->countDocuments([
    "reading_type" => "traffic_count",
    "metadata.device_ref" => $deviceId
]);

$totalPages = ceil($totalLeituras / $limit);

// Recuperar lane_ref da primeira leitura
$laneRef = $leituras[0]["metadata"]["lane_ref"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Traffic Count – <?php echo htmlspecialchars($deviceId); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Traffic Count – Dispositivo <?php echo htmlspecialchars($deviceId); ?></h2>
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
                <th>Contagem</th>
                <th>Velocidade Média (km/h)</th>
                <th>Limite (km/h)</th>
                <th>Local</th>
                <th>Lane</th>
            </tr>
        </thead>

        <tbody>
<?php foreach ($leituras as $l): ?>

    <?php
        $avg = $l["avg_speed_kph"];
        $limit = $l["velocity_threshold_kph"];
        $count = $l["count"];

        $rowClass = "";

        if ($avg > $limit) {
            $rowClass = "row-danger";
        } elseif ($count != 0 && $avg < ($limit / 2)) {
            $rowClass = "row-info";
        }
    ?>

    <tr class="<?php echo $rowClass; ?>">
        <td><?php
        $d = new DateTime($l["timestamp"]);
        $d->setTimezone(new DateTimeZone("America/Sao_Paulo"));
        echo $d->format("d/m/Y H:i:s");
        ?></td>
        <td><?php echo $count; ?></td>
        <td><?php echo $avg; ?></td>
        <td><?php echo $limit; ?></td>
        <td><?php echo $l["metadata"]["location_ref"]; ?></td>
        <td><?php echo $l["metadata"]["lane_ref"]; ?></td>
    </tr>

<?php endforeach; ?>
</tbody>

    </table>

    <!-- PAGINACAO -->
    <div class="pagination">

        <?php if ($page > 1): ?>
            <a class="page-btn"
               href="?device_id=<?php echo urlencode($deviceId); ?>&page=<?php echo $page - 1; ?>">
               ⬅ Anterior
            </a>
        <?php endif; ?>

        <span class="page-info">
            Página <?php echo $page; ?> de <?php echo $totalPages; ?>
        </span>

        <?php if ($page < $totalPages): ?>
            <a class="page-btn"
               href="?device_id=<?php echo urlencode($deviceId); ?>&page=<?php echo $page + 1; ?>">
               Próxima ➡
            </a>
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
.row-danger {
    background-color: #ffcccc !important; /* vermelho claro */
}

.row-info {
    background-color: #cce5ff !important; /* azul claro */
}

</style>

</body>
</html>
