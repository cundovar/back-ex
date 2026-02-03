<?php

namespace App\Infrastructure\Client;

use App\Application\Port\ArtworkQualityCheckerInterface;
use App\Domain\Entity\Artwork;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ArtworkQualityClient implements ArtworkQualityCheckerInterface
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $mcpUrl
    ) {
    }

    public function check(Artwork $artwork): array
    {
        $response = $this->httpClient->request('POST', rtrim($this->mcpUrl, '/') . '/mcp/artwork/quality-check', [
            'json' => [
                'title' => $artwork->getTitle(),
                'description' => $artwork->getDescription(),
                'image_url' => $artwork->getImageUrl(),
                'category1' => $artwork->getCategory1()->getName(),
                'category2' => $artwork->getCategory2()->getName(),
            ],
        ]);

        return $response->toArray();
    }
}
