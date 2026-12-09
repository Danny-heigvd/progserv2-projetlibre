<?php

class JeuRepository implements JeuRepositoryInterface {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findAll(): array {
        // Définition de la requête SQL pour récupérer tous les jeux
        $sql = "SELECT id_jeu, titre, resume, date_sortie FROM jeu ORDER BY date_sortie ASC, id_jeu ASC";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de tous les jeux
        $jeux = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets Jeu
        $jeux = array_map(function ($jeuData) {
            return $this->creerJeu($jeuData);
        }, $jeux);

        // Retour de tous les jeux
        return $jeux;
    }

    public function findById(int $id): ?Jeu {
        // Définition de la requête SQL pour récupérer un jeu
        $sql = "SELECT id_jeu, titre, resume, date_sortie FROM jeu WHERE id_jeu = :id";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération du jeu
        $ligne = $stmt->fetch();

        // Si le jeu n'existe pas
        if (!$ligne) {
            return null;
        }

        // Retour du jeu
        return $this->creerJeu($ligne);
    }

    public function findFeatured(): ?Jeu {
        // Définition de la requête SQL pour récupérer le jeu en vedette
        $sql = "SELECT id_jeu, titre, resume, date_sortie FROM jeu WHERE est_en_vedette = 1 LIMIT 1";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération du jeu
        $ligne = $stmt->fetch();

        // Si aucun jeu n'est en vedette
        if (!$ligne) {
            return null;
        }

        // Retour du jeu
        return $this->creerJeu($ligne);
    }

    public function updateResume(Jeu $jeu): void {
        // Définition de la requête SQL pour modifier le résumé d'un jeu
        $sql = "UPDATE jeu SET resume = :resume WHERE id_jeu = :id";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':resume', $jeu->getResume());
        $stmt->bindValue(':id', $jeu->getId());

        // Exécution de la requête SQL pour modifier le résumé
        $stmt->execute();
    }

    private function creerJeu(array $ligne): Jeu {
        return new Jeu(
            $ligne['id_jeu'],
            $ligne['titre'],
            $ligne['resume'],
            $ligne['date_sortie']
        );
    }
}
