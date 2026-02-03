<?php

namespace App\Application\UseCase\Artwork;

use App\Domain\Entity\Artwork;
use App\Domain\Entity\Category1;
use App\Domain\Entity\Category2;
use App\Domain\Repository\ArtworkRepositoryInterface;
use App\Domain\ValueObject\ArtworkStatus;
use Doctrine\ORM\EntityManagerInterface;

class CreateArtworkUseCase
{
    public function __construct(
        private ArtworkRepositoryInterface $artworkRepository,
        private EntityManagerInterface $em
    ) {
    }

    public function execute(array $data): Artwork
    {
        foreach (['title', 'daily_price', 'category1_id', 'category2_id'] as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException(sprintf('Missing field: %s', $field));
            }
        }

        $category1 = $this->em->getRepository(Category1::class)->find((int) $data['category1_id']);
        $category2 = $this->em->getRepository(Category2::class)->find((int) $data['category2_id']);

        if (!$category1 || !$category2) {
            throw new \InvalidArgumentException('Invalid category');
        }

        $artwork = new Artwork();
        $artwork->setTitle($data['title']);
        $artwork->setDescription($data['description'] ?? null);
        $artwork->setImageUrl($data['image_url'] ?? null);
        $artwork->setDailyPrice((string) $data['daily_price']);
        $artwork->setStatus($data['status'] ?? ArtworkStatus::AVAILABLE);
        $artwork->setCategory1($category1);
        $artwork->setCategory2($category2);

        $this->artworkRepository->save($artwork);

        return $artwork;
    }
}
