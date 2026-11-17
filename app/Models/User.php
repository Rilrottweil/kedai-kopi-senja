<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'phone',
        'role',
        'password',
        'must_change_password',
        'api_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
        ];
    }

    // Helper Pemeriksaan Peran Pengguna (UKK Role Check)
    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isManajer(): bool
    {
        return $this->role === 'manajer';
    }

    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan';
    }
}