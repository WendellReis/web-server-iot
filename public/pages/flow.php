<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: ../login.php");
    exit();
}

$devicesCol = $db->devices;
$readingsCol = $db->readings;

$deviceId = $_GET["device_id"] ?? "";
if (empty($deviceId)) {
    die("Semáforo não informado.");
}

// ===============================
// PAGINAÇÃO
// ===============================
$perPage = 20;
$page = isset($_GET["page"]) ? max(1, intval($_GET["page"])) : 1;
$skip = ($page - 1) * $perPage;

// ===============================
// 1) OBTER TOTAL DE LEITURAS
// ===============================
$countPipeline = [
    ['$match' => [ "device_id" => $deviceId ]],
    ['$lookup' => [
        "from" => "devices",
        "let" => ["semaforoLane" => '$lane_ref'],
        "pipeline" => [
            ['$match' => [
                '$expr' => [
                    '$and' => [
                        ['$eq' => ['$device_type', 'traffic_sensor']],
                        ['$eq' => ['$lane_ref', '$$semaforoLane']]
                    ]
                ]
            ]]
        ],
        "as" => "traffic_sensor"
    ]],
    ['$unwind' => '$traffic_sensor'],

    // NECESSÁRIO PARA TER O MESMO FORMATO DO PIPELINE PRINCIPAL
    ['$project' => [
        '_id' => 0,
        'traffic_sensor_id' => '$traffic_sensor.device_id'
    ]],

    ['$lookup' => [
        'from' => 'readings',
        'localField' => 'traffic_sensor_id',
        'foreignField' => 'metadata.device_ref',
        'as' => 'reading'
    ]],
    ['$unwind' => '$reading'],
    ['$count' => 'total']
];

$countResult = $devicesCol->aggregate($countPipeline)->toArray();
$totalLeituras = $countResult[0]['total'] ?? 0;
$totalPages = max(1, ceil($totalLeituras / $perPage));


// ===============================
// 2) PIPELINE DE AGREGAÇÃO (com paginação)
// ===============================
$pipeline = [
    ['$match' => [
        "device_id" => $deviceId
    ]],
    ['$lookup' => [
        "from" => "devices",
        "let" => ["semaforoLane" => '$lane_ref'],
        "pipeline" => [
            ['$match' => [
                '$expr' => [
                    '$and' => [
                        ['$eq' => ['$device_type', 'traffic_sensor']],
                        ['$eq' => ['$lane_ref', '$$semaforoLane']]
                    ]
                ]
            ]]
        ],
        "as" => "traffic_sensor"
    ]],
    ['$unwind' => '$traffic_sensor'],
    ['$project' => [
        '_id' => 0,
        'traffic_light_id'   => '$device_id',
        'traffic_sensor_id'  => '$traffic_sensor.device_id'
    ]],
    ['$lookup' => [
        'from' => 'readings',
        'localField' => 'traffic_sensor_id',
        'foreignField' => 'metadata.device_ref',
        'as' => 'reading'
    ]],
    ['$unwind' => '$reading'],
    ['$project' => [
        'timestamp' => '$reading.timestamp',
        'count' => '$reading.count',
        'avg_speed_kph' => '$reading.avg_speed_kph',
        'traffic_sensor_id' => 1
    ]],
    ['$sort' => ['timestamp' => -1]],
    ['$skip' => $skip],
    ['$limit' => $perPage]
];

$leituras = $devicesCol->aggregate($pipeline)->toArray();

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Leituras do Semáforo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Leituras do Semáforo: <?= htmlspecialchars($deviceId) ?></h2>
    <a href="traffic_light_flow.php" class="btn btn-back">⬅ Voltar</a>

    <?php if (empty($leituras)): ?>
        <p>Nenhuma leitura encontrada.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Sensor</th>
                    <th>Contagem</th>
                    <th>Velocidade Média (km/h)</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($leituras as $l): ?>
                    <?php
                        $d = new DateTime($l["timestamp"]);
                        $d->setTimezone(new DateTimeZone("America/Sao_Paulo"));
                    ?>
                    <tr>
                        <td><?= $d->format("d/m/Y H:i:s") ?></td>
                        <td><?= htmlspecialchars($l["traffic_sensor_id"]) ?></td>
                        <td><?= htmlspecialchars($l["count"] ?? '-') ?></td>
                        <td><?= htmlspecialchars($l["avg_speed_kph"] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- PAGINAÇÃO -->
        <div style="margin-top: 20px; text-align:center;">

            <p><strong>Página <?= $page ?> de <?= $totalPages ?></strong></p>

            <?php if ($page > 1): ?>
                <a class="btn-lanes" href="?device_id=<?= urlencode($deviceId) ?>&page=<?= $page-1 ?>">⬅ Anterior</a>
            <?php endif; ?>

            <?php if ($page < $totalPages): ?>
                <a class="btn-lanes" href="?device_id=<?= urlencode($deviceId) ?>&page=<?= $page+1 ?>">Próxima ➜</a>
            <?php endif; ?>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
