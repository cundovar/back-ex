<?php

namespace App\Application\Port;

use App\Domain\Entity\Artwork;

interface ArtworkQualityCheckerInterface
{
    /**
     * @return array{analysis: array{text: string, image: string}, suggestions: string[], source: string}
     */
    public function check(Artwork $artwork): array;
}
