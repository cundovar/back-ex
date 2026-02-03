<?php

namespace App\Infrastructure\Controller;

use App\Application\UseCase\Rental\CreateRentalUseCase;
use App\Domain\Repository\RentalRepositoryInterface;
use App\Infrastructure\Security\SecurityUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[Route('/api/rentals')]
class RentalController extends AbstractController
{
    #[Route('/me', methods: ['GET'])]
    public function myRentals(#[CurrentUser] ?SecurityUser $securityUser, RentalRepositoryInterface $repo, NormalizerInterface $normalizer): JsonResponse
    {
        if (!$securityUser) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $rentals = $repo->findByUser($securityUser->getDomainUser());

        return new JsonResponse(
            $normalizer->normalize($rentals, 'json', ['view' => 'list'])
        );
    }

    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        #[CurrentUser] ?SecurityUser $securityUser,
        CreateRentalUseCase $useCase,
        NormalizerInterface $normalizer
    ): JsonResponse {
        if (!$securityUser) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        try {
            $rental = $useCase->execute($data, $securityUser->getDomainUser());
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }

        return new JsonResponse(
            $normalizer->normalize($rental, 'json', ['view' => 'detail']),
            201
        );
    }
}
