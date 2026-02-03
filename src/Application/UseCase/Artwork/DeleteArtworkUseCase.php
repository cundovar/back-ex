<?php

namespace App\Application\UseCase\Artwork;

use App\Domain\Repository\ArtworkRepositoryInterface;

class DeleteArtworkUseCase
{
    public function __construct(private ArtworkRepositoryInterface $artworkRepository) {}

    public function execute(int $id): void
    {
        $artwork = $this->artworkRepository->getById($id);
        if (!$artwork) {
            throw new \InvalidArgumentException('Artwork not found.');
        }
        $this->artworkRepository->remove($artwork);
    }
}
