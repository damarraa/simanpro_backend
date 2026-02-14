<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdditionalUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- Dummy Admin ---
        $admin = User::create([
            'name' => 'Admin XYZ',
            'email' => 'admin2@example.com',
            'password' => Hash::make('testing123'),
            'is_active' => true,
        ]);

        $admin->assignRole('Admin');
        
        // --- Dummy Project Manager ---
        $pm = User::create([
            'name' => 'PM XYZ',
            'email' => 'pm2@example.com',
            'password' => Hash::make('testing123'),
            'is_active' => true,
        ]);

        $pm->assignRole('Project Manager');

        // --- Dummy Logistic ---
        $logistic = User::create([
            'name' => 'Logistic XYZ',
            'email' => 'log2@example.com',
            'password' => Hash::make('testing123'),
            'is_active' => true,
        ]);

        $logistic->assignRole('Logistic');

        // --- Dummy Supervisor ---
        $spv = User::create([
            'name' => 'Spv XYZ',
            'email' => 'spv2@example.com',
            'password' => Hash::make('testing123'),
            'is_active' => true,
        ]);

        $spv->assignRole('Supervisor');
    }
}
