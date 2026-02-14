<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterMaterialPartTwoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data JSON Part 2
        $newMaterials = [
            ['name' => 'Cerocok kayu Bakau Ø 3 "" panjang 4-5 mter', 'unit' => 'Btg', 'price' => 26058, 'category' => 'Non MDU'],
            ['name' => 'Cerocok Ø 6"" panjang 2-3 mter', 'unit' => 'Btg', 'price' => 36004, 'category' => 'Non MDU'],
            ['name' => 'Clamp Beugel 8""', 'unit' => 'Bh', 'price' => 70019, 'category' => 'Non MDU'],
            ['name' => 'Clamp Beugel u/ Tiang beton', 'unit' => 'Set', 'price' => 56890, 'category' => 'Non MDU'],
            ['name' => 'Clamp Cable Bolt & Nut M16x50 + Washer Galvanis', 'unit' => 'Mtr', 'price' => 12929, 'category' => 'Non MDU'],
            ['name' => 'Compr. Joint/Insulated Non Tension Joint for 50 mm2', 'unit' => 'Bh', 'price' => 30633, 'category' => 'Non MDU'],
            ['name' => 'Compr. Joint/Insulated Non Tension Joint for 70 mm2', 'unit' => 'Bh', 'price' => 32025, 'category' => 'Non MDU'],
            ['name' => 'Compr. Joint/Insulated Tension Joint for 35 mm2', 'unit' => 'Bh', 'price' => 58481, 'category' => 'Non MDU'],
            ['name' => 'Compr. Joint/Insulated Tension Joint for 50 mm2', 'unit' => 'Bh', 'price' => 58481, 'category' => 'Non MDU'],
            ['name' => 'Compresion Joint Sleeve 95 mm', 'unit' => 'Bh', 'price' => 59476, 'category' => 'Non MDU'],
            ['name' => 'Compretion Joint CU-AL 70-50 + Heat Shrink', 'unit' => 'Bh', 'price' => 41573, 'category' => 'Non MDU'],
            ['name' => 'Compretion Joint CU-AL 70-70 + Heat Shrink', 'unit' => 'Bh', 'price' => 63454, 'category' => 'Non MDU'],
            ['name' => 'Conection Clamp For Neutral + Bolt & Nut M 12x30mm', 'unit' => 'Bh', 'price' => 89314, 'category' => 'Non MDU'],
            ['name' => 'Connector AL 35 - 70 / 70 - 150 - 240 mm²', 'unit' => 'Bh', 'price' => 30832, 'category' => 'Non MDU'],
            ['name' => 'Connector CU/AL 35 - 70 / 150 - 240 mm²', 'unit' => 'Bh', 'price' => 31031, 'category' => 'Non MDU'],
            ['name' => 'Connector CU/AL 35 - 70 / 70 - 150 - 240 mm²', 'unit' => 'Bh', 'price' => 31031, 'category' => 'Non MDU'],
            ['name' => 'Connector CU/AL 50/150', 'unit' => 'Set', 'price' => 39186, 'category' => 'Non MDU'],
            ['name' => 'Cor Beton 1:2:3 uk.50x50x350cm', 'unit' => 'M3', 'price' => 815563, 'category' => 'Non MDU'],
            ['name' => 'Cor Beton 1:3:5 Lantai Kerja Pondasi', 'unit' => 'm3', 'price' => 1199475, 'category' => 'Non MDU'],
            ['name' => 'Cor Beton Pondasi 1: 2:3 + Bekisting', 'unit' => 'm3', 'price' => 1454036, 'category' => 'Non MDU'],
            ['name' => 'Cor beton 1 : 2 : 3 + bekisting', 'unit' => 'M3', 'price' => 1199475, 'category' => 'Non MDU'],
            ['name' => 'Cor lantai tb=15cm Trap turap', 'unit' => 'M3', 'price' => 853109, 'category' => 'Non MDU'],
            ['name' => 'Cousen/Thimble 3/4', 'unit' => 'Set', 'price' => 45353, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm Clevis', 'unit' => 'Bh', 'price' => 43364, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm NP 100-2500 type tarik', 'unit' => 'Bh', 'price' => 743953, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm NP 80-750 type Tumpu', 'unit' => 'Bh', 'price' => 131285, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm NP 80-750 type tarik', 'unit' => 'Bh', 'price' => 131285, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 100x50x5x1000 mm (Hot dip galvanis)', 'unit' => 'Bh', 'price' => 296387, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 100x50x5x2000 mm (Hot dip galvanis)', 'unit' => 'Btg', 'price' => 527941, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 100x50x5x2400 mm (Hot dip galvanis)', 'unit' => 'Bh', 'price' => 648390, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 100x50x5x2500 mm (Hot dip galvanis)', 'unit' => 'Bh', 'price' => 648390, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 100x50x5x3000 mm (Hot dip galvanis)', 'unit' => 'Btg', 'price' => 842943, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 100x50x5x500 mm (Hot dip galvanis)', 'unit' => 'Bh', 'price' => 68925, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 100x50x5x800 mm (Hot dip galvanis)', 'unit' => 'Bh', 'price' => 82849, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 50x35x5x2000 mm (Hot dip galvanis)', 'unit' => 'Btg', 'price' => 80064, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm UNP 50x35x5x500 mm (Hot dip galvanis)', 'unit' => 'Btg', 'price' => 19494, 'category' => 'Non MDU'],
            ['name' => 'Cross Arm levis + Bolt & Nut M 16x110mm', 'unit' => 'Set', 'price' => 51519, 'category' => 'Non MDU'],
            ['name' => 'Cupper Conductor 35 mm²', 'unit' => 'Kg', 'price' => 40181, 'category' => 'Non MDU'],
            ['name' => 'Cupper Conductor 50 mm²', 'unit' => 'Mtr', 'price' => 57487, 'category' => 'Non MDU'],
            ['name' => 'Curent Transformer (CT) Outdoor', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Dead End assembly (komplit Plastic Strap)', 'unit' => 'Set', 'price' => 127307, 'category' => 'Non MDU'],
            ['name' => 'Disconeting Switch Single Pole 24 KV-630 A', 'unit' => 'Unit', 'price' => 4519416, 'category' => 'Non MDU'],
            ['name' => 'Dolken Kayu Ø 8-10 / 400 cm', 'unit' => 'Btg', 'price' => 14123, 'category' => 'Non MDU'],
            ['name' => 'Dolken kayu galam Ø 8 - 10/4 m', 'unit' => 'Btg', 'price' => 14123, 'category' => 'Non MDU'],
            ['name' => 'Double Arm Band', 'unit' => 'Set', 'price' => 63852, 'category' => 'Non MDU'],
            ['name' => 'Double Arm Bolt & Nut M 16x250 mm + Washer Galvanis', 'unit' => 'Bh', 'price' => 24200, 'category' => 'Non MDU'],
            ['name' => 'Double Arm Bolt & Nut M15x350 mm + Washer Galvanis', 'unit' => 'Bh', 'price' => 25063, 'category' => 'Non MDU'],
            ['name' => 'Double Beugel komplit bolt Galvanis', 'unit' => 'Set', 'price' => 63852, 'category' => 'Non MDU'],
            ['name' => 'Double Clamp 10x3""', 'unit' => 'Bh', 'price' => 82352, 'category' => 'Non MDU'],
            ['name' => 'Double Clamp 12x3""', 'unit' => 'Bh', 'price' => 92297, 'category' => 'Non MDU'],
            ['name' => 'Double Clamp 6x3""', 'unit' => 'Bh', 'price' => 55100, 'category' => 'Non MDU'],
            ['name' => 'Double Clamp 7x3""', 'unit' => 'Bh', 'price' => 60471, 'category' => 'Non MDU'],
            ['name' => 'Double Clamp 8x3""', 'unit' => 'Bh', 'price' => 69024, 'category' => 'Non MDU'],
            ['name' => 'Double Clamp 9x3""', 'unit' => 'Bh', 'price' => 75389, 'category' => 'Non MDU'],
            ['name' => 'Double Guy wire Band', 'unit' => 'Bh', 'price' => 13327, 'category' => 'Non MDU'],
            ['name' => 'Double Ties 150 mm', 'unit' => 'Bh', 'price' => 163221, 'category' => 'Non MDU'],
            ['name' => 'Double Ties 240 mm', 'unit' => 'Bh', 'price' => 181015, 'category' => 'Non MDU'],
            ['name' => 'Double Ties 70 mm', 'unit' => 'Bh', 'price' => 53608, 'category' => 'Non MDU'],
            ['name' => 'Double arm Bolt & Nut M14x300 mm + Washer Galvanis', 'unit' => 'Bh', 'price' => 27063, 'category' => 'Non MDU'],
            ['name' => 'Double arm Bolt & Nut M14x400 mm + Washer Galvanis', 'unit' => 'Bh', 'price' => 27649, 'category' => 'Non MDU'],
            ['name' => 'Double arm Bolt & Nut M16x300 mm + Washer Galvanis', 'unit' => 'Bh', 'price' => 25063, 'category' => 'Non MDU'],
            ['name' => 'Double arm Bolt & Nut M16x350 mm + Washer Galvanis', 'unit' => 'Bh', 'price' => 25063, 'category' => 'Non MDU'],
            ['name' => 'Dudukan CT & PT Outdoor', 'unit' => 'Set', 'price' => 674332, 'category' => 'Non MDU'],
            ['name' => 'Dudukan Jointing (MVTIC)', 'unit' => 'Bh', 'price' => 300366, 'category' => 'Non MDU'],
            ['name' => 'Elbow PVC 1/2 inch', 'unit' => 'Bh', 'price' => 3968, 'category' => 'Non MDU'],
            ['name' => 'Elbow PVC 3""', 'unit' => 'Bh', 'price' => 14719, 'category' => 'Non MDU'],
            ['name' => 'End Cap 70 mm Heatshrink', 'unit' => 'Bh', 'price' => 1979, 'category' => 'Non MDU'],
            ['name' => 'Eye bolt &nut M16 x 300 + washer', 'unit' => 'Set', 'price' => 76384, 'category' => 'Non MDU'],
            ['name' => 'F-neck plastik top ties 150 mm', 'unit' => 'Bh', 'price' => 85335, 'category' => 'Non MDU'],
            ['name' => 'F-neck plastik top ties 240 mm', 'unit' => 'Bh', 'price' => 92000, 'category' => 'Non MDU'],
            ['name' => 'F-neck plastik top ties 70 mm', 'unit' => 'Bh', 'price' => 27083, 'category' => 'Non MDU'],
            ['name' => 'Finishing', 'unit' => 'Ls', 'price' => 296387, 'category' => 'Non MDU'],
            ['name' => 'Finnec Klem + Pengelasan', 'unit' => 'Set', 'price' => 5151, 'category' => 'Non MDU'],
            ['name' => 'Flans u/ Pasangan Pipa Ke Panel ( Galvanise)', 'unit' => 'Set', 'price' => 159134, 'category' => 'Non MDU'],
            ['name' => 'Fuse Cut Out 20 KV, 100 A lengkap fuse link', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Fuse Saver 20 kV 100 A', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Galian Struktur dengan kedalaman 0 -0.5 meter', 'unit' => 'M3', 'price' => 70557, 'category' => 'Non MDU'],
            ['name' => 'Galian Tanah Biasa Max Kedalaman 1 m\'', 'unit' => 'M3', 'price' => 89314, 'category' => 'Non MDU'],
            ['name' => 'Galian Tanah Pondasi', 'unit' => 'm3', 'price' => 147199, 'category' => 'Non MDU'],
            ['name' => 'Galian tanah 100x100x15cm', 'unit' => 'M3', 'price' => 79965, 'category' => 'Non MDU'],
            ['name' => 'Galv, Steel Wire 70mm', 'unit' => 'Mtr', 'price' => 39987, 'category' => 'Non MDU'],
            ['name' => 'Galvanized Steel Wire 40mm', 'unit' => 'Mtr', 'price' => 23671, 'category' => 'Non MDU'],
            ['name' => 'Gorong-gorong Diameter 0,6 Meter', 'unit' => 'Bh', 'price' => 86330, 'category' => 'Non MDU'],
        ];

        // Group materials by category untuk generate SKU
        $categoryCounters = [];

        foreach ($newMaterials as &$materialData) {
            $category = $materialData['category'];
            $name = $materialData['name'];

            // Inisialisasi counter untuk kategori jika belum ada
            if (!isset($categoryCounters[$category])) {
                // Cek counter terakhir dari database untuk kategori ini
                $lastMaterial = Material::where('category', $category)
                    ->orderBy('id', 'desc')
                    ->first();

                if ($lastMaterial && preg_match('/-(\d+)$/', $lastMaterial->sku, $matches)) {
                    $categoryCounters[$category] = (int)$matches[1] + 1;
                } else {
                    $categoryCounters[$category] = 1;
                }
            } else {
                $categoryCounters[$category]++;
            }

            // Generate kode kategori
            $categoryCode = $this->generateCategoryCode($category);

            // Generate kode nama (ambil 2-3 karakter pertama dari setiap kata)
            $nameCode = $this->generateNameCode($name);

            // Format SKU: CATEGORY-NAMECODE-INCREMENT
            $sku = $categoryCode . '-' . $nameCode . '-' . str_pad($categoryCounters[$category], 2, '0', STR_PAD_LEFT);

            $materialData['sku'] = $sku;
        }

        // Insert data ke database
        foreach ($newMaterials as $materialData) {
            // Cek apakah material sudah ada berdasarkan SKU atau nama
            $existingMaterial = Material::where('sku', $materialData['sku'])
                ->orWhere('name', $materialData['name'])
                ->first();

            if (!$existingMaterial) {
                Material::create(array_merge($materialData, [
                    'is_dpt' => false,
                    'supplier_id' => null,
                ]));
                $this->command->info("Material {$materialData['name']} dengan SKU {$materialData['sku']} berhasil ditambahkan.");
            } else {
                $this->command->warn("Material {$materialData['name']} sudah ada, dilewati.");
            }
        }

        $this->command->info('MasterMaterialPartTwoSeeder berhasil dijalankan! Total materials diproses: ' . count($newMaterials));
    }

    /**
     * Generate category code from category name
     */
    private function generateCategoryCode(string $category): string
    {
        $mapping = [
            'MDU' => 'MDU',
            'Non MDU' => 'NMDU',
            'Pekerjaan Cat' => 'CAT',
            'Pekerjaan Manchet' => 'MAN'
        ];

        if (isset($mapping[$category])) {
            return $mapping[$category];
        }

        // Jika kategori tidak ada di mapping, buat kode dari inisial
        $words = preg_split('/\s+/', $category);
        $code = '';
        foreach ($words as $word) {
            $code .= strtoupper(substr($word, 0, 1));
        }

        return $code ?: 'GEN';
    }

    /**
     * Generate name code from material name
     */
    private function generateNameCode(string $name): string
    {
        // Hilangkan karakter khusus dan ubah ke uppercase
        $cleanedName = preg_replace('/[^a-zA-Z0-9\s]/', '', $name);
        $words = preg_split('/\s+/', $cleanedName);

        $code = '';
        foreach ($words as $word) {
            if (strlen($word) > 0) {
                // Ambil 2-3 karakter pertama tergantung panjang kata
                $length = min(3, max(2, strlen($word)));
                $code .= strtoupper(substr($word, 0, $length));
            }
        }

        // Batasi panjang maksimal code nama
        return substr($code, 0, 8) ?: 'ITM';
    }
}
