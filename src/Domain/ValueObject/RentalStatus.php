<?php

namespace App\Domain\ValueObject;

final class RentalStatus
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';
    public const ACTIVE = 'active';
    public const RETURNED = 'returned';

    public static function all(): array
    {
        return [self::PENDING, self::APPROVED, self::REJECTED, self::ACTIVE, self::RETURNED];
    }
}
