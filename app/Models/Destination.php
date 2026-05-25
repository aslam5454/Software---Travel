<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'country', 'city', 'description',
        'image', 'gallery', 'lat', 'lng', 'budget_min', 'budget_max', 'tips', 'is_featured'
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_featured' => 'boolean',
        'budget_min' => 'float',
        'budget_max' => 'float',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function wishlists()
    {
        return $this->morphMany(Wishlist::class, 'wishlistable');
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }
}
