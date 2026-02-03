<?php

namespace App\Application\UseCase\Artwork;

use App\Application\Port\ArtworkQualityCheckerInterface;
use App\Domain\Entity\Artwork;
use App\Domain\Repository\ArtworkRepositoryInterface;
use App\Domain\Repository\CategoryRepositoryInterface;
use App\Domain\ValueObject\ArtworkStatus;

class CreateArtworkUseCase
{
    public function __construct(
        private ArtworkRepositoryInterface $artworkRepository,
        private CategoryRepositoryInterface $categoryRepository,
        private ArtworkQualityCheckerInterface $qualityChecker
    ) {
    }

    public function execute(array $data): Artwork
    {
        if (empty($data['title']) || empty($data['daily_price'])) {
            throw new \InvalidArgumentException('Title and daily_price are required.');
        }

        $cat1 = $this->categoryRepository->getCategory1ById($data['category1_id'] ?? 0);
        $cat2 = $this->categoryRepository->getCategory2ById($data['category2_id'] ?? 0);

        if (!$cat1 || !$cat2) {
            throw new \InvalidArgumentException('Invalid category.');
        }

        $status = $data['status'] ?? ArtworkStatus::AVAILABLE->value;
        try {
            $statusEnum = ArtworkStatus::from((string) $status);
        } catch (\ValueError $e) {
            throw new \InvalidArgumentException('Invalid status.');
        }
        $artwork = new Artwork();
        $artwork->setTitle($data['title']);
        $artwork->setDescription($data['description'] ?? null);
        $artwork->setImageUrl($data['image_url'] ?? null);
        $artwork->setDailyPrice((string) $data['daily_price']);
        $artwork->setStatus($statusEnum);
        $artwork->setCategory1($cat1);
        $artwork->setCategory2($cat2);

        try {
            $quality = $this->qualityChecker->check($artwork);
            $artwork->setQualityAnalysis($quality['analysis'] ?? null);
            $artwork->setQualitySuggestions($quality['suggestions'] ?? null);
            $artwork->setQualitySource($quality['source'] ?? 'fallback');
        } catch (\Throwable $e) {
            $artwork->setQualityAnalysis(['text' => 'MCP indisponible.', 'image' => 'Analyse impossible.']);
            $artwork->setQualitySuggestions(['Reessayez plus tard']);
            $artwork->setQualitySource('error');
        }

        $this->artworkRepository->save($artwork);

        return $artwork;
    }
}
