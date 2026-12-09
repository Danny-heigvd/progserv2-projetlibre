<?php

interface JeuRepositoryInterface {

    public function findAll(): array;

    public function findById(int $id): ?Jeu;

    public function findFeatured(): ?Jeu;

    public function updateResume(Jeu $jeu): void;
}
