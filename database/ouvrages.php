<?php


require_once __DIR__ . "/../config/database.php";

function getAllOuvrages($pdo) {
    $stmt = $pdo->query("SELECT * FROM ouvrages");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    
}