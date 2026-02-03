<?php

namespace App\Application\DTO;

class ArtworkDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly ?string $description,
        public readonly ?string $imageUrl,
        public readonly string $dailyPrice,
        public readonly string $status,
        public readonly int $category1Id,
        public readonly int $category2Id,
        public readonly ?array $qualityAnalysis,
        public readonly ?array $qualitySuggestions,
        public readonly ?string $qualitySource
    ) {
    }
}
