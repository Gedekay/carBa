<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{

    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'nom_complet',
        'username',
        'phone',
        'password',
        'role',
        'status',
        'is_available',
        'is_online'
    ];

    protected $hidden = ['password'];

    public function location()
    {
        return $this->hasOne(DriverLocation::class, 'driver_id');
    }

    // ✅ historique courses
    public function ridesAsClient()
    {
        return $this->hasMany(Ride::class, 'client_id');
    }

    public function ridesAsDriver()
    {
        return $this->hasMany(Ride::class, 'driver_id');
    }
}