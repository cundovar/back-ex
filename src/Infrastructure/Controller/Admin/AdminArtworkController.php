<?php

namespace App\Infrastructure\Controller\Admin;

use App\Application\UseCase\Artwork\CreateArtworkUseCase;
use App\Application\UseCase\Artwork\DeleteArtworkUseCase;
use App\Application\UseCase\Artwork\UpdateArtworkUseCase;
use App\Domain\Repository\ArtworkRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

#[Route('/api/admin/artworks')]
class AdminArtworkController extends AbstractController
{
    public function __construct(
        private ArtworkRepositoryInterface $artworkRepository,
        private NormalizerInterface $normalizer
    ) {}

    #[Route('', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $artworks = $this->artworkRepository->findAll();

        return new JsonResponse(
            $this->normalizer->normalize($artworks, 'json', ['view' => 'detail'])
        );
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $artwork = $this->artworkRepository->getById($id);
        if (!$artwork) {
            return $this->json(['error' => 'Not found'], 404);
        }

        return new JsonResponse(
            $this->normalizer->normalize($artwork, 'json', ['view' => 'detail'])
        );
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, CreateArtworkUseCase $useCase): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        try {
            $artwork = $useCase->execute($data);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }

        return new JsonResponse(
            $this->normalizer->normalize($artwork, 'json', ['view' => 'detail']),
            201
        );
    }

    #[Route('/{id}', methods: ['PATCH'])]
    public function update(int $id, Request $request, UpdateArtworkUseCase $useCase): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        try {
            $artwork = $useCase->execute($id, $data);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }

        return new JsonResponse(
            $this->normalizer->normalize($artwork, 'json', ['view' => 'detail'])
        );
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id, DeleteArtworkUseCase $useCase): JsonResponse
    {
        try {
            $useCase->execute($id);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }

        return $this->json(null, 204);
    }
}
