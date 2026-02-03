<?php

namespace App\Infrastructure\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class ArtworkImageUploader
{
    private const MAX_SIZE_BYTES = 5_000_000;
    private const ALLOWED_MIME = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public function __construct(private string $targetDir)
    {
    }

    public function upload(UploadedFile $file): string
    {
        if (!$file->isValid()) {
            throw new \InvalidArgumentException(sprintf('Upload error code: %s', $file->getError()));
        }

        if (!in_array($file->getMimeType(), self::ALLOWED_MIME, true)) {
            throw new \InvalidArgumentException('Invalid file type');
        }

        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new \InvalidArgumentException('File too large');
        }

        if (!is_dir($this->targetDir)) {
            mkdir($this->targetDir, 0775, true);
        }
        if (!is_writable($this->targetDir)) {
            throw new \InvalidArgumentException('Upload directory not writable');
        }

        $extension = $file->guessExtension() ?: 'jpg';
        $filename = sprintf('%s.%s', bin2hex(random_bytes(8)), $extension);
        $file->move($this->targetDir, $filename);

        return '/images/art/' . $filename;
    }
}
