<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $fillable = ['name', 'type', 'address', 'open_hours', 'rating', 'image_url', 'description'];

    public function products() {
        return $this->hasMany(Product::class);
    }
}

