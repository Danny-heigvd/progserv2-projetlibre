<?php

class QuestionRepository implements QuestionRepositoryInterface {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findById(int $id): ?Question {
        // Définition de la requête SQL pour récupérer une question
        $sql = "SELECT id_question, enonce, explication_reponse, image, id_jeu, id_difficulte FROM question WHERE id_question = :id";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de la question
        $ligne = $stmt->fetch();

        // Si la question n'existe pas
        if (!$ligne) {
            return null;
        }

        // Retour de la question
        return $this->creerQuestion($ligne);
    }

    public function findByDifficulte(int $idDifficulte): array {
        // Définition de la requête SQL pour récupérer les questions d'une difficulté
        $sql = "SELECT id_question, enonce, explication_reponse, image, id_jeu, id_difficulte FROM question WHERE id_difficulte = :difficulte ORDER BY id_question";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':difficulte', $idDifficulte);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de toutes les questions
        $questions = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets Question
        $questions = array_map(function ($questionData) {
            return $this->creerQuestion($questionData);
        }, $questions);

        // Retour de toutes les questions
        return $questions;
    }

    public function getOptions(int $idQuestion): array {
        // Définition de la requête SQL pour récupérer les réponses d'une question
        $sql = "SELECT id_option, libelle, est_correcte FROM option_reponse WHERE id_question = :question ORDER BY position, id_option";

        // Préparation de la requête SQL
        $stmt = $this->pdo->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':question', $idQuestion);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de toutes les réponses
        $options = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets OptionReponse
        $options = array_map(function ($optionData) {
            return new OptionReponse(
                $optionData['id_option'],
                $optionData['libelle'],
                $optionData['est_correcte']
            );
        }, $options);

        // Retour de toutes les réponses
        return $options;
    }

    private function creerQuestion(array $ligne): Question {
        $question = new Question(
            $ligne['id_question'],
            $ligne['enonce'],
            $ligne['explication_reponse'],
            $ligne['image'],
            $ligne['id_jeu'],
            $ligne['id_difficulte']
        );

        // Ajout des réponses à la question
        foreach ($this->getOptions($question->getId()) as $option) {
            $question->ajouterOption($option);
        }

        return $question;
    }
}
