<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $bookings = Booking::with(['room.roomType','payment'])->where('user_id',$request->user()->id)->latest()->take(5)->get();
        $counts = ['total' => Booking::where('user_id',$request->user()->id)->count(), 'active' => Booking::where('user_id',$request->user()->id)->whereIn('status',Booking::ACTIVE_STATUSES)->count()];
        return view('buyer.dashboard', compact('bookings','counts'));
    }
}
