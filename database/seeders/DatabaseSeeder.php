<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cambia estas contraseñas después del primer ingreso.
        User::firstOrCreate(['email' => 'dev@juricorp.test'], [
            'name' => 'Desarrollador',
            'password' => 'password',
            'role' => Role::Developer,
            'is_active' => true,
        ]);

        User::firstOrCreate(['email' => 'admin@juricorp.test'], [
            'name' => 'Administrador',
            'password' => 'password',
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        $this->call([ContentSeeder::class, AreaSeeder::class, PostSeeder::class]);
    }
}
