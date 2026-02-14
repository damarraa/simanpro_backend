<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materials = [
            // Kategori MDU
            ['sku' => 'MDU-TB-9M200', 'name' => 'Tiang Besi 9 Meter - 200 daN', 'category' => 'MDU', 'unit' => 'Btg', 'price' => 0],
            ['sku' => 'MDU-TB-9M350', 'name' => 'Tiang Besi 9 Meter - 350 daN', 'category' => 'MDU', 'unit' => 'Btg', 'price' => 0],
            ['sku' => 'MDU-TB-11M200', 'name' => 'Tiang Besi 11 Meter - 200 daN', 'category' => 'MDU', 'unit' => 'Btg', 'price' => 0],
            ['sku' => 'MDU-TB-12M200', 'name' => 'Tiang Besi 12 Meter - 200 daN', 'category' => 'MDU', 'unit' => 'Btg', 'price' => 0],
            ['sku' => 'MDU-TB-12M350', 'name' => 'Tiang Besi 12 Meter - 350 daN', 'category' => 'MDU', 'unit' => 'Btg', 'price' => 0],
            ['sku' => 'MDU-TB-13M200', 'name' => 'Tiang Besi 13 Meter - 200 daN', 'category' => 'MDU', 'unit' => 'Btg', 'price' => 0],
            ['sku' => 'MDU-TB-13M350', 'name' => 'Tiang Besi 13 Meter - 350 daN', 'category' => 'MDU', 'unit' => 'Btg', 'price' => 0],
            ['sku' => 'MDU-TB-14M350', 'name' => 'Tiang Besi 14 Meter - 350 daN', 'category' => 'MDU', 'unit' => 'Btg', 'price' => 0],
            
            // Kategori Non MDU
            ['sku' => 'NMDU-CT-01', 'name' => 'Cat u/ Tiang', 'category' => 'Non MDU', 'unit' => 'Ls', 'price' => 128280],
            ['sku' => 'NMDU-TKG-01', 'name' => 'Tier + Karung Goni', 'category' => 'Non MDU', 'unit' => 'Ls', 'price' => 6574],
            ['sku' => 'NMDU-BM-123BB6', 'name' => 'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter', 'category' => 'Non MDU', 'unit' => 'Ls', 'price' => 173058],

            // Kategori Pekerjaan Cat
            ['sku' => 'CAT-CM-01', 'name' => 'Cat Minyak', 'category' => 'Pekerjaan Cat', 'unit' => 'Kg', 'price' => 45000],
            ['sku' => 'CAT-KW-01', 'name' => 'Kwas', 'category' => 'Pekerjaan Cat', 'unit' => 'Bh', 'price' => 14719],
            ['sku' => 'CAT-PE-01', 'name' => 'Pengencer', 'category' => 'Pekerjaan Cat', 'unit' => 'L', 'price' => 21284],

            // Kategori Pekerjaan Manchet
            ['sku' => 'MAN-BTN-123', 'name' => 'Beton 1:2:3', 'category' => 'Pekerjaan Manchet', 'unit' => 'M3', 'price' => 1206020],
            ['sku' => 'MAN-SP-BJLS05', 'name' => 'Seng Plat BJLS Galvalum tb 0,5 mm', 'category' => 'Pekerjaan Manchet', 'unit' => 'M2', 'price' => 103437],
            ['sku' => 'MAN-KP-01', 'name' => 'Kawat Pengikat', 'category' => 'Pekerjaan Manchet', 'unit' => 'Kg', 'price' => 21284],
            ['sku' => 'MAN-BSI-66M6M', 'name' => 'Besi Ø 6 mm² Panjang 6 Meter', 'category' => 'Pekerjaan Manchet', 'unit' => 'Kg', 'price' => 9449],
        ];

        foreach ($materials as $materialData) {
            // Kita akan tambahkan logic SKU di sini nanti
            Material::create(array_merge($materialData, [
                'is_dpt' => false,
                'supplier_id' => null,
            ]));
        }
    }
}
