<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    public const ACTIVE_STATUSES = ['pending_payment', 'pending_verification', 'confirmed', 'checked_in', 'rejected'];
    protected $fillable = ['booking_code', 'user_id', 'room_id', 'check_in', 'check_out', 'guests', 'nights', 'total_price', 'status', 'notes'];
    protected function casts(): array { return ['check_in' => 'date', 'check_out' => 'date', 'total_price' => 'decimal:2', 'guests' => 'integer', 'nights' => 'integer']; }
    public function user() { return $this->belongsTo(User::class); }
    public function room() { return $this->belongsTo(Room::class); }
    public function payment() { return $this->hasOne(Payment::class); }
    public function scopeActive($query) { return $query->whereIn('status', self::ACTIVE_STATUSES); }
    public function canBeCancelledByBuyer(): bool { return in_array($this->status, ['pending_payment', 'pending_verification'], true); }
}
