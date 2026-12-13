<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['booking_id', 'payment_reference', 'payment_method', 'amount', 'proof_path', 'status', 'verified_by', 'verified_at', 'rejection_reason'];
    protected function casts(): array { return ['amount' => 'decimal:2', 'verified_at' => 'datetime']; }
    public function booking() { return $this->belongsTo(Booking::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
    public function getProofUrlAttribute(): ?string { return $this->proof_path ? asset('storage/'.$this->proof_path) : null; }
}
