<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable
{

    use HasFactory, Notifiable;


    protected $fillable = [
        'nim',
        'name',
        'email',
        'password',
        'prodi',
        'angkatan',
        'alamat',
        'foto',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function password(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value ? bcrypt($value) : null
        );
    }
}
