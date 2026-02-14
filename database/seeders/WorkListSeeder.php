<?php

namespace Database\Seeders;

use App\Models\Work;
use App\Models\WorkType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkListSeeder extends Seeder
{
    /**
     * Updated version.
     * Run the database seeds.
     */
    public function run(): void
    {
        Work::query()->delete();

        $plnWorkType = WorkType::where('name', 'Standar PLN')->first();

        if (!$plnWorkType) {
            $this->command->error('Jenis pekerjaan "Standar PLN" tidak ditemukan. Jalankan WorkTypeSeeder terlebih dahulu.');
            return;
        }

        $works = [
            'Pemasangan Tiang, Pengecatan Tiang & Pemasangan Manshet',
            'Saluran Udara Tegangan Menengah',
            'Konstruksi SUTM T.Beton Pakai Kawat AAAC',
            'Konstruksi SUTM T.Beton Pakai Kawat AAAC-S',
            'Konstruksi SUTM T.Beton (Double Sircuit 2-4) Pakai Kawat AAAC-S',
            'Konstruksi SUTM T.Besi Pakai Kawat AAAC',
            'Konstruksi SUTM T.Besi Pakai Kawat AAAC-S',
            'Konstruksi SUTM T.Besi KAWAT AAAC (Plat Simpul Baja)',
            'Konstruksi SUTM T.Besi KAWAT AAAC-S (Plat Simpul Baja)',
            'Gardu Distribusi',
            'Gardu Beton/Hubung',
            'Saluran Kabel Tegangan Rendah',
            'Konstruksi SKUTR',
            'Konstruksi SKUTM 20 kV (MVTIC)',
            'Konstruksi SKUTM 20 kV (MVTIC) Numpang (Underbuitl) padan SUTM',
            'Saluran Kabel Tegangan Menengan (SKTM)',
            'Sipil',
        ];

        $worksPU = [
            // Pekerjaan Persiapan
            'Pekerjaan Persiapan',
            'Pekerjaan Galian Tanah',
            'Pekerjaan Timbunan dan Pemadatan',
            'Pekerjaan Angkut Material dan/atau Hasil Gajian',
            'Pekerjaan Geotekstil dan Geomembran',
            'Pekerjaan Pembongkaran',
            // Pekerjaan Struktur
            'Pekerjaan Rangka Atap',
            'Pekerjaan Struktur Beton',
            'Struktur Bawah',
            'Pekerjaan Struktur Baja',
            'Pekerjaan Struktur Beton Pracetak',
            'Pekerjaan Struktur Beton Prategang',
            'Pekerjaan Struktur Kayu',
            // Pekerjaan Arsitektur
            'Pekerjaan Penutup Atap',
            'Tukang Kayu',
            'Pekerjaan Pasangan Dinding',
            'Pekerjaan Plesteran dan Acian',
            'Pekerjaan Pengecatan dan Pelituran',
            'Pengecatan 1 M2 Tembok Baru',
            'Pengecatan 1 M2 Tembok Lama',
            'Pekerjaan Penutup Lantai',
            'Pekerjaan Penutup Dinding',
            'Pekerjaan Pintu dan Jendela',
            'Pekerjaan Sanitair',
            // Pekerjaan Lansekap
            'Pekerjaan Penanaman Taman',
            'Pekerjaan Pemeliharaan Tanaman',
            'Pekerjaan Hardscape dan Street Furniture',
            // Pekerjaan Mekanikal dan Eletrikal
            'Pekerjaan Sistem Distribusi Jaringan Listrik',
            'Pemasangan Panel Listrik',
            'Pemasangan Genset',
            'Pemasangan Trafo',
            'Pemasangan Saklar dan Stop Kontak',
            'Pemasangan kWh Meter Token',
            'Pemasangan Panel Solar',
            'Pemasangan Sistem Pembumian',
            'Pekerjaan Sistem Proteksi Petir',
            'Pekerjaan Sistem Pencahayaan',
            'Pemasangan Sensor',
            'Pekerjaan Sistem Elektronik',
            'Pekerjaan Sistem Tata Udara',
            'Pemasangan Perpipaan',
            'Pekerjaan Sistem Proteksi Kebakaran',
            'Pekerjaan Plambing',
            'Sistem Air Limbah',
            'Pekerjaan Bak Kontrol',
            'S '
        ];

        foreach ($works as $workName) {
            Work::create([
                'name' => $workName,
                'work_type_id' => $plnWorkType->id,
            ]);
        }
    }

    /**
     * Original
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     Work::query()->delete();

    //     $works = [
    //         'Pemasangan Tiang, Pengecatan Tiang & Pemasangan Manshet',
    //         'Saluran Udara Tegangan Menengah',
    //         'Konstruksi SUTM T.Beton Pakai Kawat AAAC',
    //         'Konstruksi SUTM T.Beton Pakai Kawat AAAC-S',
    //         'Konstruksi SUTM T.Beton (Double Sircuit 2-4) Pakai Kawat AAAC-S',
    //         'Konstruksi SUTM T.Besi Pakai Kawat AAAC',
    //         'Konstruksi SUTM T.Besi Pakai Kawat AAAC-S',
    //         'Konstruksi SUTM T.Besi KAWAT AAAC (Plat Simpul Baja)',
    //         'Konstruksi SUTM T.Besi KAWAT AAAC-S (Plat Simpul Baja)',
    //         'Gardu Distribusi',
    //         'Gardu Beton/Hubung',
    //         'Saluran Kabel Tegangan Rendah',
    //         'Konstruksi SKUTR',
    //         'Konstruksi SKUTM 20 kV (MVTIC)',
    //         'Konstruksi SKUTM 20 kV (MVTIC) Numpang (Underbuitl) padan SUTM',
    //         'Saluran Kabel Tegangan Menengan (SKTM)',
    //         'Sipil',
    //     ];

    //     foreach ($works as $workName) {
    //         Work::create(['name' => $workName]);
    //     }
    // }
}
