<?php

namespace Database\Seeders;

use App\Models\WorkType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WorkType::query()->delete();

        WorkType::create([
            'name' => 'Standar PLN',
            'reference_source' => 'PLN',
            'description' => 'RAB negosiasi jaringan distribusi Pekanbaru.',
            'is_active' => true,
        ]);

        WorkType::create([
            'name' => 'Standar KemenPU',
            'reference_source' => 'KemenPU 2025',
            'description' => '-',
            'is_active' => true,
        ]);
    }
}
