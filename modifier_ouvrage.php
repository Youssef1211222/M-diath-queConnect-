<?php

session_start();

if (!isset($_SESSION['user_id'])) {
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $annee = $_POST['annee_publication'] ?? '';
    $nombre = $_POST['nombre_exemplaires'] ?? '';

    $ouvrage['titre'] = $titre;
    $ouvrage['auteur'] = $auteur;
    $ouvrage['isbn'] = $isbn;
    $ouvrage['annee_publication'] = $annee;
    $ouvrage['nombre_exemplaires'] = $nombre;

    if (
        empty($titre) ||
        empty($auteur) ||
        empty($isbn) ||
        filter_var($annee, FILTER_VALIDATE_INT) === false ||
        filter_var($nombre, FILTER_VALIDATE_INT) === false ||
        $nombre < 0
    ) {
        $erreur = "Veuillez vérifier les informations.";

    } else {

        try {

            $sql = "UPDATE ouvrages
                    SET titre = :titre,
                        auteur = :auteur,
                        isbn = :isbn,
                        annee_publication = :annee,
                        nombre_exemplaires = :nombre
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'titre' => $titre,
                'auteur' => $auteur,
                'isbn' => $isbn,
                'annee' => $annee,
                'nombre' => $nombre,
                'id' => $id
            ]);

            header("Location: index.php?updated=1");
            exit;

        } catch (PDOException $e) {

            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {
                $erreur = "Cet ISBN existe déjà.";
            } else {
                error_log($e->getMessage());
                $erreur = "Une erreur est survenue lors de la modification.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un ouvrage</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>

<body>

    <h1>Modifier un ouvrage</h1>

    <?php if (isset($_GET['updated'])): ?>
        <p>Ouvrage modifié avec succès !</p>
    <?php endif; ?>

    <form method="POST" action="">

        <?php if (isset($erreur)): ?>
            <p><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <label for="titre">Titre :</label>
        <input
            type="text"
            id="titre"
            name="titre"
            value="<?= htmlspecialchars($ouvrage['titre']) ?>"
            required
        >

        <label for="auteur">Auteur :</label>
        <input
            type="text"
            id="auteur"
            name="auteur"
            value="<?= htmlspecialchars($ouvrage['auteur']) ?>"
            required
        >

        <label for="isbn">ISBN :</label>
        <input
            type="text"
            id="isbn"
            name="isbn"
            value="<?= htmlspecialchars($ouvrage['isbn']) ?>"
            required
        >

        <label for="annee_publication">Année de publication :</label>
        <input
            type="number"
            id="annee_publication"
            name="annee_publication"
            value="<?= htmlspecialchars($ouvrage['annee_publication']) ?>"
            required
        >

        <label for="nombre_exemplaires">Nombre d'exemplaires :</label>
        <input
            type="number"
            id="nombre_exemplaires"
            name="nombre_exemplaires"
            value="<?= htmlspecialchars($ouvrage['nombre_exemplaires']) ?>"
            required
        >

        <button type="submit">
            Enregistrer les modifications
        </button>

    </form>

</body>
</html>
