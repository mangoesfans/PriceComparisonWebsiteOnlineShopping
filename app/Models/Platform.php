<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Platform extends Model
{
    protected $fillable = ['name', 'website_url', 'logo'];

    public function prices()
    {
        return $this->hasMany(Price::class);
    }
}
