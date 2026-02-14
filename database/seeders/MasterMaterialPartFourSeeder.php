<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterMaterialPartFourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data JSON Part 4
        $newMaterials = [
            ['name' => 'Kayu terentang/ kayu klas III', 'unit' => 'M3', 'price' => 1913591, 'category' => 'Non MDU'],
            ['name' => 'Kebutuhan Besi UNP 85 x 45 x 5 x 2800 mm', 'unit' => 'Btg', 'price' => 393857, 'category' => 'Non MDU'],
            ['name' => 'Kerikil', 'unit' => 'M3', 'price' => 260582, 'category' => 'Non MDU'],
            ['name' => 'Klem Beugel 7-8"" (Hot dip galvanis)', 'unit' => 'Bh', 'price' => 6176, 'category' => 'Non MDU'],
            ['name' => 'Klem Beugle 11-12""', 'unit' => 'Bh', 'price' => 66836, 'category' => 'Non MDU'],
            ['name' => 'Klem Pipa 1/2 + Paku Beton', 'unit' => 'Pcs', 'price' => 487, 'category' => 'Non MDU'],
            ['name' => 'Klem beugle pada Crossarm UNP 10', 'unit' => 'Bh', 'price' => 70019, 'category' => 'Non MDU'],
            ['name' => 'Klem beugle pada tiang', 'unit' => 'Bh', 'price' => 24665, 'category' => 'Non MDU'],
            ['name' => 'Klem kabel + Botl & Nut M16 x50 x 50 HDG', 'unit' => 'Mtr', 'price' => 26655, 'category' => 'Non MDU'],
            ['name' => 'Klemp/Band Pole 10""', 'unit' => 'Bh', 'price' => 131285, 'category' => 'Non MDU'],
            ['name' => 'Kolom Beton Pracetak', 'unit' => 'Btg', 'price' => 208863, 'category' => 'Non MDU'],
            ['name' => 'Koral Beton 2/3', 'unit' => 'M3', 'price' => 216820, 'category' => 'Non MDU'],
            ['name' => 'Koral Beton2/3', 'unit' => 'M3', 'price' => 216820, 'category' => 'Non MDU'],
            ['name' => 'Kuas', 'unit' => 'Bh', 'price' => 41176, 'category' => 'Non MDU'],
            ['name' => 'Kubikel LBS/PT/B1 (3 Cell)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kubikel PGDB/PGDT (1 Cell)', 'unit' => 'Cell', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kunci Tanam', 'unit' => 'Bh', 'price' => 11338, 'category' => 'Non MDU'],
            ['name' => 'Kwas', 'unit' => 'Bh', 'price' => 14719, 'category' => 'Non MDU'],
            ['name' => 'LBS Motorized, Recloser, Sectionalizer', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'LBS Three Ways + ACC', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'LLC', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'LS Board 2 Jurusan', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'LS Board 4 Jurusan', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'LVTC 3x35+1x25 mm2', 'unit' => 'Kms', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'LVTC 3x50+1x35 mm2', 'unit' => 'Kms', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'LVTC 3x70+1x70 mm2', 'unit' => 'Kms', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Lampu 5 Watt', 'unit' => 'Bh', 'price' => 17504, 'category' => 'Non MDU'],
            ['name' => 'Large Angle Assembly (komplit+Plastic Strap)', 'unit' => 'Set', 'price' => 153166, 'category' => 'Non MDU'],
            ['name' => 'Lightning Arrester 20 KV, 10 KA Lengkap', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Lightning Arrester 20 kV 10 kA', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Lightning Arrester 20 kV 10 kA Lengkap dengan kedudukan', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Ligtning Arrester + Mounting Bracket', 'unit' => 'set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Line Tap Connector AL-Cu 150/240-35', 'unit' => 'Bh', 'price' => 16311, 'category' => 'Non MDU'],
            ['name' => 'Link', 'unit' => 'Bh', 'price' => 4167, 'category' => 'Non MDU'],
            ['name' => 'Meni Besi', 'unit' => 'Kg', 'price' => 32622, 'category' => 'Non MDU'],
            ['name' => 'Minyak bekisting', 'unit' => 'Ltr', 'price' => 9945, 'category' => 'Non MDU'],
            ['name' => 'Minyak pelumas', 'unit' => 'Liter', 'price' => 25660, 'category' => 'Non MDU'],
            ['name' => 'NYAF 16 mm (Jumper Arrester)', 'unit' => 'Mtr', 'price' => 1979, 'category' => 'Non MDU'],
            ['name' => 'NYAF 35mm MV Insulated Conduktor', 'unit' => 'Mtr', 'price' => 1979, 'category' => 'Non MDU'],
            ['name' => 'Ornament Cable Band For Neutral', 'unit' => 'Set', 'price' => 19687, 'category' => 'Non MDU'],
            ['name' => 'Outdoor Termination 20 kV 3 x 150 - 240 mm 3 x 150 - 240 mm', 'unit' => 'Set', 'price' => 7292333, 'category' => 'Non MDU'],
            ['name' => 'PIPA PVC ∅14""', 'unit' => 'Mtr', 'price' => 1788272, 'category' => 'Non MDU'],
            ['name' => 'PMCB', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'PTS/LBS Manual', 'unit' => 'Unit', 'price' => 27500000, 'category' => 'Non MDU'],
            ['name' => 'Paku', 'unit' => 'Kg', 'price' => 23671, 'category' => 'Non MDU'],
            ['name' => 'Paku 2 inchi', 'unit' => 'Kg', 'price' => 30671, 'category' => 'Non MDU'],
            ['name' => 'Paku 2""', 'unit' => 'Kg', 'price' => 23671, 'category' => 'Non MDU'],
            ['name' => 'Paku Biasa', 'unit' => 'Kg', 'price' => 16311, 'category' => 'Non MDU'],
            ['name' => 'Paku Biasa 2"" - 5""', 'unit' => 'kg', 'price' => 33617, 'category' => 'Non MDU'],
            ['name' => 'Panel Beton Pracetak', 'unit' => 'Lbr', 'price' => 135264, 'category' => 'Non MDU'],
            ['name' => 'Papan Bekisting', 'unit' => 'M2', 'price' => 58987, 'category' => 'Non MDU'],
            ['name' => 'Papan Bekisting lebar 15cm panjang 4 meter', 'unit' => 'Lbr', 'price' => 38987, 'category' => 'Non MDU'],
            ['name' => 'Papan Gelagar', 'unit' => 'Lbr', 'price' => 25645, 'category' => 'Non MDU'],
            ['name' => 'Papan Jati / Kulim 50x200x220 u. Dudukan Pengaman', 'unit' => 'Lbr', 'price' => 72605, 'category' => 'Non MDU'],
            ['name' => 'Papan Kayu Kamper bekisting', 'unit' => 'Lbr', 'price' => 38987, 'category' => 'Non MDU'],
            ['name' => 'Papan Kulim 50x200x220 u. Dudukan Pengaman', 'unit' => 'Lbr', 'price' => 72605, 'category' => 'Non MDU'],
            ['name' => 'Parallel Grove 150 mm', 'unit' => 'Bh', 'price' => 34611, 'category' => 'Non MDU'],
            ['name' => 'Parallel Grove 240 mm', 'unit' => 'Bh', 'price' => 54503, 'category' => 'Non MDU'],
            ['name' => 'Parallel Grove 70 mm', 'unit' => 'Bh', 'price' => 24665, 'category' => 'Non MDU'],
            ['name' => 'Pasang Pondasi batu Kali adk 1pc : 3 ps', 'unit' => 'M3', 'price' => 180199, 'category' => 'Non MDU'],
            ['name' => 'Pasir', 'unit' => 'M3', 'price' => 200026, 'category' => 'Non MDU'],
            ['name' => 'Pasir Beton', 'unit' => 'M3', 'price' => 179026, 'category' => 'Non MDU'],
            ['name' => 'Pasir Pasang', 'unit' => 'M³', 'price' => 151177, 'category' => 'Non MDU'],
            ['name' => 'Pasir Urug', 'unit' => 'M2', 'price' => 129296, 'category' => 'Non MDU'],
            ['name' => 'Pemadatan Tanah per 20 Cm', 'unit' => 'M3', 'price' => 35897, 'category' => 'Non MDU'],
            ['name' => 'Pemancangan Mini Pile', 'unit' => 'Mtr', 'price' => 60469, 'category' => 'Non MDU'],
            ['name' => 'Pembersihan 1 M2 Lapangan dan Peralatan', 'unit' => 'm2', 'price' => 35305, 'category' => 'Non MDU'],
            ['name' => 'Pembersihan lapangan', 'unit' => 'm2', 'price' => 17305, 'category' => 'Non MDU'],
            ['name' => 'Pengecoran Lantai Kerja', 'unit' => 'M2', 'price' => 17703, 'category' => 'Non MDU'],
            ['name' => 'Pengelasan', 'unit' => 'Cm', 'price' => 15595, 'category' => 'Non MDU'],
            ['name' => 'Pengencer', 'unit' => 'L', 'price' => 21284, 'category' => 'Non MDU'],
            ['name' => 'Penghalang Panjat', 'unit' => 'Set', 'price' => 84341, 'category' => 'Non MDU'],
            ['name' => 'Pengurugan tanah', 'unit' => 'm3', 'price' => 82062, 'category' => 'Non MDU'],
            ['name' => 'Perancah Kayu', 'unit' => 'm3', 'price' => 262571, 'category' => 'Non MDU'],
            ['name' => 'Pin Cover PVC', 'unit' => 'Bh', 'price' => 55100, 'category' => 'Non MDU'],
            ['name' => 'Pin Cover Rubber', 'unit' => 'Bh', 'price' => 194939, 'category' => 'Non MDU'],
            ['name' => 'Pin Insulator 20 kV', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Pin Insulator 20 kV komplit', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Pin Insulator 20 kV komplit (Short Shank / Kaki Pendek)', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Pin Insulator 20 kV lengkap', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Pintu Besi Baja', 'unit' => 'm2', 'price' => 688256, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 100 mm', 'unit' => 'Mtr', 'price' => 29648, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 125 mm', 'unit' => 'Mtr', 'price' => 37307, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 150 mm', 'unit' => 'Mtr', 'price' => 42340, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 200 mm', 'unit' => 'Mtr', 'price' => 54702, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 250 mm', 'unit' => 'Mtr', 'price' => 71113, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 300 mm', 'unit' => 'Mtr', 'price' => 91900, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 400 mm', 'unit' => 'Mtr', 'price' => 133473, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 450 mm', 'unit' => 'Mtr', 'price' => 146603, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 500 mm', 'unit' => 'Mtr', 'price' => 200210, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 600 mm', 'unit' => 'Mtr', 'price' => 217715, 'category' => 'Non MDU'],
            ['name' => 'Pipa GIP Ø 63 mm', 'unit' => 'Mtr', 'price' => 20896, 'category' => 'Non MDU'],
            ['name' => 'Pipa Galvanis', 'unit' => 'm\'', 'price' => 20896, 'category' => 'Non MDU'],
            ['name' => 'Pipa Galvanis 1,5 Inci 2 M u/ Druck', 'unit' => 'Btg', 'price' => 109404, 'category' => 'Non MDU'],
            ['name' => 'Pipa Galvanis 3/4"" @ 6 mtr', 'unit' => 'Btg', 'price' => 141231, 'category' => 'Non MDU'],
            ['name' => 'Pipa Galvanise 3""panjang 1,2 mtr 4 bh', 'unit' => 'Btg', 'price' => 596754, 'category' => 'Non MDU'],
            ['name' => 'Pipa Galvanized 3"" @ 1 mtr', 'unit' => 'Mtr', 'price' => 123329, 'category' => 'Non MDU'],
            ['name' => 'Pipa Galvanized 3"" @ 3 mtr', 'unit' => 'Btg', 'price' => 371976, 'category' => 'Non MDU'],
            ['name' => 'Pipa Galvanized 3"" @ 6 mtr', 'unit' => 'Btg', 'price' => 745942, 'category' => 'Non MDU'],
            ['name' => 'Pipa Galvanized 5"" @ 6 mtr', 'unit' => 'Btg', 'price' => 1456079, 'category' => 'Non MDU'],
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
        $addedCount = 0;
        $skippedCount = 0;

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
                $addedCount++;
                $this->command->info("Material {$materialData['name']} dengan SKU {$materialData['sku']} berhasil ditambahkan.");
            } else {
                $skippedCount++;
                $this->command->warn("Material {$materialData['name']} sudah ada, dilewati.");
            }
        }

        $this->command->info("MasterMaterialPartFourSeeder berhasil dijalankan!");
        $this->command->info("Total materials diproses: " . count($newMaterials));
        $this->command->info("Berhasil ditambahkan: {$addedCount}");
        $this->command->info("Dilewati (duplikat): {$skippedCount}");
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
