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
            ['email' => 'admin@fixit.test'],
            ['name' => 'Fixit Admin', 'role' => 'admin', 'password' => 'password']
        );

        User::query()->updateOrCreate(
            ['email' => 'manager@fixit.test'],
            ['name' => 'Fixit Manager', 'role' => 'manager', 'password' => 'password']
        );

        User::query()->updateOrCreate(
            ['email' => 'staff@fixit.test'],
            ['name' => 'Fixit Staff', 'role' => 'staff', 'password' => 'password']
        );
    }
}
