<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['place_id', 'name', 'price', 'image_url','description'];

    public function place() {
        return $this->belongsTo(Place::class);
    }
}

