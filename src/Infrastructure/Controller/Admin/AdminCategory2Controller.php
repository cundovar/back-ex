<?php

namespace App\Infrastructure\Controller\Admin;

use App\Domain\Entity\Category2;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/admin/categories2')]
class AdminCategory2Controller extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $categories = $em->getRepository(Category2::class)->findAll();
        return $this->json($categories, 200, [], ['groups' => 'artwork:detail']);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];
        if (empty($data['name'])) {
            return $this->json(['error' => 'Name required'], 400);
        }

        $category = new Category2();
        $category->setName($data['name']);
        $em->persist($category);
        $em->flush();

        return $this->json($category, 201, [], ['groups' => 'artwork:detail']);
    }

    #[Route('/{id}', methods: ['PATCH'])]
    public function update(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $category = $em->getRepository(Category2::class)->find($id);
        if (!$category) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];
        if (array_key_exists('name', $data)) {
            $category->setName($data['name']);
        }

        $em->flush();

        return $this->json($category, 200, [], ['groups' => 'artwork:detail']);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id, EntityManagerInterface $em): JsonResponse
    {
        $category = $em->getRepository(Category2::class)->find($id);
        if (!$category) {
            return $this->json(['error' => 'Not found'], 404);
        }

        $em->remove($category);
        $em->flush();

        return $this->json(null, 204);
    }
}
