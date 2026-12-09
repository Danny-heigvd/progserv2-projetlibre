<?php

interface QuestionRepositoryInterface {

    public function findById(int $id): ?Question;

    public function findByDifficulte(int $idDifficulte): array;

    public function getOptions(int $idQuestion): array;
}
