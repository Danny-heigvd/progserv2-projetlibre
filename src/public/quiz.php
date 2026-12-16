<?php
session_start();
require_once __DIR__ . '/../utils/autoloader.php';
require_once __DIR__ . '/../i18n/load-translation.php';

// Constantes
const COOKIE_NAME = 'lang';
const COOKIE_LIFETIME = 60 * 60 * 24 * 30; // 30 jours
const DEFAULT_LANG = 'fr';

// Déterminer la langue préférée
$lang = $_COOKIE[COOKIE_NAME] ?? DEFAULT_LANG;

$traductions = loadTranslation($lang);

// Changer la langue préférée
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {
    $lang = $_POST['language'];

    setcookie(COOKIE_NAME, $lang, time() + COOKIE_LIFETIME);

    // Retour sur la même page
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

// Récupération et vérification de l'identifiant de la question (question 1 par défaut)
$idQuestion = filter_var($_GET['id'] ?? 1, FILTER_VALIDATE_INT);

if ($idQuestion === false || $idQuestion < 1) {
    http_response_code(400);
    exit($traductions['error_question_invalid']);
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
    exit($traductions['error_database']);
}

// Si la question n'existe pas
if ($question === null) {
    http_response_code(404);
    exit($traductions['error_question_not_found']);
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
        $message = $traductions['quiz_select_answer'];
    } else {

        $resultat = $quiz->verifierReponse(
            $question->getId(),
            $idOption
        );

        $score = $quiz->calculerScore([
            $question->getId() => $idOption
        ]);

        if (
            isset($_SESSION['user_id']) &&
            $score > 0 &&
            !isset($_SESSION['credited_questions'][$idQuestion])
        ) {
            $userRepository = new UserRepository(
                $database->getConnection()
            );

            $userRepository->addPoints(
                (int) $_SESSION['user_id'],
                $score
            );

            $_SESSION['credited_questions'][$idQuestion] = true;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($traductions['quiz_page_title']) ?></title>
</head>

<body>

    <!-- Navigation principale -->
    <nav>
        <a href="index.php">
            <?= htmlspecialchars($traductions['common_nav_home']) ?>
        </a>

        <a href="jeux.php">
            <?= htmlspecialchars($traductions['common_nav_encyclopedia']) ?>
        </a>

        <a href="quiz.php">
            <?= htmlspecialchars($traductions['common_nav_quiz']) ?>
        </a>

        <a href="contact.php">
            <?= htmlspecialchars($traductions['contact_title']) ?>
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="profil.php">
                <?= htmlspecialchars($traductions['common_menu_profile']) ?>
            </a>

            <?php if (($_SESSION['role'] ?? 'user') === 'admin'): ?>
                <a href="admin.php">
                    <?= htmlspecialchars($traductions['admin_title']) ?>
                </a>
            <?php endif; ?>

        <?php else: ?>

            <a href="connection.php">
                <?= htmlspecialchars($traductions['common_login']) ?>
            </a>

            <a href="user.php">
                <?= htmlspecialchars($traductions['login_signup_link']) ?>
            </a>

        <?php endif; ?>
    </nav>


    <form method="post">
        <label for="language"><?= htmlspecialchars($traductions['choose_language']) ?></label>
        <select name="language" id="language">
            <option value="fr" <?= $lang === 'fr' ? ' selected' : '' ?>><?= htmlspecialchars($traductions['languages']['fr']) ?></option>
            <option value="en" <?= $lang === 'en' ? ' selected' : '' ?>><?= htmlspecialchars($traductions['languages']['en']) ?></option>
        </select>
        <button type="submit"><?= htmlspecialchars($traductions['change_language']) ?></button>
    </form>

    <h1><?= htmlspecialchars($traductions['quiz_heading']) ?></h1>
    <p><?= htmlspecialchars($traductions['quiz_test_question']) ?></p>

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
            <?= htmlspecialchars($traductions['quiz_submit']) ?>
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
            <?= htmlspecialchars($resultat
                ? $traductions['quiz_correct']
                : $traductions['quiz_wrong']) ?>
        </h2>

        <p>
            <?= htmlspecialchars($traductions['quiz_score']) ?> <?= htmlspecialchars($score) ?> / 1 <?= htmlspecialchars($traductions['quiz_point']) ?>
        </p>

        <p>
            <?= htmlspecialchars($question->getExplication() ?? '') ?>
        </p>

    <?php endif; ?>

</body>

</html>
