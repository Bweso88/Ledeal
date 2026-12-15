<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@ledeal.test')],
            ['name' => 'Administrateur', 'password' => env('ADMIN_PASSWORD', 'change-me-now'), 'is_admin' => true],
        );

        $this->call(CatalogSeeder::class);
    }
}
