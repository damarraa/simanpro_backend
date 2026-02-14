<?php

namespace Database\Seeders;

use App\Models\LaborType;
use App\Models\Material;
use App\Models\SubWork;
use App\Models\SubWorkLabor;
use App\Models\SubWorkMaterial;
use App\Models\Work;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubWorkTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SubWorkMaterial::query()->delete();
        SubWorkLabor::query()->delete();

        $templates = [
            'Pemasangan Tiang, Pengecatan Tiang & Pemasangan Manshet' => [
                'Pas. Tiang Besi 9 Meter - 200 daN' => [
                    'materials' => [
                        'Tiang Besi 9 Meter - 200 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                        // Pekerjaan Cat
                        'Cat Minyak' => 1.4,
                        'Kwas' => 0,
                        'Pengencer' => 0,
                        // Pekerjaan Manchet
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.7,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.5],
                        // Jasa Konstruksi - Pek. Cat
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang Cat', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ]
            ]
        ];

        // Updated penjumlahan labors
        foreach ($templates as $workName => $subWorkTemplates) {
            $work = Work::where('name', $workName)->first();
            if (!$work) continue;

            foreach ($subWorkTemplates as $subWorkName => $details) {
                $subWork = SubWork::where('name', $subWorkName)->where('work_id', $work->id)->first();
                if (!$subWork) continue;

                // Proses Materials (Tidak berubah)
                foreach ($details['materials'] as $materialName => $quantity) {
                    if ($quantity > 0) { // Hanya proses jika kuantitas lebih dari 0
                        $material = Material::where('name', $materialName)->first();
                        if ($material) {
                            SubWorkMaterial::create([
                                'sub_work_id' => $subWork->id,
                                'material_id' => $material->id,
                                'quantity' => $quantity,
                            ]);
                        }
                    }
                }

                // Tahap 1: Agregasi (penjumlahan) kuantitas untuk setiap jenis tenaga kerja
                $aggregatedLabors = [];
                foreach ($details['labors'] as $laborEntry) {
                    if ($laborEntry['quantity'] > 0) {
                        $laborName = $laborEntry['name'];
                        $quantity = $laborEntry['quantity'];

                        if (!isset($aggregatedLabors[$laborName])) {
                            $aggregatedLabors[$laborName] = 0;
                        }
                        $aggregatedLabors[$laborName] += $quantity;
                    }
                }

                // Tahap 2: Simpan hasil agregasi ke database
                foreach ($aggregatedLabors as $laborName => $totalQuantity) {
                    $laborType = LaborType::where('name', $laborName)->first();
                    if ($laborType) {
                        SubWorkLabor::create([
                            'sub_work_id' => $subWork->id,
                            'labor_type_id' => $laborType->id,
                            'quantity' => $totalQuantity,
                        ]);
                    }
                }
            }
        }
    }
}
