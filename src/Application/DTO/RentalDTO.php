<?php

namespace App\Application\DTO;

class RentalDTO
{
    public function __construct(
        public readonly int $id,
        public readonly int $artworkId,
        public readonly int $userId,
        public readonly string $startAt,
        public readonly string $endAt,
        public readonly string $status,
        public readonly string $totalPrice
    ) {
    }
}
