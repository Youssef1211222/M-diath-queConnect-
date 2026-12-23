<?php


require_once __DIR__ . "/../config/database.php";

function getAllOuvrages($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM ouvrages");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    
}

function searchOuvrages($pdo, $search) {
    $sql = "SELECT * FROM ouvrages
            WHERE titre LIKE :titre
            OR auteur LIKE :auteur";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'titre' => "%" . $search . "%",
        'auteur' => "%" . $search . "%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

    

}