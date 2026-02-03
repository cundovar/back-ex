<?php

namespace App\Domain\Entity;

use App\Infrastructure\Repository\DoctrineArtworkRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DoctrineArtworkRepository::class)]
#[ORM\Table(name: 'artworks')]
class Artwork
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['artwork:list', 'artwork:detail', 'rental:detail'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['artwork:list', 'artwork:detail'])]
    private string $title;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['artwork:detail'])]
    private ?string $description = null;

    #[ORM\Column(length: 500, nullable: true)]
    #[Groups(['artwork:list', 'artwork:detail'])]
    private ?string $imageUrl = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\PositiveOrZero]
    #[Groups(['artwork:list', 'artwork:detail'])]
    private string $dailyPrice;

    #[ORM\Column(length: 20)]
    #[Groups(['artwork:list', 'artwork:detail'])]
    private string $status = 'available';

    #[ORM\ManyToOne(targetEntity: Category1::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['artwork:list', 'artwork:detail'])]
    private Category1 $category1;

    #[ORM\ManyToOne(targetEntity: Category2::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['artwork:list', 'artwork:detail'])]
    private Category2 $category2;

    #[ORM\Column(nullable: true)]
    #[Groups(['artwork:detail'])]
    private ?int $qualityScore = null;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['artwork:detail'])]
    private ?array $qualityIssues = null;

    #[ORM\Column(type: 'json', nullable: true)]
    #[Groups(['artwork:detail'])]
    private ?array $qualitySuggestions = null;

    #[ORM\Column]
    #[Groups(['artwork:detail'])]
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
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

    public function getQualityScore(): ?int
    {
        return $this->qualityScore;
    }

    public function setQualityScore(?int $qualityScore): self
    {
        $this->qualityScore = $qualityScore;
        return $this;
    }

    public function getQualityIssues(): ?array
    {
        return $this->qualityIssues;
    }

    public function setQualityIssues(?array $qualityIssues): self
    {
        $this->qualityIssues = $qualityIssues;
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
