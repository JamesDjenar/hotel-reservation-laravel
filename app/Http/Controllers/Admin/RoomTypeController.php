<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomTypeRequest;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    public function index(): View { $roomTypes = RoomType::withCount('rooms')->orderBy('name')->get(); return view('admin.room-types.index', compact('roomTypes')); }
    public function store(StoreRoomTypeRequest $request): RedirectResponse { RoomType::create($request->validated()); return back()->with('success','Tipe kamar berhasil ditambahkan.'); }
    public function update(StoreRoomTypeRequest $request, RoomType $roomType): RedirectResponse { $roomType->update($request->validated()); return back()->with('success','Tipe kamar berhasil diperbarui.'); }
    public function destroy(RoomType $roomType): RedirectResponse
    {
        if ($roomType->rooms()->exists()) return back()->with('error','Tipe kamar tidak dapat dihapus karena masih digunakan.');
        $roomType->delete(); return back()->with('success','Tipe kamar berhasil dihapus.');
    }
}
