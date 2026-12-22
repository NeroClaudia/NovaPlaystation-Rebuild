<?php

namespace App\Enums;

enum DeviceStatus: string
{
    case Available = 'Available';
    case Maintenance = 'Maintenance';

    public function isUnderMaintenance(): bool
    {
        return $this === self::Maintenance;
    }
}
