<?php

namespace App\Enums;

enum IdentityStatus: string
{
    case Missing = 'Missing';
    case Pending = 'Pending';
    case Verified = 'Verified';
    case Rejected = 'Rejected';

    public function isVerified(): bool
    {
        return $this === self::Verified;
    }
}
