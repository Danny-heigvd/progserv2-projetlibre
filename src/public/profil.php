<?php
session_start();

require_once __DIR__ . '/../utils/autoloader.php';
require_once __DIR__ . '/../i18n/load-translation.php';

// Récupérer la langue du navigateur
$lang = $_COOKIE['lang'] ?? 'fr';
$traductions = loadTranslation($lang);

// Changer la langue
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['language'])) {
    $lang = $_POST['language'];

    setcookie('lang', $lang, time() + 60 * 60 * 24 * 30);

    header('Location: profil.php');
    exit;
}

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connection.php');
    exit;
}

// Connexion à MariaDB
$database = new Database();
$pdo = $database->getConnection();
$repository = new UserRepository($pdo);

// Récupérer l'utilisateur connecté
$user = $repository->getUserById((int) $_SESSION['user_id']);

if ($user === null) {
    http_response_code(404);
    exit($traductions['profile_user_not_found']);
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($traductions['common_menu_profile']) ?> - NFS Archive</title>
</head>

<body>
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

    <!-- Changement de langue -->
    <form method="POST">
        <label for="language">
            <?= htmlspecialchars($traductions['choose_language']) ?>
        </label>

        <select name="language" id="language">
            <option value="fr" <?= $lang === 'fr' ? 'selected' : '' ?>>
                <?= htmlspecialchars($traductions['languages']['fr']) ?>
            </option>

            <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>
                <?= htmlspecialchars($traductions['languages']['en']) ?>
            </option>
        </select>

        <button type="submit">
            <?= htmlspecialchars($traductions['change_language']) ?>
        </button>
    </form>

    <!-- Informations du profil -->
    <h1><?= htmlspecialchars($traductions['profile_driver_profile']) ?></h1>

    <p><?= htmlspecialchars($traductions['profile_subtitle']) ?></p>

    <p>
        <?= htmlspecialchars($traductions['profile_username']) ?> :
        <?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <?= htmlspecialchars($traductions['profile_email']) ?> :
        <?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        <?= htmlspecialchars($traductions['profile_role']) ?> :
        <?= htmlspecialchars(
            $traductions['role_' . $user->getRole()],
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </p>

    <h2><?= htmlspecialchars($traductions['profile_total_xp']) ?></h2>

    <p>
        <?= $user->getPointsTotal() ?>
        <?= htmlspecialchars($traductions['profile_points_earned']) ?>
    </p>

    <!-- Navigation -->
    <p>
        <a href="index.php">
            <?= htmlspecialchars($traductions['common_back_home']) ?>
        </a>
    </p>

    <p>
        <a href="logout.php">
            <?= htmlspecialchars($traductions['common_logout']) ?>
        </a>
    </p>

</body>

</html>
