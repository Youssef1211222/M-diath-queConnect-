<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/database/ouvrages.php";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $ouvrages = searchOuvrages($pdo, trim($_GET['search']));
} else {
    $ouvrages = getAllOuvrages($pdo);
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Médiathèque</title>
    <link rel="stylesheet" href="style.css?v=11">
</head>

<body>

    <h1>Bienvenue <?= htmlspecialchars($_SESSION['username']) ?></h1>

    <a href="logout.php" class="logout-btn">Logout</a>

    <?php if (isset($_GET['updated']) && $_GET['updated'] == 1): ?>
        <p>Ouvrage modifié avec succès !</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
    <p>Ouvrage supprimé avec succès !</p>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'has_prets'): ?>
    <p class="error-message">
        Impossible de supprimer cet ouvrage : il est associé à un prêt.
    </p>
    <?php endif; ?>

    <h2>Catalogue des ouvrages</h2>

    <a href="ajouter_ouvrage.php" class="add-book-btn">
        + Ajouter un ouvrage
    </a>

    <form method="GET" action="index.php">
        <input
            type="text"
            name="search"
            placeholder="Rechercher un ouvrage..."
            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
        >
        <button type="submit">Rechercher</button>
    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Action</th>
        </tr>

        <?php foreach ($ouvrages as $ouvrage): ?>

            <tr>
                <td><?= htmlspecialchars($ouvrage['id']) ?></td>
                <td><?= htmlspecialchars($ouvrage['titre']) ?></td>
                <td><?= htmlspecialchars($ouvrage['auteur']) ?></td>
                <td>
                   <a href="modifier_ouvrage.php?id=<?= $ouvrage['id'] ?>" class="edit-btn">
                        Modifier
                    </a>

                    <a href="supprimer_ouvrage.php?id=<?= $ouvrage['id'] ?>"
                    class="delete-btn"
                    onclick="return confirm('Voulez-vous vraiment supprimer cet ouvrage ?')">
                        Supprimer
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

        <?php if (empty($ouvrages)): ?>
            <tr>
                <td colspan="4">Aucun ouvrage trouvé.</td>
            </tr>
        <?php endif; ?>

    </table>

</body>
</html>
