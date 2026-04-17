<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Gerente Principal',
            'email' => 'gerente@farmacia.com',
            'edad' => 35,
            'puesto' => 'Gerente',
            'turno' => 'Matutino',
            'role' => 'gerente',
            'password' => Hash::make('12345678'),
        ]);
    }
}