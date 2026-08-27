<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * role = 'user'  -> registers themself via /register
     * role = 'admin' -> only ever created manually in the database (AdminSeeder)
     */
    protected $fillable = [
        'nama_lengkap',
        'id_admin',
        'email',
        'password',
        'nomor_hp',
        'role',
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
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function fakturs()
    {
        return $this->hasMany(Faktur::class);
    }
}
