<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION["user"])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET["id"] ?? "";

if (!$id) {
    die("ID inválido");
}

$collection = $db->readings;

$objectId = new MongoDB\BSON\ObjectId($id);

$collection->updateOne(
    ["_id" => $objectId],
    ['$set' => ["status" => "resolved"]]
);

header("Location: accidents_open.php");
exit();
