<?php

namespace App\Domain\ValueObject;

final class QualityScore
{
    public const MIN = 0;
    public const MAX = 100;

    public static function clamp(?int $score): ?int
    {
        if ($score === null) {
            return null;
        }

        return max(self::MIN, min(self::MAX, $score));
    }
}
