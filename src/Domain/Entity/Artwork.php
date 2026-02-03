<?php

namespace App\Domain\Entity;

use App\Domain\ValueObject\ArtworkStatus;

class Artwork
{
    private ?int $id = null;
    private string $title;
    private ?string $description = null;
    private ?string $imageUrl = null;
    private string $dailyPrice;
    private ArtworkStatus $status = ArtworkStatus::AVAILABLE;
    private Category1 $category1;
    private Category2 $category2;
    private ?array $qualityAnalysis = null;
    private ?array $qualitySuggestions = null;
    private ?string $qualitySource = null;
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    public function setImageUrl(?string $imageUrl): self
    {
        $this->imageUrl = $imageUrl;
        return $this;
    }

    public function getDailyPrice(): string
    {
        return $this->dailyPrice;
    }

    public function setDailyPrice(string $dailyPrice): self
    {
        $this->dailyPrice = $dailyPrice;
        return $this;
    }

    public function getStatus(): ArtworkStatus
    {
        return $this->status;
    }

    public function setStatus(ArtworkStatus $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getCategory1(): Category1
    {
        return $this->category1;
    }

    public function setCategory1(Category1 $category1): self
    {
        $this->category1 = $category1;
        return $this;
    }

    public function getCategory2(): Category2
    {
        return $this->category2;
    }

    public function setCategory2(Category2 $category2): self
    {
        $this->category2 = $category2;
        return $this;
    }

    public function getQualityAnalysis(): ?array
    {
        return $this->qualityAnalysis;
    }

    public function setQualityAnalysis(?array $qualityAnalysis): self
    {
        $this->qualityAnalysis = $qualityAnalysis;
        return $this;
    }

    public function getQualitySuggestions(): ?array
    {
        return $this->qualitySuggestions;
    }

    public function setQualitySuggestions(?array $qualitySuggestions): self
    {
        $this->qualitySuggestions = $qualitySuggestions;
        return $this;
    }

    public function getQualitySource(): ?string
    {
        return $this->qualitySource;
    }

    public function setQualitySource(?string $qualitySource): self
    {
        $this->qualitySource = $qualitySource;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
