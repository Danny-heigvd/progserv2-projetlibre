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

$repository = new UserRepository(
    (new Database())->getConnection()
);

$message = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $user = $repository->authentifier($email, $password);

        if ($user === null) {
            // Même message si l'e-mail ou le mot de passe est faux
            throw new InvalidArgumentException($traductions['error_login_failed']);
        }

        // Connexion réussie
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['username'] = $user->getPseudo();
        $_SESSION['role'] = $user->getRole();

        header('Location: index.php');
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
    <title><?= htmlspecialchars($traductions['login_title']) ?></title>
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

    <h1><?= htmlspecialchars($traductions['login_title']) ?></h1>

    <?php if (isset($_GET['inscription'])): ?>
        <p><?= htmlspecialchars($traductions['signup_done']) ?></p>
    <?php endif; ?>

    <p><?= htmlspecialchars($message) ?></p>

    <form method="POST">
        <input type="email" name="email" placeholder="<?= htmlspecialchars($traductions['placeholder_email']) ?>"
            value="<?= htmlspecialchars($email) ?>" required>

        <input type="password" name="password" placeholder="<?= htmlspecialchars($traductions['placeholder_password']) ?>" required>

        <button type="submit"><?= htmlspecialchars($traductions['login_button']) ?></button>
    </form>

    <p><?= htmlspecialchars($traductions['login_no_account']) ?> <a href="user.php"><?= htmlspecialchars($traductions['login_signup_link']) ?></a></p>

</body>

</html>
