<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class BookingService
{
    public function create(User $user, array $data): Booking
    {
        return DB::transaction(function () use ($user, $data) {
            $room = Room::query()->lockForUpdate()->findOrFail($data['room_id']);
            $checkIn = Carbon::parse($data['check_in'])->startOfDay();
            $checkOut = Carbon::parse($data['check_out'])->startOfDay();
            $nights = $checkIn->diffInDays($checkOut);

            if ($room->status !== 'available') {
                throw ValidationException::withMessages(['room_id' => 'Kamar sedang tidak tersedia.']);
            }
            if ((int) $data['guests'] > $room->capacity) {
                throw ValidationException::withMessages(['guests' => 'Jumlah tamu melebihi kapasitas kamar.']);
            }
            $overlap = Booking::query()->where('room_id', $room->id)
                ->whereIn('status', Booking::ACTIVE_STATUSES)
                ->whereDate('check_in', '<', $checkOut->toDateString())
                ->whereDate('check_out', '>', $checkIn->toDateString())
                ->exists();
            if ($overlap) {
                throw ValidationException::withMessages(['room_id' => 'Kamar sudah dipesan pada rentang tanggal tersebut. Silakan pilih tanggal atau kamar lain.']);
            }

            $booking = Booking::create([
                'booking_code' => 'HTL-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'user_id' => $user->id, 'room_id' => $room->id,
                'check_in' => $checkIn->toDateString(), 'check_out' => $checkOut->toDateString(),
                'guests' => $data['guests'], 'nights' => $nights,
                'total_price' => $room->price_per_night * $nights,
                'status' => 'pending_payment', 'notes' => $data['notes'] ?? null,
            ]);
            Payment::create([
                'booking_id' => $booking->id,
                'payment_reference' => 'PAY-'.Str::upper(Str::random(10)),
                'payment_method' => 'bank_transfer', 'amount' => $booking->total_price,
                'status' => 'pending',
            ]);
            return $booking;
        });
    }

    public function cancelByBuyer(Booking $booking): void
    {
        if (! $booking->canBeCancelledByBuyer()) {
            throw ValidationException::withMessages(['booking' => 'Pemesanan yang sudah dikonfirmasi tidak dapat dibatalkan melalui akun pembeli. Hubungi staff hotel.']);
        }
        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            $booking->payment?->update(['status' => 'cancelled']);
        });
    }
}
