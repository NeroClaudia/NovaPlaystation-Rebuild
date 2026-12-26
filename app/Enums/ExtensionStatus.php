<?php

namespace App\Enums;

enum ExtensionStatus: string
{
    case PendingPayment = 'PendingPayment';
    case AwaitingVerification = 'AwaitingVerification';
    case Approved = 'Approved';
    case Rejected = 'Rejected';
    case Expired = 'Expired';

    public function isActive(): bool
    {
        return in_array($this, [
            self::PendingPayment,
            self::AwaitingVerification,
        ], true);
    }

    public function isApproved(): bool
    {
        return $this === self::Approved;
    }
}
