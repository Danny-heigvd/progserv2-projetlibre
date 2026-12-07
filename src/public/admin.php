<?php
session_start();

require_once __DIR__ . '/../utils/autoloader.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connection.php');
    exit;
}

// Vérifier si l'utilisateur est administrateur
if (($_SESSION['role'] ?? 'user') !== 'admin') {
    http_response_code(403);
    exit('Accès refusé.');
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
        $message = 'Données invalides.';
    } elseif ($idUtilisateur === (int) $_SESSION['user_id']) {
        $message = 'Vous ne pouvez pas modifier votre propre rôle.';
    } else {
        $repository->updateRole($idUtilisateur, $idRole);
        $message = 'Rôle mis à jour.';
    }
}

$users = $repository->getUsers();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Administration - NFS Archive</title>
</head>

<body>
    <h1>Administration des utilisateurs</h1>

    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>

    <table>
        <thead>
            <tr>
                <th>Pseudo</th>
                <th>E-mail</th>
                <th>Rôle actuel</th>
                <th>Modifier le rôle</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user->getPseudo(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user->getRole(), ENT_QUOTES, 'UTF-8') ?></td>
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
                                        <?= htmlspecialchars($role['nom_role'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit">Enregistrer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="index.php">Retour à l'accueil</a></p>
    <p><a href="logout.php">Se déconnecter</a></p>
</body>

</html>
