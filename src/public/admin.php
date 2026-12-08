<?php
session_start();

require_once __DIR__ . '/../utils/autoloader.php';
require_once __DIR__ . '/../i18n/load-translation.php';

$lang = $_COOKIE['lang'] ?? 'fr';
$traductions = loadTranslation($lang);

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connection.php');
    exit;
}

// Vérifier si l'utilisateur est administrateur
// Vérifier si l'utilisateur est administrateur
if (($_SESSION['role'] ?? 'user') !== 'admin') {
    // Redirige vers la page 403 si l'utilisateur n'est pas admin
    header('Location: 403.php');
    exit();
}

$repository = new UserRepository(
    (new Database())->getConnection()
);

$message = '';
$roles = $repository->getRoles();

// Modifier le rôle d'un utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUtilisateur = filter_input(INPUT_POST, 'id_utilisateur', FILTER_VALIDATE_INT);
    $idRole = filter_input(INPUT_POST, 'id_role', FILTER_VALIDATE_INT);

    // Vérifier que le rôle demandé existe
    $roleValide = false;

    foreach ($roles as $role) {
        if ((int) $role['id_role'] === $idRole) {
            $roleValide = true;
        }
    }

    if (!$idUtilisateur || !$idRole || !$roleValide) {
        $message = $traductions['admin_invalid'];
    } elseif ($idUtilisateur === (int) $_SESSION['user_id']) {
        $message = $traductions['admin_self_role'];
    } else {
        $repository->updateRole($idUtilisateur, $idRole);
        $message = $traductions['admin_success'];
    }
}

$users = $repository->getUsers();
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($traductions['admin_title']) ?> - NFS Archive</title>
</head>

<body>
    <h1><?= htmlspecialchars($traductions['admin_title']) ?></h1>

    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>

    <table>
        <thead>
            <tr>
                <th><?= htmlspecialchars($traductions['admin_username']) ?></th>
                <th><?= htmlspecialchars($traductions['admin_email']) ?></th>
                <th><?= htmlspecialchars($traductions['admin_current_role']) ?></th>
                <th><?= htmlspecialchars($traductions['admin_change_role']) ?></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td> <?= htmlspecialchars(
                                $traductions['role_' . $user->getRole()],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?></td>
                    <td>
                        <form method="POST">
                            <input
                                type="hidden"
                                name="id_utilisateur"
                                value="<?= (int) $user->getId() ?>">

                            <select name="id_role">
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= (int) $role['id_role'] ?>"
                                        <?= $user->getRole() === $role['nom_role'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars(
                                            $traductions['role_' . $role['nom_role']],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit">
                                <?= htmlspecialchars($traductions['admin_save']) ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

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
