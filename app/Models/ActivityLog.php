<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user', 'aktivitas'];

    protected $casts = ['created_at' => 'datetime'];

    public static function catat(string $user, string $aktivitas): void
    {
        static::create(['user' => $user, 'aktivitas' => $aktivitas]);
    }
}
