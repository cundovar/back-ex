<?php

namespace App\Application\UseCase\Auth;

use App\Domain\Entity\User;
use App\Domain\Repository\UserRepositoryInterface;

class RegisterUserUseCase
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    /**
     * @param string $email
     * @param string $hashedPassword
     * @param array $roles
     */
    public function execute(string $email, string $hashedPassword, array $roles = ['ROLE_USER']): User
    {
        $existing = $this->userRepository->findOneByEmail($email);
        if ($existing) {
            throw new \InvalidArgumentException('Email deja utilise.');
        }

        $user = new User();
        $user->setEmail($email);
        $user->setPassword($hashedPassword);
        $user->setRoles($roles);

        $this->userRepository->save($user);

        return $user;
    }
}
