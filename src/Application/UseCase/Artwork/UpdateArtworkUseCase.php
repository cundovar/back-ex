<?php

namespace App\Application\UseCase\Artwork;

use App\Application\Port\ArtworkQualityCheckerInterface;
use App\Domain\Repository\ArtworkRepositoryInterface;
use App\Domain\Repository\CategoryRepositoryInterface;
use App\Domain\ValueObject\ArtworkStatus;

class UpdateArtworkUseCase
{
    public function __construct(
        private ArtworkRepositoryInterface $artworkRepository,
        private CategoryRepositoryInterface $categoryRepository,
        private ArtworkQualityCheckerInterface $qualityChecker
    ) {
    }

    public function execute(int $artworkId, array $data)
    {
        $artwork = $this->artworkRepository->getById($artworkId);
        if (!$artwork) {
            throw new \InvalidArgumentException('Artwork not found');
        }

        if (array_key_exists('title', $data)) {
            $artwork->setTitle($data['title']);
        }
        if (array_key_exists('description', $data)) {
            $artwork->setDescription($data['description']);
        }
        if (array_key_exists('image_url', $data)) {
            $artwork->setImageUrl($data['image_url']);
        }
        if (array_key_exists('daily_price', $data)) {
            $artwork->setDailyPrice((string) $data['daily_price']);
        }
        if (array_key_exists('status', $data)) {
            try {
                $statusEnum = ArtworkStatus::from((string) $data['status']);
            } catch (\ValueError $e) {
                throw new \InvalidArgumentException('Invalid status.');
            }
            $artwork->setStatus($statusEnum);
        }
        if (array_key_exists('category1_id', $data)) {
            $category1 = $this->categoryRepository->getCategory1ById((int) $data['category1_id']);
            if (!$category1) {
                throw new \InvalidArgumentException('Invalid category1');
            }
            $artwork->setCategory1($category1);
        }
        if (array_key_exists('category2_id', $data)) {
            $category2 = $this->categoryRepository->getCategory2ById((int) $data['category2_id']);
            if (!$category2) {
                throw new \InvalidArgumentException('Invalid category2');
            }
            $artwork->setCategory2($category2);
        }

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
