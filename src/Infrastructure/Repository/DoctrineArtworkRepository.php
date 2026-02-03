<?php

namespace App\Infrastructure\Repository;

use App\Domain\Entity\Artwork;
use App\Domain\Repository\ArtworkRepositoryInterface;
use App\Domain\ValueObject\ArtworkStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class DoctrineArtworkRepository extends ServiceEntityRepository implements ArtworkRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Artwork::class);
    }

    public function findAllAvailable(): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.status = :status')
            ->setParameter('status', ArtworkStatus::AVAILABLE->value)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAll(): array
    {
        return parent::findAll();
    }

    public function getById(int $id): ?Artwork
    {
        return $this->find($id);
    }

    public function save(Artwork $artwork): void
    {
        $em = $this->getEntityManager();
        $em->persist($artwork);
        $em->flush();
    }

    public function remove(Artwork $artwork): void
    {
        $em = $this->getEntityManager();
        $em->remove($artwork);
        $em->flush();
    }
}
