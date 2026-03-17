<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admins
        User::factory()->count(2)->create([
            'role' => 'admin',
            'password' => Hash::make('password')
        ]);

        // Organizers
        User::factory()->count(3)->create([
            'role' => 'organizer',
        ]);

        // Customers
        User::factory()->count(10)->create([
            'role' => 'customer',
        ]);
    }
}
