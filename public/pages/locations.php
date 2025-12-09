<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$collection = $db->locations;
$locations = $collection->find()->toArray();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Locations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Locations</h1>
    <p>Lista de locais cadastrados no sistema.</p>
    <a href="dashboard.php" class="btn btn-back">
        ⬅ Voltar
    </a>
    <div class="search-box">
        <input type="text" id="search" placeholder="Pesquisar location...">
    </div>

    <table id="locationTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Cidade</th>
                <th>Estado</th>
                <th>Tipo</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($locations as $loc): ?>
                <tr>
                    <td><?php echo $loc["location_id"]; ?></td>
                    <td><?php echo htmlspecialchars($loc["description"]); ?></td>
                    <td><?php echo htmlspecialchars($loc["city"]); ?></td>
                    <td><?php echo htmlspecialchars($loc["state"]); ?></td>
                    <td><?php echo htmlspecialchars($loc["intersection_type"]); ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn-lanes" href="lanes.php?location_id=<?php echo $loc['location_id']; ?>">
                                Ver Lanes
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<script>
    document.getElementById("search").addEventListener("keyup", function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#locationTable tbody tr");

        rows.forEach(row => {
            let content = row.innerText.toLowerCase();
            row.style.display = content.includes(filter) ? "" : "none";
        });
    });
</script>

</body>
</html>
