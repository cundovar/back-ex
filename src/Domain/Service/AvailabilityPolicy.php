<?php

namespace App\Domain\Service;

use App\Domain\Entity\Artwork;
use App\Domain\Entity\Rental;
use App\Domain\ValueObject\RentalStatus;

class AvailabilityPolicy
{
    /**
     * @param Rental[] $existingRentals
     */
    public function isAvailable(Artwork $artwork, \DateTimeInterface $start, \DateTimeInterface $end, array $existingRentals): bool
    {
        foreach ($existingRentals as $rental) {
            if (!in_array($rental->getStatus(), [RentalStatus::APPROVED, RentalStatus::ACTIVE], true)) {
                continue;
            }

            if ($this->overlaps($start, $end, $rental->getStartAt(), $rental->getEndAt())) {
                return false;
            }
        }

        return true;
    }

    private function overlaps(\DateTimeInterface $startA, \DateTimeInterface $endA, \DateTimeInterface $startB, \DateTimeInterface $endB): bool
    {
        return $startA <= $endB && $endA >= $startB;
    }
}
