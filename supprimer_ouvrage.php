<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/config/database.php";

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID invalide.");
}

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM prets WHERE ouvrage_id = :id");
    $stmt->execute(['id' => $id]);

    $totalPrets = $stmt->fetchColumn();

    if ($totalPrets > 0) {
        header("Location: index.php?error=has_prets");
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM ouvrage_categorie WHERE ouvrage_id = :id");
    $stmt->execute(['id' => $id]);

    $stmt = $pdo->prepare("DELETE FROM ouvrages WHERE id = :id");
    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() === 0) {
        die("Ouvrage introuvable.");
    }

    header("Location: index.php?deleted=1");
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Une erreur est survenue lors de la suppression.");
}

