<?php

namespace App\Domain\Repository;

use App\Domain\Entity\User;

interface UserRepositoryInterface
{
    public function getById(int $id): ?User;

    public function findOneByEmail(string $email): ?User;

    public function save(User $user): void;
}
