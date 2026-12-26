<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'Pending';
    case AwaitingVerification = 'AwaitingVerification';
    case Paid = 'Paid';
    case Expired = 'Expired';
    case Rejected = 'Rejected';
    case Cancelled = 'Cancelled';

    public function isPaid(): bool
    {
        return $this === self::Paid;
    }

    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    public function isAwaitingVerification(): bool
    {
        return $this === self::AwaitingVerification;
    }
}
