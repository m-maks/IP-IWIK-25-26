<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StationRequest extends Model
{

    protected $fillable = [
        'station_id',
        'requester_id',
        'resolver_id',
        'product_id',
        'quantity',
        'status',
        'request_amount',
    ];

    protected $casts = [
        'status' => 'integer',
        'request_amount' => 'decimal:2',
    ];

    // Relationships

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolver_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
