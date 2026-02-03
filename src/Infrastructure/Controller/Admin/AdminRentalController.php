<?php

namespace App\Infrastructure\Controller\Admin;

use App\Application\UseCase\Rental\ApproveRentalUseCase;
use App\Application\UseCase\Rental\RejectRentalUseCase;
use App\Domain\Repository\RentalRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/admin/rentals')]
class AdminRentalController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(RentalRepositoryInterface $repo): JsonResponse
    {
        return $this->json($repo->findAll(), 200, [], ['groups' => 'rental:list']);
    }

    #[Route('/{id}/approve', methods: ['POST'])]
    public function approve(int $id, ApproveRentalUseCase $useCase): JsonResponse
    {
        try {
            $rental = $useCase->execute($id);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }

        return $this->json($rental, 200, [], ['groups' => 'rental:detail']);
    }

    #[Route('/{id}/reject', methods: ['POST'])]
    public function reject(int $id, RejectRentalUseCase $useCase): JsonResponse
    {
        try {
            $rental = $useCase->execute($id);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }

        return $this->json($rental, 200, [], ['groups' => 'rental:detail']);
    }
}
