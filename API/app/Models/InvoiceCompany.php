<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceCompany extends Model
{
    protected $fillable = [
        'tax_id',
        'name',
        'address',
    ];

    protected $casts = [
        'address' => 'array',
    ];

    // Relationships

    public function receipts()
    {
        return $this->hasMany(Receipt::class, 'company_id');
    }
}
