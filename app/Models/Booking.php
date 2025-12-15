<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'place_id',
        'user_id',      // <— wajib ada
        'date_time',
        'people',
        'table_name'
    ];

    public function place()
    {
        return $this->belongsTo(Place::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);   // <— relasi ke user
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'booking_product')
                    ->withPivot('quantity');
    }
}
