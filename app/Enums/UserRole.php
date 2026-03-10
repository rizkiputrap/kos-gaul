<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'ADMIN';
    case KASIR = 'KASIR';
    case OWNER = 'OWNER';
}

