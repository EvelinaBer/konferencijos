<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Administrator account for logging in
        User::create([
            'name' => 'Administratorius',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->call(ConferenceSeeder::class);
    }
}