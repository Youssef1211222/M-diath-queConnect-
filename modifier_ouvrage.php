<?php

session_start();

if (!isset['user_id']) {
    header("Location: login.php");
    exit;
}


$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID invalide.");
}


require_once __DIR__ . "/config/database.php";

$sql = "SELECT * FROM ouvrages WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'id' => $id
]);

$ouvrage = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ouvrage) {
    die("Ouvrage introuvable.");
}