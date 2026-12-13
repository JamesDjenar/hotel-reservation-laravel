<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class BookingStatusController extends Controller
{
    public function update(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $next = $request->validated('status');
        $allowed = $booking->status === 'confirmed' && $next === 'checked_in' || $booking->status === 'checked_in' && $next === 'completed';
        abort_unless($allowed, 422, 'Perubahan status tidak sesuai alur reservasi.');
        DB::transaction(fn () => $booking->update(['status' => $next]));
        return back()->with('success','Status pemesanan berhasil diperbarui.');
    }
}
