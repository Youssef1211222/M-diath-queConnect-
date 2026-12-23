<?php

require_once __DIR__ . "/config/database.php";

echo "Connexion réussie";


//test ouvrages

require_once __DIR__ . "/database/ouvrages.php";

$ouvrages = getAllOuvrages($pdo);

echo count($ouvrages);