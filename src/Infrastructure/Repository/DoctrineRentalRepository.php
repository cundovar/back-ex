<?php

namespace App\Infrastructure\Repository;

use App\Domain\Entity\Artwork;
use App\Domain\Entity\Rental;
use App\Domain\Entity\User;
use App\Domain\Repository\RentalRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class DoctrineRentalRepository extends ServiceEntityRepository implements RentalRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Rental::class);
    }

    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.user = :user')
            ->setParameter('user', $user)
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByArtwork(Artwork $artwork): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.artwork = :artwork')
            ->setParameter('artwork', $artwork)
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getById(int $id): ?Rental
    {
        return $this->find($id);
    }

    public function save(Rental $rental): void
    {
        $em = $this->getEntityManager();
        $em->persist($rental);
        $em->flush();
    }
}
