<?php

namespace App\Domain\ValueObject;

enum ArtworkStatus: string
{
    case AVAILABLE = 'available';
    case MAINTENANCE = 'maintenance';
    case ARCHIVED = 'archived';
}
