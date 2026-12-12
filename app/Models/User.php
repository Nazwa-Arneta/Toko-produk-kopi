<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['nama', 'username', 'password', 'foto_profile'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function getFotoUrlAttribute(): string
    {
        return asset($this->foto_profile ?: 'uploads/profile/nazwa.jpg');
    }
}
