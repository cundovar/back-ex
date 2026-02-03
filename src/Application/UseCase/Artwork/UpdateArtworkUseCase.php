<?php

namespace App\Application\UseCase\Artwork;

use App\Domain\Entity\Category1;
use App\Domain\Entity\Category2;
use App\Domain\Repository\ArtworkRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class UpdateArtworkUseCase
{
    public function __construct(
        private ArtworkRepositoryInterface $artworkRepository,
        private EntityManagerInterface $em
    ) {
    }

    public function execute(int $artworkId, array $data)
    {
        $artwork = $this->artworkRepository->getById($artworkId);
        if (!$artwork) {
            throw new \InvalidArgumentException('Artwork not found');
        }

        if (array_key_exists('title', $data)) {
            $artwork->setTitle($data['title']);
        }
        if (array_key_exists('description', $data)) {
            $artwork->setDescription($data['description']);
        }
        if (array_key_exists('image_url', $data)) {
            $artwork->setImageUrl($data['image_url']);
        }
        if (array_key_exists('daily_price', $data)) {
            $artwork->setDailyPrice((string) $data['daily_price']);
        }
        if (array_key_exists('status', $data)) {
            $artwork->setStatus($data['status']);
        }
        if (array_key_exists('category1_id', $data)) {
            $category1 = $this->em->getRepository(Category1::class)->find((int) $data['category1_id']);
            if (!$category1) {
                throw new \InvalidArgumentException('Invalid category1');
            }
            $artwork->setCategory1($category1);
        }
        if (array_key_exists('category2_id', $data)) {
            $category2 = $this->em->getRepository(Category2::class)->find((int) $data['category2_id']);
            if (!$category2) {
                throw new \InvalidArgumentException('Invalid category2');
            }
            $artwork->setCategory2($category2);
        }

        $this->artworkRepository->save($artwork);

        return $artwork;
    }
}
