<?php
session_start();

require_once __DIR__ . '/../i18n/load-translation.php';

$lang = $_COOKIE['lang'] ?? 'fr';
$traductions = loadTranslation($lang);

// Si l'utilisateur n'est pas connecté, on le renvoie vers la connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: connection.php');
    exit();
}

// Refuser l'accès avec un code 403 Forbidden
http_response_code(403);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($traductions['admin_access_denied']) ?></title>
</head>

<body>
    <h1><?= htmlspecialchars($traductions['admin_access_denied']) ?></h1>

    <p><?= htmlspecialchars($traductions['access_denied_text']) ?></p>

    <p>
        <a href="index.php"><?= htmlspecialchars($traductions['common_back_home']) ?></a>
    </p>
</body>

</html>
