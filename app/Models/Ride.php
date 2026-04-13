<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    /** @use HasFactory<\Database\Factories\RideFactory> */
    use HasFactory;

    protected $fillable = [
        'client_id',
        'driver_id',
        'vehicle_type',
        'pickup_lat',
        'pickup_lng',
        'destination_lat',
        'destination_lng',
        'price',
        'payment_method',
        'status'
    ];
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}