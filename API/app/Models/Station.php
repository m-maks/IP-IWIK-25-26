<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    protected $fillable = [
        'address',
    ];

    protected $casts = [
        'address' => 'array',
    ];

    // Relationships

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_station')
            ->withTimestamps();
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }

    public function stationProducts()
    {
        return $this->hasMany(StationProduct::class);
    }

    public function requests()
    {
        return $this->hasMany(StationRequest::class);
    }
}
