<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@ayuntamiento.es'],
            [
                'name'     => 'Administrador',
                'password' => bcrypt('tu_contraseña'),
                'role'     => 'admin',
            ]
        );
    }
}