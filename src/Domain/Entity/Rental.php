<?php

namespace App\Domain\Entity;

use App\Domain\ValueObject\RentalStatus;

class Rental
{
    private ?int $id = null;
    private Artwork $artwork;
    private User $user;
    private \DateTimeImmutable $startAt;
    private \DateTimeImmutable $endAt;
    private RentalStatus $status = RentalStatus::PENDING;
    private string $totalPrice;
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

    public function getStartAt(): \DateTimeImmutable
    {
        return $this->startAt;
    }

    public function setStartAt(\DateTimeImmutable $startAt): self
    {
        $this->startAt = $startAt;
        return $this;
    }

    public function getEndAt(): \DateTimeImmutable
    {
        return $this->endAt;
    }

    public function setEndAt(\DateTimeImmutable $endAt): self
    {
        $this->endAt = $endAt;
        return $this;
    }

    public function getStatus(): RentalStatus
    {
        return $this->status;
    }

    public function setStatus(RentalStatus $status): self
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
