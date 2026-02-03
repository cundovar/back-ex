<?php

namespace App\Infrastructure\Controller;

use App\Application\UseCase\Auth\RegisterUserUseCase;
use App\Domain\Entity\User;
use App\Infrastructure\Security\SecurityUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class AuthController extends AbstractController
{
    #[Route('/api/register', methods: ['POST'])]
    public function register(
        Request $request,
        RegisterUserUseCase $useCase,
        UserPasswordHasherInterface $hasher
    ): JsonResponse {
        $data = json_decode($request->getContent(), true) ?? [];

        if (empty($data['email']) || empty($data['password'])) {
            return $this->json(['error' => 'Email et mot de passe requis.'], 400);
        }

        $tempUser = new User();
        $tempUser->setEmail($data['email']);
        $securityUser = new SecurityUser($tempUser);
        $hash = $hasher->hashPassword($securityUser, $data['password']);

        try {
            $user = $useCase->execute($data['email'], $hash, $data['roles'] ?? ['ROLE_USER']);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 409);
        }

        return $this->json(['id' => $user->getId(), 'email' => $user->getEmail()], 201);
    }
}
