<?php

namespace App\Infrastructure\Serializer;

use App\Domain\Entity\Artwork;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ArtworkNormalizer implements NormalizerInterface
{
    public function normalize(mixed $object, ?string $format = null, array $context = []): array
    {
        /** @var Artwork $artwork */
        $artwork = $object;
        $view = $context['view'] ?? 'list';

        $data = [
            'id' => $artwork->getId(),
            'title' => $artwork->getTitle(),
            'imageUrl' => $artwork->getImageUrl(),
            'dailyPrice' => $artwork->getDailyPrice(),
            'status' => $artwork->getStatus()->value,
            'category1' => [
                'id' => $artwork->getCategory1()->getId(),
                'name' => $artwork->getCategory1()->getName(),
            ],
            'category2' => [
                'id' => $artwork->getCategory2()->getId(),
                'name' => $artwork->getCategory2()->getName(),
            ],
        ];

        if ($view === 'detail') {
            $data['description'] = $artwork->getDescription();
            $data['qualityAnalysis'] = $artwork->getQualityAnalysis();
            $data['qualitySuggestions'] = $artwork->getQualitySuggestions();
            $data['qualitySource'] = $artwork->getQualitySource();
            $data['createdAt'] = $artwork->getCreatedAt()->format('c');
        }

        return $data;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Artwork;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [Artwork::class => true];
    }
}
