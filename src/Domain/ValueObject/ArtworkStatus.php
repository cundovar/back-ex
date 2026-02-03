<?php

namespace App\Domain\ValueObject;

final class ArtworkStatus
{
    public const AVAILABLE = 'available';
    public const MAINTENANCE = 'maintenance';
    public const ARCHIVED = 'archived';

    public static function all(): array
    {
        return [self::AVAILABLE, self::MAINTENANCE, self::ARCHIVED];
    }
}
