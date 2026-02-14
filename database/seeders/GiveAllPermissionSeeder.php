<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class GiveAllPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua permission yang ada
        $allPermissions = Permission::all();

        // 1. Beri semua permission ke semua role
        Role::all()->each(function ($role) use ($allPermissions) {
            $role->syncPermissions($allPermissions);
        });

        // 2. Beri semua permission ke semua user (langsung via permission, tanpa role)
        User::all()->each(function ($user) use ($allPermissions) {
            $user->syncPermissions($allPermissions);
        });

        $this->command->info('✅ Semua role & user sekarang punya akses penuh ke semua permission.');
    }
}
