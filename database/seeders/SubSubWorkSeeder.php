<?php

namespace Database\Seeders;

use App\Models\SubSubWork;
use App\Models\Work;
use App\Models\WorkType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubSubWorkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SubSubWork::query()->delete();

        $puWorkType = WorkType::where('name', 'Standar KemenPU')->first();

        if (!$puWorkType) {
            $this->command->error('Jenis pekerjaan "Standar KemenPU" tidak ditemukan.');
            return;
        }

        $workPU = Work::create([
            'name' => ''
        ]);
    }
}
