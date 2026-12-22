<?php

namespace App\Enums;

enum IdentityDocumentType: string
{
    case KTP = 'KTP';
    case SIM = 'SIM';
    case KTM = 'KTM';
    case StudentCard = 'Kartu Pelajar';
}
