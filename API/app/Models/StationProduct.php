<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StationProduct extends Model
{
    protected $fillable = [
        'station_id',
        'product_id',
        'stock_quantity',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relationships

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
