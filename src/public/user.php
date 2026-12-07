<?php
session_start();
// Page « Créer un compte »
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

$repository = new UserRepository(
    (new Database())->getConnection()
);

$message = '';
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    try {
        if ($password !== $confirmation) {
            throw new InvalidArgumentException($traductions['error_password_mismatch']);
        }

        // Vérification des champs (messages dans la langue choisie)
        if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $pseudo)) {
            throw new InvalidArgumentException($traductions['error_pseudo_invalid']);
        }

        if (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException($traductions['error_email_invalid']);
        }

        if (strlen($password) < 12) {
            throw new InvalidArgumentException($traductions['error_password_short']);
        }

        $user = new User(null, $pseudo, $email);

        if ($repository->existe($pseudo, $email)) {
            throw new InvalidArgumentException($traductions['error_already_used']);
        }

        // Enregistrement de l'utilisateur
        $repository->addUser($user, $password);

        header('Location: connection.php?inscription=ok');
        exit;
    } catch (InvalidArgumentException $e) {
        $message = $e->getMessage();
    } catch (PDOException $e) {
        $message = $traductions['error_generic'];
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($traductions['signup_title']) ?></title>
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

    <h1><?= htmlspecialchars($traductions['signup_title']) ?></h1>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input type="text" name="pseudo" placeholder="<?= htmlspecialchars($traductions['placeholder_pseudo']) ?>"
            value="<?= htmlspecialchars($pseudo) ?>" required>

        <input type="email" name="email" placeholder="<?= htmlspecialchars($traductions['placeholder_email']) ?>"
            value="<?= htmlspecialchars($email) ?>" required>

        <input type="password" name="password" placeholder="<?= htmlspecialchars($traductions['placeholder_password']) ?>" minlength="12" required>

        <input type="password" name="confirmation" placeholder="<?= htmlspecialchars($traductions['placeholder_confirmation']) ?>" minlength="12" required>

        <button type="submit"><?= htmlspecialchars($traductions['signup_button']) ?></button>
    </form>

    <p><?= htmlspecialchars($traductions['signup_have_account']) ?> <a href="connection.php"><?= htmlspecialchars($traductions['login_title']) ?></a></p>

</body>

</html>
