<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'ean_code',
        'name',
    ];

    // Relationships

    public function stationProducts()
    {
        return $this->hasMany(StationProduct::class);
    }

    public function requests()
    {
        return $this->hasMany(StationRequest::class);
    }
}
