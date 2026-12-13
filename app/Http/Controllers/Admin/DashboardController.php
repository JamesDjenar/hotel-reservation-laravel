<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'rooms' => Room::count(), 'buyers' => User::where('role','buyer')->count(),
            'bookings' => Booking::count(), 'pending' => Booking::whereIn('status',['pending_payment','pending_verification'])->count(),
            'revenue' => Payment::where('status','verified')->sum('amount'),
        ];
        $latestBookings = Booking::with(['user','room.roomType','payment'])->latest()->take(8)->get();
        return view('admin.dashboard', compact('stats','latestBookings'));
    }
}
