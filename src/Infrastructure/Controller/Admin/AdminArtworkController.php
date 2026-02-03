<?php

namespace App\Infrastructure\Controller\Admin;

use App\Application\UseCase\Artwork\CreateArtworkUseCase;
use App\Application\UseCase\Artwork\UpdateArtworkUseCase;
use App\Domain\ValueObject\QualityScore;
use App\Infrastructure\Client\ArtworkQualityClient;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/admin/artworks')]
class AdminArtworkController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $artworks = $em->getRepository(\App\Domain\Entity\Artwork::class)->findAll();

        return $this->json($artworks, 200, [], ['groups' => 'artwork:detail']);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, EntityManagerInterface $em): JsonResponse
    {
        $artwork = $em->getRepository(\App\Domain\Entity\Artwork::class)->find($id);
        if (!$artwork) {
            return $this->json(['error' => 'Not found'], 404);
        }

        return $this->json($artwork, 200, [], ['groups' => 'artwork:detail']);
    }

    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        CreateArtworkUseCase $useCase,
        ArtworkQualityClient $qualityClient,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = json_decode($request->getContent(), true) ?? [];

        try {
            $artwork = $useCase->execute($data);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }

        try {
            $quality = $qualityClient->check($artwork);
            $artwork->setQualityScore(QualityScore::clamp($quality['score'] ?? null));
            $artwork->setQualityIssues($quality['issues'] ?? null);
            $artwork->setQualitySuggestions($quality['suggestions'] ?? null);
        } catch (\Throwable $e) {
            $artwork->setQualityScore(null);
            $artwork->setQualityIssues(['MCP indisponible']);
            $artwork->setQualitySuggestions(['Reessayez plus tard']);
        }
        $em->flush();

        return $this->json($artwork, 201, [], ['groups' => 'artwork:detail']);
    }

    #[Route('/{id}', methods: ['PATCH'])]
    public function update(
        int $id,
        Request $request,
        UpdateArtworkUseCase $useCase,
        ArtworkQualityClient $qualityClient,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = json_decode($request->getContent(), true) ?? [];

        try {
            $artwork = $useCase->execute($id, $data);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 404);
        }

        try {
            $quality = $qualityClient->check($artwork);
            $artwork->setQualityScore(QualityScore::clamp($quality['score'] ?? null));
            $artwork->setQualityIssues($quality['issues'] ?? null);
            $artwork->setQualitySuggestions($quality['suggestions'] ?? null);
        } catch (\Throwable $e) {
            $artwork->setQualityScore(null);
            $artwork->setQualityIssues(['MCP indisponible']);
            $artwork->setQualitySuggestions(['Reessayez plus tard']);
        }
        $em->flush();

        return $this->json($artwork, 200, [], ['groups' => 'artwork:detail']);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id, EntityManagerInterface $em): JsonResponse
    {
        $artwork = $em->getRepository(\App\Domain\Entity\Artwork::class)->find($id);
        if (!$artwork) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $em->remove($artwork);
        $em->flush();

        return $this->json(null, 204);
    }
}
