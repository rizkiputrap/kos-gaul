<?php

namespace App\Enums;

enum RentalType: string
{
    case HARIAN = 'HARIAN';
    case MINGGUAN = 'MINGGUAN';
    case BULANAN = 'BULANAN';
    case TAHUNAN = 'TAHUNAN';
}

