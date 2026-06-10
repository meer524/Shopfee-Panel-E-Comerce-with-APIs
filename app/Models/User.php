<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory,Notifiable,SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'refresh_token',
        'status'
    ];

    protected $casts = [
        'password' => 'hashed', 
    ];

    protected $hidden = [
        'password',
        'refresh_token'
    ];

    // Required for JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return ['role' => $this->role];
    }

    // ================
    // RELATIONSHIPS
    // ================

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}