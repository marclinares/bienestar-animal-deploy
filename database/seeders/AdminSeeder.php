<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@ayuntamiento.es',
            'password' => bcrypt('pruebaprueba'),
            'role'     => 'admin',
        ]);
    }
}