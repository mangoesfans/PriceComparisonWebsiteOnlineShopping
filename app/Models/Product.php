<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'image'];

    public function prices()
    {
        return $this->hasMany(Price::class);
    }

    public function priceHistory()
    {
        return $this->hasMany(priceHistory::class)->orderBy('recorded_at', 'desc');
    }
    
}
