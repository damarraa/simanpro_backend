<?php

namespace Database\Seeders;

use App\Models\LaborType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LaborTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LaborType::query()->delete();

        $laborTypes = [
            ['name' => 'Kepala Tukang / Mandor', 'unit' => 'Hari', 'rate' =>  224366],
            ['name' => 'Kepala Tukang Batu', 'unit' => 'Hari', 'rate' => 224366],
            ['name' => 'Kepala Tukang Kayu', 'unit' => 'Hari', 'rate' => 224366],
            ['name' => 'Kepala Tukang Listrik / Mandor', 'unit' => 'Hari', 'rate' => 224366],
            ['name' => 'Pekerja', 'unit' => 'Hari', 'rate' =>  171984],
            ['name' => 'Tukang', 'unit' => 'Hari', 'rate' =>   210721],
            ['name' => 'Tukang Batu', 'unit' => 'Hari', 'rate' => 210721],
            ['name' => 'Tukang Besi', 'unit' => 'Hari', 'rate' => 210721],
            ['name' => 'Tukang Cat', 'unit' => 'Hari', 'rate' =>   210721],
            ['name' => 'Tukang Kayu', 'unit' => 'Hari', 'rate' =>   210721],
            ['name' => 'Tukang Las', 'unit' => 'Hari', 'rate' =>   210721],
            ['name' => 'Tukang Listrik', 'unit' => 'Hari', 'rate' =>   210721],
        ];

        foreach ($laborTypes as $type) {
            LaborType::create($type);
        }
    }
}
