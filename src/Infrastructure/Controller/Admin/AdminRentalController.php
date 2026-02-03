<?php

namespace App\Infrastructure\Controller\Admin;

use App\Application\UseCase\Rental\ApproveRentalUseCase;
use App\Application\UseCase\Rental\RejectRentalUseCase;
use App\Domain\Repository\RentalRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

#[Route('/api/admin/rentals')]
class AdminRentalController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(RentalRepositoryInterface $repo, NormalizerInterface $normalizer): JsonResponse
    {
        return new JsonResponse(
            $normalizer->normalize($repo->findAll(), 'json', ['view' => 'list'])
        );
    }

    #[Route('/{id}/approve', methods: ['POST'])]
    public function approve(int $id, ApproveRentalUseCase $useCase, NormalizerInterface $normalizer): JsonResponse
    {
        try {
            $rental = $useCase->execute($id);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }

        return new JsonResponse(
            $normalizer->normalize($rental, 'json', ['view' => 'detail'])
        );
    }

    #[Route('/{id}/reject', methods: ['POST'])]
    public function reject(int $id, RejectRentalUseCase $useCase, NormalizerInterface $normalizer): JsonResponse
    {
        try {
            $rental = $useCase->execute($id);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }

        return new JsonResponse(
            $normalizer->normalize($rental, 'json', ['view' => 'detail'])
        );
    }
}
