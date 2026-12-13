<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = Booking::with(['room.roomType','payment'])->where('user_id',$request->user()->id)->latest()->paginate(10);
        return view('buyer.bookings.index', compact('bookings'));
    }
    public function create(Room $room): View
    {
        abort_unless($room->status === 'available', 404);
        $room->load(['roomType','amenities']);
        return view('buyer.bookings.create', compact('room'));
    }
    public function store(StoreBookingRequest $request, BookingService $service): RedirectResponse
    {
        $booking = $service->create($request->user(), $request->validated());
        return redirect()->route('buyer.bookings.show',$booking)->with('success','Pemesanan berhasil dibuat. Silakan unggah bukti pembayaran.');
    }
    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);
        $booking->load(['user','room.roomType','room.amenities','payment.verifier']);
        return view('buyer.bookings.show', compact('booking'));
    }
    public function cancel(Booking $booking, BookingService $service): RedirectResponse
    {
        $this->authorize('update', $booking);
        $service->cancelByBuyer($booking);
        return redirect()->route('buyer.bookings.index')->with('success','Pemesanan berhasil dibatalkan.');
    }
}
