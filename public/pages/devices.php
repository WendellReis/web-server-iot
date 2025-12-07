<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: ../index.php");
    exit();
}

$laneId = $_GET["lane_id"] ?? "";

$devices = $db->devices;

$lanes = $db->lanes;
$lane = $lanes->findOne(["lane_id" => $laneId]);
$locationId = $lane["location_ref"] ?? "";

$lista = $devices->find(["lane_ref" => $laneId]);

function linkLeituras($device) {
    $id = $device["device_id"];

    switch ($device["device_type"]) {
        case "camera":
            return "incident_reports.php?device_id=$id";
        case "traffic_light":
            return "status_changes.php?device_id=$id";
        case "traffic_sensor":
            return "traffic_counts.php?device_id=$id";
        default:
            return "#";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dispositivos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Dispositivos da Lane <?php echo htmlspecialchars($laneId); ?></h2>
    <a href="lanes.php?location_id=<?php echo $locationId; ?>" class="btn-back">⬅ Voltar</a>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Device ID</th>
                <th>Tipo</th>
                <th>Modelo</th>
                <th>Firmware</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>

            <?php foreach ($lista as $d): ?>
                <tr>
                    <td><?php echo $d["device_id"]; ?></td>
                    <td><?php echo $d["device_type"]; ?></td>
                    <td><?php echo $d["model"] ?? "—"; ?></td>
                    <td><?php echo $d["firmware_version"] ?? "—"; ?></td>
                    <td><?php echo $d["status"] ?? "—"; ?></td>
                    <td>
                        <a href="<?php echo linkLeituras($d); ?>" class="btn-lanes">
                            Ver Leituras
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>

    <br>
</div>

</body>
</html>
