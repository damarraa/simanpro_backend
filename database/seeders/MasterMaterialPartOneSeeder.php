<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;

class MasterMaterialPartOneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data JSON Part 1
        $newMaterials = [
            ['name' => 'Adukan Betton 1:2:3 siap pakai', 'unit' => 'm3', 'price' => 1199475, 'category' => 'Non MDU'],
            ['name' => 'Air', 'unit' => 'Ltr', 'price' => 387, 'category' => 'Non MDU'],
            ['name' => 'Air Terminal Splitzen', 'unit' => 'Bh', 'price' => 144116, 'category' => 'Non MDU'],
            ['name' => 'All bending Wire 3.2 mm', 'unit' => 'Mtr', 'price' => 7500, 'category' => 'Non MDU'],
            ['name' => 'Aluminium Tape', 'unit' => 'Mtr', 'price' => 1213, 'category' => 'Non MDU'],
            ['name' => 'Alumunium profil natural 4""', 'unit' => 'm\'', 'price' => 117361, 'category' => 'Non MDU'],
            ['name' => 'Alumunium profil warna 4""', 'unit' => 'm\'', 'price' => 125318, 'category' => 'Non MDU'],
            ['name' => 'Alumunium strip 6 mm', 'unit' => 'm2', 'price' => 1103, 'category' => 'Non MDU'],
            ['name' => 'Anchor rod 3/4""x2400mm', 'unit' => 'Set', 'price' => 235000, 'category' => 'Non MDU'],
            ['name' => 'Anchor rod 5/8""x2400mm', 'unit' => 'Set', 'price' => 194939, 'category' => 'Non MDU'],
            ['name' => 'Animal Guard PVC', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Animal Guard Rubber', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Arm Brace Besi L 50.50.50 x 900 mm (Galvanis)', 'unit' => 'Set', 'price' => 66500, 'category' => 'Non MDU'],
            ['name' => 'Arm Tie type 750 pipe 3/4', 'unit' => 'Bh', 'price' => 64449, 'category' => 'Non MDU'],
            ['name' => 'Arrester Chamber 20 KV, 10 KA Lengkap', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Aspal', 'unit' => 'Kg', 'price' => 10144, 'category' => 'Non MDU'],
            ['name' => 'BRC lengkap dengan tiang', 'unit' => 'Lbr', 'price' => 545035, 'category' => 'Non MDU'],
            ['name' => 'Baja Strip (0,2x2) cm', 'unit' => 'Kg', 'price' => 11139, 'category' => 'Non MDU'],
            ['name' => 'Baja pelat', 'unit' => 'Kg', 'price' => 10144, 'category' => 'Non MDU'],
            ['name' => 'Balok kayu borneo/ kayu klas I', 'unit' => 'M3', 'price' => 6562304, 'category' => 'Non MDU'],
            ['name' => 'Bambu Ø 6 - 10 (600) cm', 'unit' => 'Btg', 'price' => 13725, 'category' => 'Non MDU'],
            ['name' => 'Bambu Ø 7 -10 (400) cm', 'unit' => 'Btg', 'price' => 15714, 'category' => 'Non MDU'],
            ['name' => 'Band For Arm Brace (Galvanized)', 'unit' => 'Bh', 'price' => 49933, 'category' => 'Non MDU'],
            ['name' => 'Band For Top and Side Bracket (Galvanized)', 'unit' => 'Bh', 'price' => 48933, 'category' => 'Non MDU'],
            ['name' => 'Band Pole Brace 3-4 ""', 'unit' => 'Set', 'price' => 33418, 'category' => 'Non MDU'],
            ['name' => 'Band Pole Brace 5-6""', 'unit' => 'Set', 'price' => 46148, 'category' => 'Non MDU'],
            ['name' => 'Band Pole Brace 7-8""', 'unit' => 'Set', 'price' => 68500, 'category' => 'Non MDU'],
            ['name' => 'Bata Merah', 'unit' => 'Bh', 'price' => 1064, 'category' => 'Non MDU'],
            ['name' => 'Batacote', 'unit' => 'Kg', 'price' => 2834, 'category' => 'Non MDU'],
            ['name' => 'Batu Bata Jumbo', 'unit' => 'Bh', 'price' => 1064, 'category' => 'Non MDU'],
            ['name' => 'Batu Belah 15/20', 'unit' => 'M3', 'price' => 379933, 'category' => 'Non MDU'],
            ['name' => 'Batu Pecah 5/7', 'unit' => 'M3', 'price' => 419716, 'category' => 'Non MDU'],
            ['name' => 'Baut', 'unit' => 'Bh', 'price' => 5569, 'category' => 'Non MDU'],
            ['name' => 'Baut Tembok 12 mm-2"" / Phiser 12 mm', 'unit' => 'Bh', 'price' => 3471, 'category' => 'Non MDU'],
            ['name' => 'Bekisting', 'unit' => 'M2', 'price' => 84540, 'category' => 'Non MDU'],
            ['name' => 'Besi Beton 10 mm', 'unit' => 'Btg', 'price' => 82352, 'category' => 'Non MDU'],
            ['name' => 'Besi Profil Canal \'\'C\'\'/UNP', 'unit' => 'Kg', 'price' => 22477, 'category' => 'Non MDU'],
            ['name' => 'Besi Profil WF', 'unit' => 'Kg', 'price' => 12531, 'category' => 'Non MDU'],
            ['name' => 'Besi Siku Galvanis 600x60x60x5 HDG', 'unit' => 'Bh', 'price' => 41971, 'category' => 'Non MDU'],
            ['name' => 'Besi Strip', 'unit' => 'Kg', 'price' => 14918, 'category' => 'Non MDU'],
            ['name' => 'Besi beton', 'unit' => 'Kg', 'price' => 7550, 'category' => 'Non MDU'],
            ['name' => 'Besi beton (polos)', 'unit' => 'Kg', 'price' => 7499, 'category' => 'Non MDU'],
            ['name' => 'Besi beton Ø 10 mm panjang 0,4 mtr 8 buah', 'unit' => 'Kg', 'price' => 16709, 'category' => 'Non MDU'],
            ['name' => 'Besi pelat (1,2 x 3) mm', 'unit' => 'Kg', 'price' => 14123, 'category' => 'Non MDU'],
            ['name' => 'Besi siku L 30.30.3', 'unit' => 'Kg', 'price' => 8105, 'category' => 'Non MDU'],
            ['name' => 'Besi siku L 50.50.5', 'unit' => 'Kg', 'price' => 8424, 'category' => 'Non MDU'],
            ['name' => 'Besi strip 1,5"" x 6 mm x 15 cm di modif & dilast', 'unit' => 'Set', 'price' => 27052, 'category' => 'Non MDU'],
            ['name' => 'Besi Ø 12 mm', 'unit' => 'KG', 'price' => 7499, 'category' => 'Non MDU'],
            ['name' => 'Besi Ø 8 mm', 'unit' => 'Kg', 'price' => 7499, 'category' => 'Non MDU'],
            ['name' => 'Beton 1:2:3 lantai Pondasi 100x100x30cm', 'unit' => 'M3', 'price' => 815563, 'category' => 'Non MDU'],
            ['name' => 'Beton Blok untuk Trek', 'unit' => 'Set', 'price' => 83402, 'category' => 'Non MDU'],
            ['name' => 'Beton K-175', 'unit' => 'M3', 'price' => 1199475, 'category' => 'Non MDU'],
            ['name' => 'Beton Manset', 'unit' => 'Ls', 'price' => 173058, 'category' => 'Non MDU'],
            ['name' => 'Bochten 3 "" Galvanis', 'unit' => 'Bh', 'price' => 226766, 'category' => 'Non MDU'],
            ['name' => 'Bolt & Nut M12x25 + Washer Galvanis', 'unit' => 'Bh', 'price' => 18698, 'category' => 'Non MDU'],
            ['name' => 'Bolt & Nut M13x40', 'unit' => 'Bh', 'price' => 3689, 'category' => 'Non MDU'],
            ['name' => 'Bolt & Nut M14x50 + Washer Galvanis', 'unit' => 'Bh', 'price' => 18698, 'category' => 'Non MDU'],
            ['name' => 'Bolt & Nut M16x100 + Washer Galvanis', 'unit' => 'Bh', 'price' => 18897, 'category' => 'Non MDU'],
            ['name' => 'Bolt & Nut M16x300 + Washer Galvanis', 'unit' => 'Bh', 'price' => 19000, 'category' => 'Non MDU'],
            ['name' => 'Bolt & Nut M16x400 + Washer Galvanis', 'unit' => 'Set', 'price' => 25000, 'category' => 'Non MDU'],
            ['name' => 'Bolt & Nut M16x50 + Washer Galvanis', 'unit' => 'Bh', 'price' => 13042, 'category' => 'Non MDU'],
            ['name' => 'Bolt & Nut M16x70 + Washer Galvanis', 'unit' => 'Bh', 'price' => 9926, 'category' => 'Non MDU'],
            ['name' => 'Box Culvert K 250 100x100x100 tebal 23 cm', 'unit' => 'Set', 'price' => 196332, 'category' => 'Non MDU'],
            ['name' => 'Bundle end protection for Twisted Cable Lengkap Pipa PVC', 'unit' => 'Bh', 'price' => 84540, 'category' => 'Non MDU'],
            ['name' => 'CCO 150 mm', 'unit' => 'Bh', 'price' => 9329, 'category' => 'Non MDU'],
            ['name' => 'CCO 240 mm', 'unit' => 'Bh', 'price' => 11766, 'category' => 'Non MDU'],
            ['name' => 'CCO 6-16 mm', 'unit' => 'Bh', 'price' => 7847, 'category' => 'Non MDU'],
            ['name' => 'CCO 70 mm', 'unit' => 'Bh', 'price' => 17305, 'category' => 'Non MDU'],
            ['name' => 'CUB;AIS-CBOG+MET 24KV;630A', 'unit' => 'Cell', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'CUB;AIS-LBS 24 KV;630', 'unit' => 'Cell', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'CUB;MTLCLAD;20 KV;630A;25KA', 'unit' => 'Cell', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Cable Ties', 'unit' => 'Pcs', 'price' => 984, 'category' => 'Non MDU'],
            ['name' => 'Cat Dasar', 'unit' => 'Kg', 'price' => 38192, 'category' => 'Non MDU'],
            ['name' => 'Cat Tembok vinilex', 'unit' => 'Kg', 'price' => 38192, 'category' => 'Non MDU'],
            ['name' => 'Cat minyak warna hitam', 'unit' => 'Ltr', 'price' => 45000, 'category' => 'Non MDU'],
            ['name' => 'Cat minyak warna kuning', 'unit' => 'Ltr', 'price' => 45000, 'category' => 'Non MDU'],
            ['name' => 'Center Bracket', 'unit' => 'Bh', 'price' => 119350, 'category' => 'Non MDU'],
            ['name' => 'Cerocok Bakau Ø 8-10 cm Pj 4 Meter', 'unit' => 'Btg', 'price' => 16510, 'category' => 'Non MDU'],
        ];

        // Group materials by category untuk generate SKU
        $categoryCounters = [];

        foreach ($newMaterials as &$materialData) {
            $category = $materialData['category'];
            $name = $materialData['name'];

            // Inisialisasi counter untuk kategori jika belum ada
            if (!isset($categoryCounters[$category])) {
                $categoryCounters[$category] = 1;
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

        foreach ($newMaterials as $materialData) {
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

        $this->command->info('MasterMaterialPartOneSeeder berhasil dijalankan!');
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
