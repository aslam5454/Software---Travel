<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itinerary extends Model
{
    protected $fillable = ['user_id', 'title', 'destinations', 'schedule', 'budget', 'notes'];
    protected $casts = [
        'destinations' => 'array',
        'schedule' => 'array',
        'budget' => 'float'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
