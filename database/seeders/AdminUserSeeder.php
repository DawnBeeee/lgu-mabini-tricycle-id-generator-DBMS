<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@lgumabini.com'], // default email
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'), // change this
                'email_verified_at' => now(),
            ]
        );
    }
}