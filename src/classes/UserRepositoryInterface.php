<?php

interface UserRepositoryInterface {

    public function addUser(User $user, string $password): void;

    public function existe(string $pseudo, string $email): bool;

    public function authentifier(string $email, string $password): ?User;

    public function getUsers(): array;

    public function getUserById(int $id): ?User;

    public function deleteUser(int $id): bool;

    public function getRoles(): array;

    public function updateRole(int $idUtilisateur, int $idRole): bool;

    public function addPoints(int $idUtilisateur, int $points): void;
}
