<?php

namespace App\Infrastructure\Serializer;

use App\Domain\Entity\Rental;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class RentalNormalizer implements NormalizerInterface
{
    public function __construct(private ArtworkNormalizer $artworkNormalizer) {}

    public function normalize(mixed $object, ?string $format = null, array $context = []): array
    {
        /** @var Rental $rental */
        $rental = $object;
        $view = $context['view'] ?? 'list';

        $data = [
            'id' => $rental->getId(),
            'artwork' => $this->artworkNormalizer->normalize($rental->getArtwork(), $format, ['view' => 'list']),
            'startAt' => $rental->getStartAt()->format('Y-m-d'),
            'endAt' => $rental->getEndAt()->format('Y-m-d'),
            'status' => $rental->getStatus()->value,
            'totalPrice' => $rental->getTotalPrice(),
        ];

        if ($view === 'detail') {
            $data['user'] = [
                'id' => $rental->getUser()->getId(),
                'email' => $rental->getUser()->getEmail(),
            ];
            $data['createdAt'] = $rental->getCreatedAt()->format('c');
        }

        return $data;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Rental;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [Rental::class => true];
    }
}
