<?php

namespace Database\Seeders;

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
        $adminUser = User::firstOrCreate(
            ['email' => 'galesaular@gmail.com'],
            [
                'name' => 'German Silva',
                'id_type' => 'venezolano',
                'id_number' => '30542925',
                'password' => bcrypt('Hola123.'),
                'role' => 'admin',
                'status' => 1,
                'phone' => '04128936611',
            ]
        );

        $categories = [
            ['name' => 'Casa', 'description' => 'Casas residenciales'],
            ['name' => 'Apartamento', 'description' => 'Departamentos y flats'],
            ['name' => 'Oficina', 'description' => 'Espacios comerciales para oficinas'],
            // ['name' => 'Terreno', 'description' => 'Lotes y terrenos baldíos'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::firstOrCreate(
                ['name' => $category['name']],
                $category + ['user_id' => $adminUser->id]
            );
        }

        $this->command->info('Livenza App: Datos iniciales creados con éxito.');
    }
}
