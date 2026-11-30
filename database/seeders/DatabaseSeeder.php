<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $rol = Rol::firstOrCreate(
            ['nombre' => 'Administrador'],
            ['description' => 'Rol administrador del sistema']
        );

        Usuario::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'rol_id' => $rol->id,
                'name' => 'Admin User',
                'password' => 'admin1234',
            ]
        );
    }
}
