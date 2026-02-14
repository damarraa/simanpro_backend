<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterMaterialPartThreeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data JSON Part 3
        $newMaterials = [
            ['name' => 'Gorong-gorong Diameter 0,8 Meter', 'unit' => 'Bh', 'price' => 86330, 'category' => 'Non MDU'],
            ['name' => 'Gorong-gorong Diameter 1 Meter', 'unit' => 'Bh', 'price' => 296387, 'category' => 'Non MDU'],
            ['name' => 'Gorong-gorong diameter 15-20 Cm', 'unit' => 'Bh', 'price' => 69024, 'category' => 'Non MDU'],
            ['name' => 'Gorong-gorong diameter 30-100 Cm', 'unit' => 'Bh', 'price' => 103437, 'category' => 'Non MDU'],
            ['name' => 'Grounding Road 3/4- 1,5 u/ TR lengkap Clemp', 'unit' => 'Bh', 'price' => 202896, 'category' => 'Non MDU'],
            ['name' => 'Grounding Road 5/8- 2500 u/ TM lengkap Clemp', 'unit' => 'Bh', 'price' => 284452, 'category' => 'Non MDU'],
            ['name' => 'Grounding Tegangan Menengah (GTM)', 'unit' => 'Set', 'price' => 1249844, 'category' => 'Non MDU'],
            ['name' => 'Guy Insulator TM', 'unit' => 'Bh', 'price' => 94088, 'category' => 'Non MDU'],
            ['name' => 'Guy Insulator TR', 'unit' => 'Bh', 'price' => 65245, 'category' => 'Non MDU'],
            ['name' => 'Guy Wire 35 mm²', 'unit' => 'Mtr', 'price' => 6713, 'category' => 'Non MDU'],
            ['name' => 'Guy Wire Steel draad 40 mm2 u/ Treck JTM 150-240 mm2', 'unit' => 'Mtr', 'price' => 14000, 'category' => 'Non MDU'],
            ['name' => 'Guy Wire Steel isi tunggal @ 35 mm', 'unit' => 'Km', 'price' => 12728762, 'category' => 'Non MDU'],
            ['name' => 'Guy Wire Steel serabut isi 7 @35 mm²', 'unit' => 'Km', 'price' => 20687, 'category' => 'Non MDU'],
            ['name' => 'HV Dead End Clamp (SKUTM)', 'unit' => 'Bh', 'price' => 322247, 'category' => 'Non MDU'],
            ['name' => 'HV Dead End Clamp assembly 70 - 150 mm', 'unit' => 'Bh', 'price' => 51718, 'category' => 'Non MDU'],
            ['name' => 'Iron Wire 4 mm', 'unit' => 'Mtr', 'price' => 4500, 'category' => 'Non MDU'],
            ['name' => 'Isolator Tarik 20 KV Lengkap Strain clamp 70-150 mm2 + Cross Arm celvis', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Isolator Tarik 20 KV String Insulator ( Complit )', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Isolator Tumpu 20 KV / Pin / Post Insulator ( Complit )', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Jendela Naco', 'unit' => 'Bh', 'price' => 11537, 'category' => 'Non MDU'],
            ['name' => 'Joint Sleeve AL 150 mm', 'unit' => 'Bh', 'price' => 170061, 'category' => 'Non MDU'],
            ['name' => 'Joint Sleeve AL 240 mm', 'unit' => 'Bh', 'price' => 214822, 'category' => 'Non MDU'],
            ['name' => 'Joint Sleeve AL 35 mm', 'unit' => 'Bh', 'price' => 18867, 'category' => 'Non MDU'],
            ['name' => 'Joint Sleeve AL 70 mm', 'unit' => 'Bh', 'price' => 78646, 'category' => 'Non MDU'],
            ['name' => 'Jointing Cable 3x 300 mm2 (tape resin)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Jointing Cable 3x(150-240) mm2 (tape resin)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Jointing Kabel MVTIC 20 kV (coldshrink+shear bolt)', 'unit' => 'SET', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Jointing Kabel TM 20 KV 3 Core 3 x 150 mm (coldshrink + searbolt)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Jointing Kabel TM 20 KV 3 Core 3 x 240 mm (coldshrink + searbolt)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Jointing Kabel TM 20 KV 3 Core 3 x 300 mm (coldshrink + searbolt)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel A3CS 50 mm²', 'unit' => 'Mtr', 'price' => 14322, 'category' => 'Non MDU'],
            ['name' => 'Kabel AAAC 150mm', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel MVTIC 3x150+95 MM2', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel MVTIC 3x240+95 MM2', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel MVTIC 3x300+95 MM2', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel NA2XSEGbY 3 X 150 mm²', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel NA2XSEGbY 3 X 240 mm²', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel NA2XSEGbY 3 X 300 mm²', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel NYY 150 mm2', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel NYY 70 mm2', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kabel NYYHF 2 x 2.5 mm2', 'unit' => 'Mtr', 'price' => 19295, 'category' => 'Non MDU'],
            ['name' => 'Kabel NYYHF 4 x 2.5 mm2', 'unit' => 'Mtr', 'price' => 37993, 'category' => 'Non MDU'],
            ['name' => 'Kabel Schoen AL 50 mm2', 'unit' => 'Bh', 'price' => 43563, 'category' => 'Non MDU'],
            ['name' => 'Kabel Schoen AL 70-240 mm2', 'unit' => 'Set', 'price' => 84341, 'category' => 'Non MDU'],
            ['name' => 'Kabel Schoen CU 150 mm2', 'unit' => 'Bh', 'price' => 79368, 'category' => 'Non MDU'],
            ['name' => 'Kabel Schoen CU 50 mm2', 'unit' => 'Bh', 'price' => 47143, 'category' => 'Non MDU'],
            ['name' => 'Kabel Schoen CU 70 mm2', 'unit' => 'Bh', 'price' => 80561, 'category' => 'Non MDU'],
            ['name' => 'Kabel Schoen CU-AL 50 mm2', 'unit' => 'Bh', 'price' => 43563, 'category' => 'Non MDU'],
            ['name' => 'Kaca Polos 3mm', 'unit' => 'M2', 'price' => 12332, 'category' => 'Non MDU'],
            ['name' => 'Kaos baja / Guy Wire Thimble', 'unit' => 'Set', 'price' => 45761, 'category' => 'Non MDU'],
            ['name' => 'Kapasitor Bank', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat (pengikat)', 'unit' => 'kG', 'price' => 30284, 'category' => 'Non MDU'],
            ['name' => 'Kawat Duri', 'unit' => 'Kg', 'price' => 30434, 'category' => 'Non MDU'],
            ['name' => 'Kawat JTM AAAC 150 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAAC 240 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAAC 35 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAAC 70 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAAC-S 150 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAAC-S 240 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAAC-S 70 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAAC/CS 150/240 mm2', 'unit' => 'Mtr', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAACS 150 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM AAACS 240 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM MVTIC 3x150+70 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM MVTIC 3x240+95 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat JTM MVTIC 3x70+70 mm2', 'unit' => 'Km', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Kawat Jaring', 'unit' => 'Lbr', 'price' => 489338, 'category' => 'Non MDU'],
            ['name' => 'Kawat Las', 'unit' => 'kg', 'price' => 31627, 'category' => 'Non MDU'],
            ['name' => 'Kawat Nyamuk', 'unit' => 'm2', 'price' => 23671, 'category' => 'Non MDU'],
            ['name' => 'Kawat Pengikat', 'unit' => 'Kg', 'price' => 21284, 'category' => 'Non MDU'],
            ['name' => 'Kawat beton', 'unit' => 'kg', 'price' => 22000, 'category' => 'Non MDU'],
            ['name' => 'Kawat ram ayam', 'unit' => 'Lbr', 'price' => 24267, 'category' => 'Non MDU'],
            ['name' => 'Kayu 5/7 Bekisting', 'unit' => 'Btg', 'price' => 38590, 'category' => 'Non MDU'],
            ['name' => 'Kayu 5/7 untuk Bekisting', 'unit' => 'Btg', 'price' => 50590, 'category' => 'Non MDU'],
            ['name' => 'Kayu Balok 5/7 kelas III', 'unit' => 'M3', 'price' => 1913591, 'category' => 'Non MDU'],
            ['name' => 'Kayu Balok terentang', 'unit' => 'M3', 'price' => 1913591, 'category' => 'Non MDU'],
            ['name' => 'Kayu Bulat', 'unit' => 'Btg', 'price' => 35719, 'category' => 'Non MDU'],
            ['name' => 'Kayu Klas III (papan)', 'unit' => 'M3', 'price' => 1913591, 'category' => 'Non MDU'],
            ['name' => 'Kayu Uber Diameter 6"" 4 Mtr', 'unit' => 'Btg', 'price' => 9836, 'category' => 'Non MDU'],
            ['name' => 'Kayu cerocok Ø 10 - 15 Cm', 'unit' => 'Btg', 'price' => 16510, 'category' => 'Non MDU'],
            ['name' => 'Kayu kaso 5/7', 'unit' => 'M3', 'price' => 2562063, 'category' => 'Non MDU'],
            ['name' => 'Kayu papan albasia', 'unit' => 'M3', 'price' => 1485917, 'category' => 'Non MDU'],
            ['name' => 'Kayu papan kelas II', 'unit' => 'M3', 'price' => 3280157, 'category' => 'Non MDU'],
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

        $this->command->info("MasterMaterialPartThreeSeeder berhasil dijalankan!");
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
