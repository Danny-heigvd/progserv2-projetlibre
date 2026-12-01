<?php

class JeuRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findAll(): array {
        $sql = "SELECT id_jeu, titre, resume, date_sortie
                FROM jeu
                ORDER BY date_sortie ASC, id_jeu ASC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        $lignes = $stmt->fetchAll();

        $jeux = [];

        foreach ($lignes as $ligne) {
            $jeux[] = $this->creerJeu($ligne);
        }

        return $jeux;
    }

    public function findById(int $id): ?Jeu {
        $sql = "SELECT id_jeu, titre, resume, date_sortie
                FROM jeu
                WHERE id_jeu = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id', $id);

        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return $this->creerJeu($ligne);
    }

    public function findFeatured(): ?Jeu {
        $sql = "SELECT id_jeu, titre, resume, date_sortie
                FROM jeu
                WHERE est_en_vedette = 1
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute();

        $ligne = $stmt->fetch();

        if ($ligne === false) {
            return null;
        }

        return $this->creerJeu($ligne);
    }

    public function updateResume(Jeu $jeu): void {
        $sql = "UPDATE jeu SET resume = :resume WHERE id_jeu = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':resume', $jeu->getResume());
        $stmt->bindValue(':id', $jeu->getId());

        $stmt->execute();
    }

    private function creerJeu(array $ligne): Jeu {
        return new Jeu(
            (int) $ligne['id_jeu'],
            $ligne['titre'],
            $ligne['resume'],
            $ligne['date_sortie']
        );
    }
}
