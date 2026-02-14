<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterMaterialPartFiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data JSON Part 5 (Part Terakhir)
        $newMaterials = [
            ['name' => 'Pipa PVC 1,5""x60 cm', 'unit' => 'Btg', 'price' => 12730, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC 1/2 inch', 'unit' => 'Btg', 'price' => 28246, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC D 1/2""', 'unit' => 'm\'', 'price' => 5174, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC tipe AW Ø 1""', 'unit' => 'm\'', 'price' => 5579, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC tipe AW Ø 1½""', 'unit' => 'm\'', 'price' => 10393, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC tipe AW Ø 2""', 'unit' => 'm\'', 'price' => 15535, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC tipe AW Ø 2½""', 'unit' => 'm\'', 'price' => 19912, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC tipe AW Ø 3""', 'unit' => 'm\'', 'price' => 28445, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC tipe AW Ø 4""', 'unit' => 'm\'', 'price' => 41464, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC tipe AW Ø 5""', 'unit' => 'Mtr', 'price' => 64549, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC tipe AW Ø ¾""', 'unit' => 'm\'', 'price' => 4513, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 110 mm', 'unit' => 'Mtr', 'price' => 20239, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 150 mm', 'unit' => 'Mtr', 'price' => 32602, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 200 mm', 'unit' => 'Mtr', 'price' => 46169, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 250 mm', 'unit' => 'Mtr', 'price' => 75489, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 300 mm', 'unit' => 'Mtr', 'price' => 133473, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 400 mm', 'unit' => 'Mtr', 'price' => 175047, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 450 mm', 'unit' => 'Mtr', 'price' => 379635, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 500 mm', 'unit' => 'Mtr', 'price' => 600632, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 600 mm', 'unit' => 'Mtr', 'price' => 854452, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 63 mm', 'unit' => 'Mtr', 'price' => 7439, 'category' => 'Non MDU'],
            ['name' => 'Pipa PVC Ø 90 mm', 'unit' => 'Mtr', 'price' => 12800, 'category' => 'Non MDU'],
            ['name' => 'Plamir', 'unit' => 'Kg', 'price' => 43563, 'category' => 'Non MDU'],
            ['name' => 'Plastic Straap Large', 'unit' => 'Bh', 'price' => 2625, 'category' => 'Non MDU'],
            ['name' => 'Plat Baja U/ Penahan Cross Arm (Hot dip galvanis)', 'unit' => 'Bh', 'price' => 163112, 'category' => 'Non MDU'],
            ['name' => 'Plat Tanda Bahaya', 'unit' => 'Bh', 'price' => 39584, 'category' => 'Non MDU'],
            ['name' => 'Plat Tembaga 600x50x5mm', 'unit' => 'Bh', 'price' => 441597, 'category' => 'Non MDU'],
            ['name' => 'Plat baja Galvanis tebal 2 mm lbr 59 cm panjang 1 mtr', 'unit' => 'Set', 'price' => 346117, 'category' => 'Non MDU'],
            ['name' => 'Plywood 120 x 240 x 0,4 cm', 'unit' => 'Lbr', 'price' => 145210, 'category' => 'Non MDU'],
            ['name' => 'Plywood 4mm', 'unit' => 'Lbr', 'price' => 67035, 'category' => 'Non MDU'],
            ['name' => 'Plywood tebal 9 mm', 'unit' => 'Lbr', 'price' => 119350, 'category' => 'Non MDU'],
            ['name' => 'Potensial Transformer (PT) Outdoor', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Preformed Termination 95mm', 'unit' => 'Bh', 'price' => 41971, 'category' => 'Non MDU'],
            ['name' => 'Profil alluminium T', 'unit' => 'm\'', 'price' => 9746, 'category' => 'Non MDU'],
            ['name' => 'Rack Trafo (Breaket) Cantol tiang Besi', 'unit' => 'Set', 'price' => 6685633, 'category' => 'Non MDU'],
            ['name' => 'Rack Trafo (Breaket) Portal Tiang Besi', 'unit' => 'Set', 'price' => 12269262, 'category' => 'Non MDU'],
            ['name' => 'Residu', 'unit' => 'Kg', 'price' => 4624, 'category' => 'Non MDU'],
            ['name' => 'SACO', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Sabun', 'unit' => 'Kg', 'price' => 17902, 'category' => 'Non MDU'],
            ['name' => 'Schoen AL 70mm - 240mm', 'unit' => 'Bh', 'price' => 75389, 'category' => 'Non MDU'],
            ['name' => 'Schoen CU/AL 150mm - 240mm', 'unit' => 'Bh', 'price' => 184993, 'category' => 'Non MDU'],
            ['name' => 'Schoen Cabel type I 2.5 mm2', 'unit' => 'Bh', 'price' => 984, 'category' => 'Non MDU'],
            ['name' => 'Schoen Cabel type U 2.5 mm2', 'unit' => 'Bh', 'price' => 984, 'category' => 'Non MDU'],
            ['name' => 'Schoen kabel AL / AL - 240/240 mm', 'unit' => 'Bh', 'price' => 75389, 'category' => 'Non MDU'],
            ['name' => 'SchoenAL 70mm - 240mm', 'unit' => 'Bh', 'price' => 75389, 'category' => 'Non MDU'],
            ['name' => 'Sealant', 'unit' => 'Tube', 'price' => 30434, 'category' => 'Non MDU'],
            ['name' => 'Semen', 'unit' => 'Kg', 'price' => 3605, 'category' => 'Non MDU'],
            ['name' => 'Semen (50 kg)', 'unit' => 'Zak', 'price' => 77379, 'category' => 'Non MDU'],
            ['name' => 'Semen Portland', 'unit' => 'Kg', 'price' => 2605, 'category' => 'Non MDU'],
            ['name' => 'Seng Gelombang BJLS 30', 'unit' => 'Lbr', 'price' => 103437, 'category' => 'Non MDU'],
            ['name' => 'Seng Gelombang BJLS-30', 'unit' => 'Lbr', 'price' => 103437, 'category' => 'Non MDU'],
            ['name' => 'Seng Plat', 'unit' => 'm\'', 'price' => 15316, 'category' => 'Non MDU'],
            ['name' => 'Seng Plat BJLS Galvalum tb 0,5 mm', 'unit' => 'M2', 'price' => 103437, 'category' => 'Non MDU'],
            ['name' => 'Separable Connector 3 x (150-300) mm2', 'unit' => 'Set', 'price' => 3663091, 'category' => 'Non MDU'],
            ['name' => 'Service Wedge Clamp 6-16 mm', 'unit' => 'Bh', 'price' => 16709, 'category' => 'Non MDU'],
            ['name' => 'Sewa Alat', 'unit' => 'Jam', 'price' => 147199, 'category' => 'Non MDU'],
            ['name' => 'Sewa Tripot/Tackel & handle Crane 2 ton', 'unit' => 'Hari', 'price' => 342138, 'category' => 'Non MDU'],
            ['name' => 'Sewa alat', 'unit' => 'jam', 'price' => 147199, 'category' => 'Non MDU'],
            ['name' => 'Side Bracket', 'unit' => 'Bh', 'price' => 24466, 'category' => 'Non MDU'],
            ['name' => 'Siku L 60x60x6,6-800', 'unit' => 'Bh', 'price' => 153166, 'category' => 'Non MDU'],
            ['name' => 'Single Guy Wire Band TM', 'unit' => 'Bh', 'price' => 6713, 'category' => 'Non MDU'],
            ['name' => 'Sirtu', 'unit' => 'M3', 'price' => 346117, 'category' => 'Non MDU'],
            ['name' => 'Sirtu (urug pasir batu)', 'unit' => 'm3', 'price' => 346117, 'category' => 'Non MDU'],
            ['name' => 'Skrup fixer', 'unit' => 'Bh', 'price' => 487, 'category' => 'Non MDU'],
            ['name' => 'Soda Api', 'unit' => 'Kg', 'price' => 13725, 'category' => 'Non MDU'],
            ['name' => 'Solar', 'unit' => 'Liter', 'price' => 12133, 'category' => 'Non MDU'],
            ['name' => 'Split', 'unit' => 'M3', 'price' => 202896, 'category' => 'Non MDU'],
            ['name' => 'Staal Draad Clamp', 'unit' => 'Bh', 'price' => 14521, 'category' => 'Non MDU'],
            ['name' => 'Stainless Steel strap', 'unit' => 'Mtr', 'price' => 14711, 'category' => 'Non MDU'],
            ['name' => 'Stal draad 35 mm2 u/ Pengaman Trafo', 'unit' => 'Mtr', 'price' => 14521, 'category' => 'Non MDU'],
            ['name' => 'Steel Wire 12 mm', 'unit' => 'Mtr', 'price' => 29925, 'category' => 'Non MDU'],
            ['name' => 'Steker Listrik', 'unit' => 'Bh', 'price' => 22278, 'category' => 'Non MDU'],
            ['name' => 'Stoping Buckle', 'unit' => 'Bh', 'price' => 4171, 'category' => 'Non MDU'],
            ['name' => 'Strain Clamp AAAC/ACSR 150-240', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Strain Clamp AAAC/ACSR 240-400', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Strain Clamp AAAC/ACSR 25-70', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Strain Clamp AAAC/ACSR 70-150', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Strorox - 100', 'unit' => 'Kg', 'price' => 47541, 'category' => 'Non MDU'],
            ['name' => 'Strut tie pipe 2"" Panjang 1200 s/d 1500 mm (galvanis)', 'unit' => 'Set', 'price' => 153166, 'category' => 'Non MDU'],
            ['name' => 'Suspension Angle assembly (SKUTM)', 'unit' => 'Set', 'price' => 322247, 'category' => 'Non MDU'],
            ['name' => 'Suspension/Small Angle ass.(komplit Plastic Strap)', 'unit' => 'Set', 'price' => 84341, 'category' => 'Non MDU'],
            ['name' => 'Tali ijuk', 'unit' => 'kg', 'price' => 19692, 'category' => 'Non MDU'],
            ['name' => 'Tanah Urug 0,4x0,5 M³', 'unit' => 'M³', 'price' => 0, 'category' => 'Non MDU'],
            ['name' => 'Tanah Urug 0,4x0,7 M³', 'unit' => 'M³', 'price' => 0, 'category' => 'Non MDU'],
            ['name' => 'Tanda Bendera Phasa', 'unit' => 'Bh', 'price' => 9746, 'category' => 'Non MDU'],
            ['name' => 'Tanda Kabel / Mof (cor 20x20x50 cm)', 'unit' => 'Bh', 'price' => 123329, 'category' => 'Non MDU'],
            ['name' => 'Tap Conector 70-150/150-240 mm2', 'unit' => 'Bh', 'price' => 70218, 'category' => 'Non MDU'],
            ['name' => 'Tap Connector 2 Baut atau lebih', 'unit' => 'Bh', 'price' => 44557, 'category' => 'Non MDU'],
            ['name' => 'Tap connector AL/CU 35-50/25-35 mm2', 'unit' => 'Bh', 'price' => 31429, 'category' => 'Non MDU'],
            ['name' => 'Teer', 'unit' => 'Ltr', 'price' => 10144, 'category' => 'Non MDU'],
            ['name' => 'Terali Besi 2 x 3', 'unit' => 'Kg', 'price' => 196928, 'category' => 'Non MDU'],
            ['name' => 'Terminal Cable 16 mm Cu', 'unit' => 'Bh', 'price' => 38590, 'category' => 'Non MDU'],
            ['name' => 'Terminal Lug 150 Al/Cu', 'unit' => 'Bh', 'price' => 132881, 'category' => 'Non MDU'],
            ['name' => 'Terminal Lug 150 mm Al - Cu', 'unit' => 'Bh', 'price' => 139242, 'category' => 'Non MDU'],
            ['name' => 'Terminal Lug 16 Cu + Bolt & Nut', 'unit' => 'Bh', 'price' => 4963, 'category' => 'Non MDU'],
            ['name' => 'Terminal Lug Cu 35mm', 'unit' => 'Bh', 'price' => 25262, 'category' => 'Non MDU'],
            ['name' => 'Terminal Lug Cu/Al 70mm', 'unit' => 'Bh', 'price' => 66040, 'category' => 'Non MDU'],
            ['name' => 'Terminating Kabel 3 x 150 -300mm ID (heat shrink)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Terminating Kabel 3 x 150 -300mm OD (heat shrink)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Terminating Kabel 3 x 150-300mm2 OD (Cold shrink + Shearbolt)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Terminating OD (Single core) 150-240mm2 (Cold Shrink+ Shear Bolt)', 'unit' => 'Bh', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Terminating OD (Single core) 150-240mm2 (Heat Shrink)', 'unit' => 'Set', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Baja 11 Meter 156 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Besi 11 Meter - 200 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Besi 12 Meter - 200 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Besi 12 Meter - 350 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Besi 13 Meter - 350 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Besi 14 Meter - 350 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Besi 9 Meter - 200 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Besi 9 Meter - 350 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Beton 11 Meter - 200 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Beton 12 Meter - 350 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Beton 13 Meter - 350 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Beton 14 Meter - 350 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tiang Beton 9 Meter - 200 daN', 'unit' => 'Btg', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Tier + Karung Goni', 'unit' => 'Ls', 'price' => 6574, 'category' => 'Non MDU'],
            ['name' => 'Trafo 3 Phasa 100 KVA/20 KV/B2', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Trafo 3 Phasa 100 kVA s/d 315 kVA', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Trafo 3 Phasa 160 KVA/20 KV/B2', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Trafo 3 Phasa 200 KVA/20 KV/B2', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Trafo 3 Phasa 25 KVA/20 KV/B2', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Trafo 3 Phasa 250 KVA/20 KV/B2', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Trafo 3 Phasa 50 KVA/20 KV/B2', 'unit' => 'Unit', 'price' => 0, 'category' => 'MDU'],
            ['name' => 'Turn Buckle 3/4""', 'unit' => 'Bh', 'price' => 18082, 'category' => 'Non MDU'],
            ['name' => 'Turn Buckle 5/8""', 'unit' => 'Bh', 'price' => 38500, 'category' => 'Non MDU'],
            ['name' => 'U-Bolt 7-8 ""', 'unit' => 'Set', 'price' => 47541, 'category' => 'Non MDU'],
            ['name' => 'UNP 100 x 50 x 6 x 20 mm u/ Adaptor / Struport', 'unit' => 'Set', 'price' => 73997, 'category' => 'Non MDU'],
            ['name' => 'UNP 100 x 50 x 6 x 200 mm u/ Adaptor / Struport', 'unit' => 'Set', 'price' => 91701, 'category' => 'Non MDU'],
            ['name' => 'UNP 100 x 50 x 6 x 2000 mm', 'unit' => 'Btg', 'price' => 499284, 'category' => 'Non MDU'],
            ['name' => 'UNP 80 x 50 x 5 x 750 mm Galvanis', 'unit' => 'Btg', 'price' => 95679, 'category' => 'Non MDU'],
            ['name' => 'Wire Clip 3/4""', 'unit' => 'Bh', 'price' => 19200, 'category' => 'Non MDU'],
            ['name' => 'Wire Clip 5/8""', 'unit' => 'Bh', 'price' => 18897, 'category' => 'Non MDU'],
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

        $this->command->info("MasterMaterialPartFiveSeeder berhasil dijalankan! (PART TERAKHIR)");
        $this->command->info("Total materials diproses: " . count($newMaterials));
        $this->command->info("Berhasil ditambahkan: {$addedCount}");
        $this->command->info("Dilewati (duplikat): {$skippedCount}");
        $this->command->info("=============================================");
        $this->command->info("SELESAI! Semua data material telah berhasil diimport.");
        $this->command->info("=============================================");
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
