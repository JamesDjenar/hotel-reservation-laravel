<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = ['awaiting' => Payment::where('status','submitted')->count(), 'confirmed' => Booking::where('status','confirmed')->count(), 'checked_in' => Booking::where('status','checked_in')->count()];
        $pendingPayments = Payment::with(['booking.user','booking.room.roomType'])->where('status','submitted')->latest()->take(8)->get();
        return view('staff.dashboard', compact('stats','pendingPayments'));
    }
}
