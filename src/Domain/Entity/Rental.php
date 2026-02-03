<?php

namespace App\Domain\Entity;

use App\Infrastructure\Repository\DoctrineRentalRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DoctrineRentalRepository::class)]
#[ORM\Table(name: 'rentals')]
class Rental
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['rental:list', 'rental:detail'])]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Artwork::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['rental:list', 'rental:detail'])]
    private Artwork $artwork;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['rental:detail'])]
    private User $user;

    #[ORM\Column(type: 'date')]
    #[Assert\NotNull]
    #[Groups(['rental:list', 'rental:detail'])]
    private \DateTimeInterface $startAt;

    #[ORM\Column(type: 'date')]
    #[Assert\NotNull]
    #[Groups(['rental:list', 'rental:detail'])]
    private \DateTimeInterface $endAt;

    #[ORM\Column(length: 20)]
    #[Groups(['rental:list', 'rental:detail'])]
    private string $status = 'pending';

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Groups(['rental:list', 'rental:detail'])]
    private string $totalPrice;

    #[ORM\Column]
    #[Groups(['rental:detail'])]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getArtwork(): Artwork
    {
        return $this->artwork;
    }

    public function setArtwork(Artwork $artwork): self
    {
        $this->artwork = $artwork;
        return $this;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getStartAt(): \DateTimeInterface
    {
        return $this->startAt;
    }

    public function setStartAt(\DateTimeInterface $startAt): self
    {
        $this->startAt = $startAt;
        return $this;
    }

    public function getEndAt(): \DateTimeInterface
    {
        return $this->endAt;
    }

    public function setEndAt(\DateTimeInterface $endAt): self
    {
        $this->endAt = $endAt;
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

    public function getTotalPrice(): string
    {
        return $this->totalPrice;
    }

    public function setTotalPrice(string $totalPrice): self
    {
        $this->totalPrice = $totalPrice;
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
