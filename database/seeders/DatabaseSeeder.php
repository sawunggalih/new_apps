<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo.one@example.com'],
            [
                'name' => fake()->name(),
                'password' => Hash::make('password-one'),
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'demo.two@example.com'],
            [
                'name' => fake()->name(),
                'password' => Hash::make('password-two'),
                'email_verified_at' => now(),
            ],
        );
    }
}
