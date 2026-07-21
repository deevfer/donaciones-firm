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
        User::query()->updateOrCreate(
            ['email' => env('CMS_ADMIN_EMAIL', 'admin@donaciones.local')],
            [
                'name' => env('CMS_ADMIN_NAME', 'Administrador'),
                'password' => env('CMS_ADMIN_PASSWORD', 'admin12345'),
                'role' => 'admin',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => env('CMS_USER_EMAIL', 'user@donaciones.local')],
            [
                'name' => env('CMS_USER_NAME', 'Usuario'),
                'password' => env('CMS_USER_PASSWORD', 'user12345'),
                'role' => 'user',
            ],
        );
    }
}
