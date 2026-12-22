<?php

namespace App\Enums;

enum RefundStatus: string
{
    case NotRequired = 'NotRequired';
    case UnderReview = 'UnderReview';
    case Pending = 'Pending';
    case Refunded = 'Refunded';

    public function isRefunded(): bool
    {
        return $this === self::Refunded;
    }
}
