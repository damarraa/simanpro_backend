<?php

namespace Database\Seeders;

use App\Models\AssetLocation;
use App\Models\Tool;
use App\Models\Warehouse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ToolImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFile = database_path('seeders/data/peralatan.csv');

        if (!file_exists($csvFile)) {
            $this->command->error("File CSV tidak ditemukan di: $csvFile");
            return;
        }

        // Membuka file CSV
        $file = fopen($csvFile, 'r');
        // Skip header row (baris pertama)
        fgetcsv($file, 0, ';');

        $this->command->info('Mulai import data tools...');
        $targetWarehouseId = 1;
        DB::beginTransaction();

        try {
            $rowIndex = 1;
            while (($row = fgetcsv($file, 0, ';')) !== false) {
                $rowIndex++;

                if (!$row || count($row) < 2 || empty($row[0])) {
                    continue;
                }

                // 0: idinv, 1: nama_inv, 2: merk, 3: model, 4: thn, 5: harga, 
                // 6: qty baik, 7: qty rusak, 8: satuan, 9: storage, 10: kategori, 11: Image
                $idInv = trim($row[0] ?? '');
                $namaInv = trim($row[1] ?? 'Tanpa Nama');
                $merk = trim($row[2] ?? '-');
                $model = trim($row[3] ?? '');
                $tahun = trim($row[4] ?? '');
                $hargaRaw = trim($row[5] ?? '0');
                $qtyBaik = isset($row[6]) && is_numeric($row[6]) ? (int) $row[6] : 0;
                // $qtyRusak = $row[7]; // Skip
                // $satuan   = $row[8]; // Skip
                $storageName = trim($row[9] ?? 'Gudang Umum');
                $kategori = trim($row[10] ?? 'Uncategorized');
                $rawImage = trim($row[11] ?? '');

                // Ubah 'inv_img/foto.jpg' menjadi 'tool-pictures/foto.jpg'
                $finalImagePath = null;
                if (!empty($rawImage)) {
                    $filename = basename($rawImage);
                    // Cek extension, kalau tidak ada tambahkan .jpg (opsional, jaga-jaga)
                    if (!str_contains($filename, '.')) {
                        $filename .= '.jpg';
                    }
                    $finalImagePath = 'tool-pictures/' . $filename;
                }

                // $warehouse = Warehouse::firstOrCreate(
                //     ['warehouse_name' => $storageName],
                //     ['location' => 'Lokasi Lama (Import)']
                // );

                // Bersihkan harga dari karakter non-angka
                $harga = preg_replace('/[^0-9]/', '', $hargaRaw);

                $tool = Tool::firstOrCreate(
                    ['tool_code' => $idInv],
                    [
                        // Gabung Nama + Model agar informatif
                        'name' => $model ? "$namaInv ($model)" : $namaInv,
                        'category' => $kategori,
                        'brand' => $merk,
                        'serial_number' => null, // CSV tidak punya unique SN per item
                        'purchase_date' => (!empty($tahun) && is_numeric($tahun)) ? "$tahun-01-01" : null,
                        'unit_price' => is_numeric($harga) ? $harga : 0,
                        'condition' => 'Baik',
                        'picture_path' => $finalImagePath,
                    ]
                );

                if ($qtyBaik > 0) {
                    AssetLocation::updateOrCreate(
                        [
                            'tool_id' => $tool->id,
                            'warehouse_id' => $targetWarehouseId,
                        ],
                        [
                            'quantity' => $qtyBaik,
                            'last_moved_at' => Carbon::now(),
                        ]
                    );
                }
            }

            DB::commit();
            fclose($file);
            $this->command->info('Import Tools berhasil diselesaikan!');

        } catch (\Exception $e) {
            DB::rollBack();
            fclose($file);
            $this->command->error("Gagal import pada baris ke-$rowIndex. Pesan: " . $e->getMessage());
            Log::error($e);
        }
    }
}
