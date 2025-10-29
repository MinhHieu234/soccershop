<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;              // <-- THÊM
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail // <-- THÊM implements
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // helper nhỏ để check quyền
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
