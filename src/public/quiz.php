<?php
require_once __DIR__ . '/../utils/autoloader.php';

// Récupération et vérification de l'identifiant de la question (question 1 par défaut)
$idQuestion = filter_var($_GET['id'] ?? 1, FILTER_VALIDATE_INT);

if ($idQuestion === false || $idQuestion < 1) {
    http_response_code(400);
    exit('Identifiant de question invalide.');
}

try {
    // Connexion à la base de données
    $database = new Database();

    $repository = new QuestionRepository(
        $database->getConnection()
    );

    // Récupération de la question
    $question = $repository->findById($idQuestion);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Erreur de connexion à la base de données.');
}

// Si la question n'existe pas
if ($question === null) {
    http_response_code(404);
    exit('Question introuvable.');
}

$quiz = new Quiz([$question], 1);

$resultat = null;
$score = null;
$message = null;

// Traitement de la réponse envoyée
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et vérification de la réponse choisie
    $idOption = filter_var($_POST['option'] ?? null, FILTER_VALIDATE_INT);

    if ($idOption === false || $idOption < 1) {
        $message = 'Sélectionne une réponse.';
    } else {

        $resultat = $quiz->verifierReponse(
            $question->getId(),
            $idOption
        );

        $score = $quiz->calculerScore([
            $question->getId() => $idOption
        ]);
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Quiz NFS - Test POO</title>
</head>

<body>

    <h1>Quiz Need for Speed</h1>
    <p>Question de test</p>

    <h2>
        <?= htmlspecialchars($question->getEnonce()) ?>
    </h2>

    <form action="quiz.php?id=<?= htmlspecialchars($question->getId()) ?>" method="post">

        <?php foreach ($question->getOptions() as $option): ?>

            <p>
                <label>
                    <input
                        type="radio"
                        name="option"
                        value="<?= htmlspecialchars($option->getId()) ?>"
                        required>

                    <?= htmlspecialchars($option->getLibelle()) ?>
                </label>
            </p>

        <?php endforeach; ?>

        <button type="submit">
            Valider ma réponse
        </button>

    </form>

    <?php if ($message !== null): ?>
        <p>
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <?php if ($resultat !== null): ?>

        <hr>

        <h2>
            <?= $resultat
                ? 'Bonne réponse !'
                : 'Mauvaise réponse.' ?>
        </h2>

        <p>
            Score du test : <?= htmlspecialchars($score) ?> / 1 point
        </p>

        <p>
            <?= htmlspecialchars($question->getExplication() ?? '') ?>
        </p>

    <?php endif; ?>

</body>

</html>
