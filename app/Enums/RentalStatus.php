<?php

namespace App\Enums;

enum RentalStatus: string
{
    case Booked = 'Booked';
    case Rented = 'Rented';
    case Overdue = 'Overdue';
    case Returned = 'Returned';
    case Cancelled = 'Cancelled';

    public function isOverdue(): bool
    {
        return $this === self::Overdue;
    }

    public function isReturned(): bool
    {
        return $this === self::Returned;
    }

    public function isInCustomerPossession(): bool
    {
        return in_array($this, [
            self::Rented,
            self::Overdue,
        ], true);
    }
}
