<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
};


require_once __DIR__ . "/config/database.php";


$stmt = $pdo-> query("SELECT * FROM categories");
$categories = $stmt-> fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $isbn = trim($_POST['isbn']);
    $annee = $_POST['annee_publication'];
    $nombre = $_POST['nombre_exemplaires'];

    if (
        empty($titre) ||
        empty($auteur) ||
        empty($isbn) ||
        !filter_var($annee, FILTER_VALIDATE_INT) ||
        !filter_var($nombre, FILTER_VALIDATE_INT) ||
        $nombre < 0
    ) {
        $erreur = "Veuillez vérifier les informations.";

    } else {

        try {

            $pdo->beginTransaction();

            $sql = "INSERT INTO ouvrages
                    (titre, auteur, isbn, annee_publication, nombre_exemplaires)
                    VALUES
                    (:titre, :auteur, :isbn, :annee, :nombre)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'titre' => $titre,
                'auteur' => $auteur,
                'isbn' => $isbn,
                'annee' => $annee,
                'nombre' => $nombre
            ]);

            $ouvrage_id = $pdo->lastInsertId();

            if (isset($_POST['categories'])) {

                $sql = "INSERT INTO ouvrage_categorie
                        (ouvrage_id, categorie_id)
                        VALUES (:ouvrage_id, :categorie_id)";

                $stmt = $pdo->prepare($sql);

                foreach ($_POST['categories'] as $categorie_id) {

                    $stmt->execute([
                        'ouvrage_id' => $ouvrage_id,
                        'categorie_id' => $categorie_id
                    ]);
                }
            }

            $pdo->commit();

            $message = "Ouvrage ajouté avec succès !";

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($e->errorInfo[1] == 1062) {
                $erreur = "Cet ISBN existe déjà.";
            } else {
                $erreur = "Une erreur est survenue lors de l'ajout.";
            }
        }
    }
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Ajouter un ouvrage</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Ajouter un ouvrage</h1>
    

    <form method="POST" action="" class="ouvrage-form">

    <label for="titre">Titre :</label>
    <input type="text" id="titre" name="titre" required>

    <label for="auteur">Auteur :</label>
    <input type="text" id="auteur" name="auteur" required>

    <label for="isbn">ISBN :</label>
    <input type="text" id="isbn" name="isbn" required>

    <label for="annee_publication">Année de publication :</label>
    <input type="number" id="annee_publication" name="annee_publication" required>

    <label for="nombre_exemplaires">Nombre d'exemplaires :</label>
    <input type="number" id="nombre_exemplaires" name="nombre_exemplaires" required>

    <label>Catégories :</label>

    <?php foreach ($categories as $categorie): ?>

        <input
            type="checkbox"
            name="categories[]"
            value="<?= $categorie['id'] ?>"
        >

        <?= htmlspecialchars($categorie['libelle']) ?>

    <?php endforeach; ?>

    <button type="submit">Ajouter</button>

    <?php if (isset($message)): ?>
    <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if (isset($erreur)): ?>
    <p><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    </form>
</body>
</html>





