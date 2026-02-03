<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Category1;
use App\Domain\Entity\Category2;

interface CategoryRepositoryInterface
{
    /**
     * @return Category1[]
     */
    public function findAllCategory1(): array;

    /**
     * @return Category2[]
     */
    public function findAllCategory2(): array;

    public function getCategory1ById(int $id): ?Category1;

    public function getCategory2ById(int $id): ?Category2;

    public function saveCategory1(Category1 $category): void;

    public function saveCategory2(Category2 $category): void;

    public function removeCategory1(Category1 $category): void;

    public function removeCategory2(Category2 $category): void;
}
