<?php
// Inclusion de l'utilitaire de chargement des traductions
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
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($traductions['index_title']) ?></title>
</head>

<body>
    <form method="post">
        <label for="language"><?= htmlspecialchars($traductions['choose_language']) ?></label>
        <select name="language" id="language">
            <option value="fr" <?= $lang === 'fr' ? ' selected' : '' ?>><?= htmlspecialchars($traductions['languages']['fr']) ?></option>
            <option value="en" <?= $lang === 'en' ? ' selected' : '' ?>><?= htmlspecialchars($traductions['languages']['en']) ?></option>
        </select>
        <button type="submit"><?= htmlspecialchars($traductions['change_language']) ?></button>
    </form>

    <h1><?= htmlspecialchars($traductions['index_title']) ?></h1>

    <p><?= htmlspecialchars($traductions['index_welcome']) ?></p>

    <h2><?= htmlspecialchars($traductions['index_encyclopedia_title']) ?></h2>
    <p><?= htmlspecialchars($traductions['index_encyclopedia_text']) ?></p>
    <a href="jeux.php"><?= htmlspecialchars($traductions['index_encyclopedia_link']) ?></a>

    <h2><?= htmlspecialchars($traductions['index_quiz_title']) ?></h2>
    <p><?= htmlspecialchars($traductions['index_quiz_text']) ?></p>
    <a href="quiz.php"><?= htmlspecialchars($traductions['index_quiz_link']) ?></a>

    <p><a href="connection.php"><?= htmlspecialchars($traductions['index_account_link']) ?></a></p>
</body>

</html>
