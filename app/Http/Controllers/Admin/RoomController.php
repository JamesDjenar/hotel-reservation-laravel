<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Models\Amenity;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::with(['roomType','amenities'])->latest()->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }
    public function create(): View
    {
        $roomTypes = RoomType::orderBy('name')->get(); $amenities = Amenity::orderBy('name')->get();
        return view('admin.rooms.form', compact('roomTypes','amenities'));
    }
    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $amenities = $data['amenities'] ?? []; unset($data['amenities']);
        if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('rooms', 'public');
        $room = Room::create($data); $room->amenities()->sync($amenities);
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }
    public function edit(Room $room): View
    {
        $roomTypes = RoomType::orderBy('name')->get(); $amenities = Amenity::orderBy('name')->get();
        $room->load('amenities');
        return view('admin.rooms.form', compact('room','roomTypes','amenities'));
    }
    public function update(StoreRoomRequest $request, Room $room): RedirectResponse
    {
        $data = $request->validated(); $amenities = $data['amenities'] ?? []; unset($data['amenities']);
        if ($request->hasFile('image')) {
            if ($room->image_path) Storage::disk('public')->delete($room->image_path);
            $data['image_path'] = $request->file('image')->store('rooms', 'public');
        }
        $room->update($data); $room->amenities()->sync($amenities);
        return redirect()->route('admin.rooms.index')->with('success', 'Data kamar berhasil diperbarui.');
    }
    public function destroy(Room $room): RedirectResponse
    {
        if ($room->bookings()->withTrashed()->exists()) {
            return back()->with('error', 'Kamar tidak dapat dihapus karena sudah memiliki riwayat pemesanan.');
        }
        if ($room->image_path) Storage::disk('public')->delete($room->image_path);
        $room->amenities()->detach(); $room->delete();
        return back()->with('success', 'Kamar berhasil dihapus.');
    }
}
