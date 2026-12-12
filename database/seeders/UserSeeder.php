<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'hanover_admin'],
            [
                'nama'         => 'Nazwa Arneta Wardhani',
                'password'     => Hash::make('Hanover2026!'),
                'foto_profile' => 'uploads/profile/nazwa.jpg',
            ]
        );
    }
}
