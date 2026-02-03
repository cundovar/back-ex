<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Artwork;

interface ArtworkRepositoryInterface
{
    /**
     * @return Artwork[]
     */
    public function findAllAvailable(): array;

    /**
     * @return Artwork[]
     */
    public function findAll(): array;

    public function getById(int $id): ?Artwork;

    public function save(Artwork $artwork): void;

    public function remove(Artwork $artwork): void;
}
