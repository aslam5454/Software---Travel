<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id', 'name', 'type', 'price_per_night', 'capacity', 'amenities', 'images', 'is_available'
    ];

    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
        'is_available' => 'boolean',
        'price_per_night' => 'float',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
