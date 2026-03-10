<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::KASIR, UserRole::OWNER], true);
    }

    public function view(User $user, Booking $booking): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::KASIR], true);
    }

    public function update(User $user, Booking $booking): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::KASIR], true);
    }

    public function delete(User $user, Booking $booking): bool
    {
        return in_array($user->role, [UserRole::ADMIN], true);
    }
}

