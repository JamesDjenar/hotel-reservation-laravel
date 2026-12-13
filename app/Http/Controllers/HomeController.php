<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $rooms = Room::with(['roomType', 'amenities'])->where('status', 'available')->latest()->take(6)->get();
        return view('home', compact('rooms'));
    }
    public function showRoom(Room $room): View
    {
        abort_unless($room->status === 'available', 404);
        $room->load(['roomType', 'amenities']);
        return view('rooms.show', compact('room'));
    }
}
