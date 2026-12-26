<?php

namespace App\Enums;

enum FulfillmentStatus: string
{
    case Pending = 'Pending';
    case Confirmed = 'Confirmed';
    case Shipped = 'Shipped';
    case Complete = 'Complete';
    case Cancelled = 'Cancelled';

    public function isFinal(): bool
    {
        return in_array($this, [
            self::Complete,
            self::Cancelled,
        ], true);
    }
}
