<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomType extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description', 'base_price', 'capacity'];
    protected function casts(): array { return ['base_price' => 'decimal:2', 'capacity' => 'integer']; }
    public function rooms() { return $this->hasMany(Room::class); }
}
