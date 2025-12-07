<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["location_id"])) {
    echo "Location ID não informado!";
    exit();
}

$locationId = $_GET["location_id"];
$collection = $db->lanes;

$lanes = $collection->find(["location_ref" => $locationId])->toArray();

$locCollection = $db->locations;
$locationInfo = $locCollection->findOne(["location_id" => $locationId]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lanes da Location</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Lanes da Location</h1>

    <?php if ($locationInfo): ?>
        <p><strong>Local:</strong> 
            <?php echo htmlspecialchars($locationInfo["location_id"]); ?> -
            <?php echo htmlspecialchars($locationInfo["description"]); ?>,
            <?php echo htmlspecialchars($locationInfo["city"]); ?> /
            <?php echo htmlspecialchars($locationInfo["state"]); ?>
        </p>
    <?php endif; ?>

    <a href="locations.php" class="btn-back">⬅ Voltar para Locations</a>

    <div class="search-box">
        <input type="text" id="search" placeholder="Pesquisar lane...">
    </div>

    <table id="lanesTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Direção</th>
                <th>Tipo</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($lanes) == 0): ?>
                <tr><td colspan="5">Nenhuma lane cadastrada para esta location.</td></tr>
            <?php else: ?>
                <?php foreach ($lanes as $lane): ?>
                    <tr>
                        <td><?php echo $lane["lane_id"]; ?></td>
                        <td><?php echo htmlspecialchars($lane["description"]); ?></td>
                        <td><?php echo htmlspecialchars($lane["direction"]); ?></td>
                        <td><?php echo htmlspecialchars($lane["lane_type"]); ?></td>
                        <td>
                        <div class="actions">
                           <a class="btn-lanes" 
                                href="devices.php?location_id=<?php echo $loc['location_id']; ?>&lane_id=<?php echo $lane['lane_id']; ?>">
                                Ver Devices
                            </a>
                        </div>
                    </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>

    </table>

</div>

<script>
    document.getElementById("search").addEventListener("keyup", function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#lanesTable tbody tr");

        rows.forEach(row => {
            let content = row.innerText.toLowerCase();
            row.style.display = content.includes(filter) ? "" : "none";
        });
    });
</script>

</body>
</html>
