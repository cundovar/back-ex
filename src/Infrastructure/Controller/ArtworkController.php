<?php

namespace App\Infrastructure\Controller;

use App\Domain\Repository\ArtworkRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

#[Route('/api/artworks')]
class ArtworkController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(ArtworkRepositoryInterface $repo, NormalizerInterface $normalizer): JsonResponse
    {
        $artworks = $repo->findAllAvailable();

        return new JsonResponse(
            $normalizer->normalize($artworks, 'json', ['view' => 'list'])
        );
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, ArtworkRepositoryInterface $repo, NormalizerInterface $normalizer): JsonResponse
    {
        $artwork = $repo->getById($id);
        if (!$artwork) {
            return $this->json(['error' => 'Not found'], 404);
        }

        return new JsonResponse(
            $normalizer->normalize($artwork, 'json', ['view' => 'detail'])
        );
    }
}
