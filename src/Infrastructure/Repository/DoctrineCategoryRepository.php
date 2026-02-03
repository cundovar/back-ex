<?php

namespace App\Infrastructure\Repository;

use App\Domain\Entity\Category1;
use App\Domain\Entity\Category2;
use App\Domain\Repository\CategoryRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class DoctrineCategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private EntityManagerInterface $em) {}

    public function findAllCategory1(): array
    {
        return $this->em->getRepository(Category1::class)->findAll();
    }

    public function findAllCategory2(): array
    {
        return $this->em->getRepository(Category2::class)->findAll();
    }

    public function getCategory1ById(int $id): ?Category1
    {
        return $this->em->find(Category1::class, $id);
    }

    public function getCategory2ById(int $id): ?Category2
    {
        return $this->em->find(Category2::class, $id);
    }

    public function saveCategory1(Category1 $category): void
    {
        $this->em->persist($category);
        $this->em->flush();
    }

    public function saveCategory2(Category2 $category): void
    {
        $this->em->persist($category);
        $this->em->flush();
    }

    public function removeCategory1(Category1 $category): void
    {
        $this->em->remove($category);
        $this->em->flush();
    }

    public function removeCategory2(Category2 $category): void
    {
        $this->em->remove($category);
        $this->em->flush();
    }
}
