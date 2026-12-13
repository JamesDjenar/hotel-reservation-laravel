<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;
    protected $fillable = ['room_type_id', 'room_number', 'floor', 'price_per_night', 'capacity', 'description', 'image_path', 'status'];
    protected function casts(): array { return ['price_per_night' => 'decimal:2', 'capacity' => 'integer', 'floor' => 'integer']; }
    public function roomType() { return $this->belongsTo(RoomType::class); }
    public function amenities() { return $this->belongsToMany(Amenity::class)->withTimestamps(); }
    public function bookings() { return $this->hasMany(Booking::class); }
    public function getImageUrlAttribute(): string { return $this->image_path ? asset('storage/'.$this->image_path) : asset('images/room-placeholder.svg'); }
}
