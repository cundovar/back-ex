<?php

namespace App\Infrastructure\Controller\Admin;

use App\Infrastructure\Service\ArtworkImageUploader;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/admin/uploads')]
class AdminUploadController extends AbstractController
{
    #[Route('/artwork-image', methods: ['POST'])]
    public function uploadArtworkImage(Request $request, ArtworkImageUploader $uploader): JsonResponse
    {
        $file = $request->files->get('file');
        if (!$file) {
            return $this->json(['error' => 'File required'], 400);
        }

        try {
            $url = $uploader->upload($file);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Upload failed', 'detail' => $e->getMessage()], 500);
        }

        return $this->json(['url' => $url], 201);
    }
}
