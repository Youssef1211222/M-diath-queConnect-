<?php

$host = "host.docker.internal";
$dbname = "mediatheque";
$username = "root";
$password = "1211";


$dsn = "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
];


try {
    $pdo = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Une erreur est survenue.");
}

$result = $pdo->query("SELECT COUNT(*) FROM ouvrages");

$total = $result->fetchColumn();