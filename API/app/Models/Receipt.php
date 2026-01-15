<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = [
        'station_id',
        'sale_date',
        'amount',
        'company_id',
        'payment_type',
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'amount' => 'decimal:2',
    ];

    // Relationships

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function company()
    {
        return $this->belongsTo(InvoiceCompany::class, 'company_id');
    }
}
