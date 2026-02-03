<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Artwork;
use App\Domain\Entity\Rental;
use App\Domain\Entity\User;

interface RentalRepositoryInterface
{
    /**
     * @return Rental[]
     */
    public function findByUser(User $user): array;

    /**
     * @return Rental[]
     */
    public function findByArtwork(Artwork $artwork): array;

    /**
     * @return Rental[]
     */
    public function findAll(): array;

    public function getById(int $id): ?Rental;

    public function save(Rental $rental): void;
}
