<?php

namespace App\Enums;

enum BookingStatus: string
{
    case DIBOOKING = 'DIBOOKING';
    case CHECK_IN = 'CHECK_IN';
    case SELESAI = 'SELESAI';
    case DIBATALKAN = 'DIBATALKAN';
}

