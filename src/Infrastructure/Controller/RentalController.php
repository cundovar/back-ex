<?php

namespace App\Infrastructure\Controller;

use App\Application\UseCase\Rental\CreateRentalUseCase;
use App\Domain\Entity\User;
use App\Domain\Repository\RentalRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[Route('/api/rentals')]
class RentalController extends AbstractController
{
    #[Route('/me', methods: ['GET'])]
    public function myRentals(#[CurrentUser] ?User $user, RentalRepositoryInterface $repo): JsonResponse
    {
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $rentals = $repo->findByUser($user);

        return $this->json($rentals, 200, [], ['groups' => 'rental:list']);
    }

    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        #[CurrentUser] ?User $user,
        CreateRentalUseCase $useCase
    ): JsonResponse {
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        try {
            $rental = $useCase->execute($data, $user);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }

        return $this->json($rental, 201, [], ['groups' => 'rental:detail']);
    }
}
