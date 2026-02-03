<?php

namespace App\Domain\Service;

class PriceCalculator
{
    public function calculateTotal(string $dailyPrice, \DateTimeInterface $start, \DateTimeInterface $end): string
    {
        $days = (int) $start->diff($end)->format('%a');
        $days = max(1, $days + 1);

        $total = (float) $dailyPrice * $days;

        return number_format($total, 2, '.', '');
    }
}
