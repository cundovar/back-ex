<?php

namespace App\Application\UseCase\Rental;

use App\Domain\Repository\RentalRepositoryInterface;
use App\Domain\ValueObject\RentalStatus;

class ApproveRentalUseCase
{
    public function __construct(private RentalRepositoryInterface $rentalRepository)
    {
    }

    public function execute(int $rentalId)
    {
        $rental = $this->rentalRepository->getById($rentalId);
        if (!$rental) {
            throw new \InvalidArgumentException('Rental not found');
        }

        $rental->setStatus(RentalStatus::APPROVED);
        $this->rentalRepository->save($rental);

        return $rental;
    }
}
