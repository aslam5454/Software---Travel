<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'type'];

    public function destinations()
    {
        return $this->hasMany(Destination::class);
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
