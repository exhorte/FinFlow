<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1 Admin
        User::create([
            'name' => 'Administrateur FinFlow',
            'email' => 'admin@finflow.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+221771234567',
            'is_active' => true,
        ]);

        // 3 Agents
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "Agent de Crédit $i",
                'email' => "agent$i@finflow.com",
                'password' => Hash::make('password'),
                'role' => 'agent',
                'phone' => "+22177000000$i",
                'is_active' => true,
            ]);
        }

        // 10 Membres Users
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Client FinFlow $i",
                'email' => "membre$i@finflow.com",
                'password' => Hash::make('password'),
                'role' => 'membre',
                'phone' => "+2217800000" . str_pad($i, 2, '0', STR_PAD_LEFT),
                'is_active' => true,
            ]);
        }
    }
}
