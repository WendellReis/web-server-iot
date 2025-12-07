<?php
require_once __DIR__ . '/../vendor/autoload.php';

$mongoHost = "mongodb+srv://api_user:mestrado_api_user@cluster0.drkxjcd.mongodb.net/?appName=Cluster0";
$mongoDatabase = "iot_monitoring";

$mongoUserCollection     = "users";
$mongoDevicesCollection  = "devices";
$mongoLanesCollection    = "lanes";
$mongoLocationsCollection = "locations";
$mongoReadingsCollection = "readings";

try {
    $client = new MongoDB\Client($mongoHost);
    $db = $client->$mongoDatabase;
} catch (Exception $e) {
    die("Erro ao conectar ao MongoDB: " . $e->getMessage());
}
