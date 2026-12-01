<?php

require_once __DIR__ . '/../utils/autoloader.php';

// Récupération et vérification de l'identifiant du jeu
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    http_response_code(400);
    exit('Identifiant de jeu invalide.');
}

try {
    // Connexion à la base de données
    $database = new Database();
    $jeuRepository = new JeuRepository(
        $database->getConnection()
    );

    // Récupération du jeu
    $jeu = $jeuRepository->findById($id);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Erreur lors du chargement du jeu.');
}

// Si le jeu n'existe pas
if ($jeu === null) {
    http_response_code(404);
    exit('Jeu introuvable.');
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($jeu->getTitre()) ?></title>
</head>

<body>

    <h1><?= htmlspecialchars($jeu->getTitre()) ?></h1>

    <p>
        Année :
        <?= htmlspecialchars($jeu->getAnneeSortie() ?? 'Inconnue') ?>
    </p>

    <p>
        <?= htmlspecialchars($jeu->getResume() ?? 'Aucun résumé') ?>
    </p>

    <p><a href="jeux.php">Retour à la liste des jeux</a></p>

</body>

</html>
