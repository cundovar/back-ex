<?php

namespace App\Domain\ValueObject;

enum RentalStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case ACTIVE = 'active';
    case RETURNED = 'returned';
}
