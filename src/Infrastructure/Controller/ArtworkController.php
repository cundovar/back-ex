<?php

namespace App\Infrastructure\Controller;

use App\Domain\Repository\ArtworkRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/artworks')]
class ArtworkController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(ArtworkRepositoryInterface $repo): JsonResponse
    {
        $artworks = $repo->findAllAvailable();

        return $this->json($artworks, 200, [], ['groups' => 'artwork:list']);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, ArtworkRepositoryInterface $repo): JsonResponse
    {
        $artwork = $repo->getById($id);
        if (!$artwork) {
            return $this->json(['error' => 'Not found'], 404);
        }

        return $this->json($artwork, 200, [], ['groups' => 'artwork:detail']);
    }
}
