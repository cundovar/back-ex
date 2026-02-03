<?php

namespace App\Infrastructure\Controller\Admin;

use App\Domain\Entity\Category2;
use App\Domain\Repository\CategoryRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/admin/categories2')]
class AdminCategory2Controller extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(CategoryRepositoryInterface $repo): JsonResponse
    {
        $categories = array_map(
            fn (Category2 $category) => ['id' => $category->getId(), 'name' => $category->getName()],
            $repo->findAllCategory2()
        );

        return $this->json($categories);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, CategoryRepositoryInterface $repo): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        if (empty($data['name'])) {
            return $this->json(['error' => 'Name required'], 400);
        }

        $category = new Category2();
        $category->setName($data['name']);
        $repo->saveCategory2($category);

        return $this->json(['id' => $category->getId(), 'name' => $category->getName()], 201);
    }

    #[Route('/{id}', methods: ['PATCH'])]
    public function update(int $id, Request $request, CategoryRepositoryInterface $repo): JsonResponse
    {
        $category = $repo->getCategory2ById($id);
        if (!$category) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];
        if (array_key_exists('name', $data)) {
            $category->setName($data['name']);
        }

        $repo->saveCategory2($category);

        return $this->json(['id' => $category->getId(), 'name' => $category->getName()]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id, CategoryRepositoryInterface $repo): JsonResponse
    {
        $category = $repo->getCategory2ById($id);
        if (!$category) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $repo->removeCategory2($category);

        return $this->json(null, 204);
    }
}
