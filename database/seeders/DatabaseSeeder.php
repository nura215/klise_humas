<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@klise.test',
        ], [
            'name' => 'Admin KLISE',
            'media_name' => 'Diskominfo Pagar Alam',
            'role' => UserRole::Admin,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        User::updateOrCreate([
            'email' => 'wartawan@klise.test',
        ], [
            'name' => 'Wartawan Demo',
            'media_name' => 'Media Besemah',
            'role' => UserRole::Wartawan,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
    }
}



