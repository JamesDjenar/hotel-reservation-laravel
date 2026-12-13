<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, ['admin', 'staff', 'buyer'], true); }
    public function view(User $user, Booking $booking): bool { return in_array($user->role, ['admin', 'staff'], true) || $booking->user_id === $user->id; }
    public function update(User $user, Booking $booking): bool
    {
        if (in_array($user->role, ['admin', 'staff'], true)) return true;
        return $booking->user_id === $user->id && $booking->canBeCancelledByBuyer();
    }
}
