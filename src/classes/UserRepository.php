<?php

class UserRepository implements UserRepositoryInterface {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function addUser(User $user, string $password): void {
        // Vérification du mot de passe
        if (strlen($password) < 12) {
            throw new InvalidArgumentException('Mot de passe trop court (12 caractères minimum).');
        }

        // Définition de la requête SQL pour ajouter un utilisateur
        $sql = "INSERT INTO utilisateur (pseudo, email, mot_de_passe) VALUES (:pseudo, :email, :mot_de_passe)";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':pseudo', $user->getPseudo());
        $stmt->bindValue(':email', $user->getEmail());
        $stmt->bindValue(':mot_de_passe', password_hash($password, PASSWORD_DEFAULT));

        // Exécution de la requête SQL pour ajouter un utilisateur
        $stmt->execute();
    }

    public function existe(string $pseudo, string $email): bool {
        // Définition de la requête SQL pour chercher un pseudo ou un e-mail
        $sql = "SELECT id_utilisateur FROM utilisateur WHERE pseudo = :pseudo OR email = :email";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':pseudo', $pseudo);
        $stmt->bindValue(':email', $email);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de l'utilisateur trouvé (false s'il n'y en a pas)
        $ligne = $stmt->fetch();

        // Retour : vrai si le pseudo ou l'e-mail existe déjà
        return $ligne !== false;
    }

    public function authentifier(string $email, string $password): ?User {
        // Définition de la requête SQL pour récupérer l'utilisateur
        $sql = "SELECT u.id_utilisateur, u.pseudo, u.email,
       u.mot_de_passe, u.points_total,
       r.nom_role AS role
FROM utilisateur u
JOIN role r ON u.id_role = r.id_role
WHERE u.email = :email AND u.est_actif = 1";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':email', $email);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de l'utilisateur
        $ligne = $stmt->fetch();

        // Si l'utilisateur n'existe pas ou si le mot de passe est faux
        if (!$ligne || !password_verify($password, $ligne['mot_de_passe'])) {
            return null;
        }

        // Retour de l'utilisateur
        return new User(
            $ligne['id_utilisateur'],
            $ligne['pseudo'],
            $ligne['email'],
            $ligne['points_total'],
            $ligne['role']
        );
    }

    public function getUsers(): array {
        // Définition de la requête SQL pour récupérer tous les utilisateurs
        $sql = "SELECT u.id_utilisateur, u.pseudo, u.email,
               u.points_total, r.nom_role AS role
        FROM utilisateur u
        JOIN role r ON u.id_role = r.id_role
        ORDER BY u.id_utilisateur DESC";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de tous les utilisateurs
        $users = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets User
        $users = array_map(function ($userData) {
            return new User(
                $userData['id_utilisateur'],
                $userData['pseudo'],
                $userData['email'],
                $userData['points_total'],
                $userData['role']
            );
        }, $users);

        // Retour de tous les utilisateurs
        return $users;
    }
    public function getUserById(int $id): ?User {
        $sql = "SELECT u.id_utilisateur, u.pseudo, u.email,
                   u.points_total, r.nom_role AS role
            FROM utilisateur u
            JOIN role r ON u.id_role = r.id_role
            WHERE u.id_utilisateur = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $ligne = $stmt->fetch();

        if (!$ligne) {
            return null;
        }

        return new User(
            $ligne['id_utilisateur'],
            $ligne['pseudo'],
            $ligne['email'],
            $ligne['points_total'],
            $ligne['role']
        );
    }

    public function deleteUser(int $id): bool {
        // Définition de la requête SQL pour supprimer un utilisateur
        $sql = "DELETE FROM utilisateur WHERE id_utilisateur = :id";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL pour supprimer un utilisateur
        return $stmt->execute();
    }

    public function getRoles(): array {
        $sql = "SELECT id_role, nom_role FROM role";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateRole(int $idUtilisateur, int $idRole): bool {
        $sql = "UPDATE utilisateur
            SET id_role = :id_role
            WHERE id_utilisateur = :id_utilisateur";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id_role', $idRole);
        $stmt->bindValue(':id_utilisateur', $idUtilisateur);

        return $stmt->execute();
    }

    public function addPoints(int $idUtilisateur, int $points): void {
        $sql = "UPDATE utilisateur
            SET points_total = points_total + :points
            WHERE id_utilisateur = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':points', $points);
        $stmt->bindValue(':id', $idUtilisateur);

        $stmt->execute();
    }
}
