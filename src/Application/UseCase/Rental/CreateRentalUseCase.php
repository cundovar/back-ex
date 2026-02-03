<?php

namespace App\Application\UseCase\Rental;

use App\Domain\Entity\Rental;
use App\Domain\Entity\User;
use App\Domain\Repository\ArtworkRepositoryInterface;
use App\Domain\Repository\RentalRepositoryInterface;
use App\Domain\Service\AvailabilityPolicy;
use App\Domain\Service\PriceCalculator;
use App\Domain\ValueObject\RentalStatus;

class CreateRentalUseCase
{
    public function __construct(
        private ArtworkRepositoryInterface $artworkRepository,
        private RentalRepositoryInterface $rentalRepository,
        private AvailabilityPolicy $availabilityPolicy,
        private PriceCalculator $priceCalculator
    ) {
    }

    public function execute(array $data, User $user): Rental
    {
        foreach (['artwork_id', 'start_at', 'end_at'] as $field) {
            if (empty($data[$field])) {
                throw new \InvalidArgumentException(sprintf('Missing field: %s', $field));
            }
        }

        $artwork = $this->artworkRepository->getById((int) $data['artwork_id']);
        if (!$artwork) {
            throw new \InvalidArgumentException('Artwork not found');
        }

        $startAt = new \DateTimeImmutable($data['start_at']);
        $endAt = new \DateTimeImmutable($data['end_at']);

        if ($endAt < $startAt) {
            throw new \InvalidArgumentException('End date must be after start date');
        }

        $existingRentals = $this->rentalRepository->findByArtwork($artwork);
        if (!$this->availabilityPolicy->isAvailable($artwork, $startAt, $endAt, $existingRentals)) {
            throw new \InvalidArgumentException('Artwork not available for selected dates');
        }

        $rental = new Rental();
        $rental->setArtwork($artwork);
        $rental->setUser($user);
        $rental->setStartAt($startAt);
        $rental->setEndAt($endAt);
        $rental->setStatus(RentalStatus::PENDING);
        $rental->setTotalPrice($this->priceCalculator->calculateTotal($artwork->getDailyPrice(), $startAt, $endAt));

        $this->rentalRepository->save($rental);

        return $rental;
    }
}
