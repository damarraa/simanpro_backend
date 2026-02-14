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

class SubWorkTemplatePartOneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pemasangan Tiang, Pengecatan Tiang & Pemasangan Manshet Part 1
        $templates = [
            'Pemasangan Tiang, Pengecatan Tiang & Pemasangan Manshet' => [
                'Pas. Tiang Besi 9 Meter - 350 daN' => [
                    'materials' => [
                        'Tiang Besi 9 Meter - 350 daN' => 1,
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
                ],
                'Pas. Tiang Besi 11 Meter - 200 daN' => [
                    'materials' => [
                        'Tiang Besi 11 Meter - 200 daN' => 1,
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
                        ['name' => 'Pekerja', 'quantity' => 0.8],
                        // Jasa Konstruksi - Pek. Cat
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang Cat', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Tiang Besi 12 Meter - 200 daN' => [
                    'materials' => [
                        'Tiang Besi 12 Meter - 200 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                        // Pekerjaan Cat
                        'Cat Minyak' => 1.8,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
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
                        ['name' => 'Pekerja', 'quantity' => 0.8],
                        // Jasa Konstruksi - Pek. Cat
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang Cat', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Tiang Besi 12 Meter - 350 daN' => [
                    'materials' => [
                        'Tiang Besi 12 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                        // Pekerjaan Cat
                        'Cat Minyak' => 1.9,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                        // Pekerjaan Manchet
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.9,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.8],
                        // Jasa Konstruksi - Pek. Cat
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang Cat', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Tiang Besi 13 Meter - 200 daN' => [
                    'materials' => [
                        'Tiang Besi 13 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                        // Pekerjaan Cat
                        'Cat Minyak' => 2.1,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                        // Pekerjaan Manchet
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.7,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1.3],
                        // Jasa Konstruksi - Pek. Cat
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang Cat', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Tiang Besi 13 Meter - 350 daN' => [
                    'materials' => [
                        'Tiang Besi 13 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        // Pekerjaan Cat
                        'Cat Minyak' => 2.3,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                        // Pekerjaan Manchet
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.9,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1.3],
                        // Jasa Konstruksi - Pek. Cat
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang Cat', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Tiang Besi 14 Meter - 350 daN' => [
                    'materials' => [
                        'Tiang Besi 14 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset' => 1,
                        // Pekerjaan Cat
                        'Cat Minyak' => 3,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                        // Pekerjaan Manchet
                        'Beton 1:2:3' => 0.2,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 1,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1.3],
                        // Jasa Konstruksi - Pek. Cat
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang Cat', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Tiang Besi 9 Meter - 200 daN (Tanah Keras/Berbatu)' => [
                    'materials' => [
                        'Tiang Besi 9 Meter - 200 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1],
                    ]
                ],
                'Pas. Tiang Besi 9 Meter - 350 daN (Tanah Keras/Berbatu)' => [
                    'materials' => [
                        'Tiang Besi 9 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1],
                    ]
                ],
                'Pas. Tiang Besi 11 Meter - 200 daN (Tanah Keras/Berbatu)' => [
                    'materials' => [
                        'Tiang Besi 11 Meter - 200 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1],
                    ]
                ],
                'Pas. Tiang Besi 12 Meter - 200 daN (Tanah Keras/Berbatu)' => [
                    'materials' => [
                        'Tiang Besi 12 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1.5],
                    ]
                ],
                'Pas. Tiang Besi 12 Meter - 350 daN (Tanah Keras/Berbatu)' => [
                    'materials' => [
                        'Tiang Besi 12 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1.5],
                    ]
                ],
                'Pas. Tiang Besi 13 Meter - 200 daN (Tanah Keras/Berbatu)' => [
                    'materials' => [
                        'Tiang Besi 13 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 2],
                    ]
                ],
                'Pas. Tiang Besi 13 Meter - 350 daN (Tanah Keras/Berbatu)' => [
                    'materials' => [
                        'Tiang Besi 13 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 2.3],
                    ]
                ],
                'Pas. Tiang Besi 14 Meter - 350 daN (Tanah Keras/Berbatu)' => [
                    'materials' => [
                        'Tiang Besi 14 Meter - 350 daN' => 1,
                        'Cat u/ Tiang' => 1,
                        'Tier + Karung Goni' => 1,
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pemasangan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 2.3],
                    ]
                ],
                'Pengecatan Tiang Besi 9 Meter - 200 daN' => [
                    'materials' => [
                        'Cat Minyak' => 1.1,
                        'Kwas' => 0,
                        'Pengencer' => 0,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pengecatan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pengecatan Tiang Besi 9 Meter - 350 daN' => [
                    'materials' => [
                        'Cat Minyak' => 1.4,
                        'Kwas' => 0,
                        'Pengencer' => 0,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pengecatan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pengecatan Tiang Besi 11 Meter - 200 daN' => [
                    'materials' => [
                        'Cat Minyak' => 1.4,
                        'Kwas' => 0,
                        'Pengencer' => 0,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pengecatan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pengecatan Tiang Besi 12 Meter - 200 daN' => [
                    'materials' => [
                        'Cat Minyak' => 1.8,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pengecatan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pengecatan Tiang Besi 12 Meter - 350 daN' => [
                    'materials' => [
                        'Cat Minyak' => 1.9,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pengecatan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pengecatan Tiang Besi 13 Meter - 200 daN' => [
                    'materials' => [
                        'Cat Minyak' => 2.1,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pengecatan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pengecatan Tiang Besi 13 Meter - 350 daN' => [
                    'materials' => [
                        'Cat Minyak' => 2.3,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pengecatan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pengecatan Tiang Besi 14 Meter - 350 daN' => [
                    'materials' => [
                        'Cat Minyak' => 3,
                        'Kwas' => 0.1,
                        'Pengencer' => 0.1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pengecatan Tiang
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Manchet Tiang Besi 9 Meter - 200 daN' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.7,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Manchet Tiang Besi 9 Meter - 350 daN' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.7,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Manchet Tiang Besi 11 Meter - 200 daN' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.7,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Manchet Tiang Besi 12 Meter - 200 daN' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.7,
                        'Kawat Pengikat' => 0.1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Manchet Tiang Besi 12 Meter - 350 daN' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.9,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Manchet Tiang Besi 13 Meter - 200 daN' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.7,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Manchet Tiang Besi 13 Meter - 350 daN' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.1,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.9,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pas. Manchet Tiang Besi 14 Meter - 350 daN' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.2,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 1,
                        'Kawat Pengikat' => 0.1,
                        'Besi Ø 6 mm² Panjang 6 Meter' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi - Pek. Manchet
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0], // Nilai 0 bisa dihapus
                        ['name' => 'Tukang', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pancang Biasa (Standard)' => [
                    'materials' => [
                        'Beton Manset 1:2:3 + Besi Beton Ø 6 mm² Panjang 6 Meter' => 1,
                        'Sirtu (urug pasir batu)' => 0,
                        'Kayu Uber Diameter 6\"\" 4 Mtr' => 3,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1],
                    ]
                ],
                'Pancang Khusus 1 Tiang' => [
                    'materials' => [
                        'Beton 1:2:3' => 0.6,
                        'Bekisting' => 2.8,
                        'Besi beton (polos)' => 23,
                        'Cerocok Bakau Ø 8-10 cm Pj 4 Meter' => 11,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.2],
                    ]
                ],
                'Pancang Khusus Tiang Portal' => [
                    'materials' => [
                        'Cross Arm UNP 100x50x5x1000 mm (Hot dip galvanis)' => 1,
                        'Klemp/Band Pole 10\"\"' => 2,
                        'Bolt & Nut M12x25 + Washer Galvanis' => 4,
                        'Beton 1:2:3' => 1.5,
                        'Bekisting' => 5.5,
                        'Besi beton (polos)' => 56,
                        'Cerocok Bakau Ø 8-10 cm Pj 4 Meter' => 22,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 0.3],
                    ]
                ],
                'PONDASI POT TIPE MENARA TINGGI 1 METER' => [
                    'materials' => [
                        'Galian Tanah Biasa Max Kedalaman 1 m\'' => 0.9,
                        'Cerocok Bakau Ø 8-10 cm Pj 4 Meter' => 22,
                        'PIPA PVC ∅14""' => 0.9,
                        'Gorong-gorong Diameter 1 Meter' => 1,
                        'Beton K-175' => 1,
                        'Besi beton (polos)' => 56,
                        'Bekisting' => 5.5,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1],
                    ]
                ],
                'PONDASI POT TIPE MENARA TINGGI 2 METER' => [
                    'materials' => [
                        'Galian Tanah Biasa Max Kedalaman 1 m\'' => 0.9,
                        'Cerocok Bakau Ø 8-10 cm Pj 4 Meter' => 36,
                        'PIPA PVC ∅14""' => 1.8,
                        'Gorong-gorong Diameter 1 Meter' => 1,
                        'Gorong-gorong Diameter 0,8 Meter' => 1,
                        'Beton K-175' => 1.3,
                        'Besi beton (polos)' => 59,
                        'Bekisting' => 2.4,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 1.3],
                    ]
                ],
                'PONDASI POT TIPE MENARA TINGGI 3 METER' => [
                    'materials' => [
                        'Galian Tanah Biasa Max Kedalaman 1 m\'' => 0.9,
                        'Cerocok Bakau Ø 8-10 cm Pj 4 Meter' => 36,
                        'PIPA PVC ∅14""' => 1.3,
                        'Gorong-gorong Diameter 1 Meter' => 1,
                        'Gorong-gorong Diameter 0,8 Meter' => 1,
                        'Gorong-gorong Diameter 0,6 Meter' => 1,
                        'Beton K-175' => 1.3,
                        'Besi beton (polos)' => 59,
                        'Bekisting' => 2.4,
                        'Pasir Urug' => 0.1,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0.5],
                        ['name' => 'Tukang', 'quantity' => 0.5],
                        ['name' => 'Pekerja', 'quantity' => 2],
                    ]
                ],
                'Tiang Pancang Khusus Untuk Tiang Besi (Gambut/Lumpur)' => [
                    'materials' => [
                        'Pembersihan lapangan' => 0,
                        'Cross Arm UNP 100x50x5x1000 mm (Hot dip galvanis)' => 2,
                        'Klem/Band Pole 10"' => 0,
                        'Bolt & Nut M16x300 + Washer Galvanis' => 2,
                        'Galian Tanah Pondasi' => 1.6,
                        'Cor Beton 1:3:5 Lantai Kerja Pondasi' => 0.1,
                        'Besi beton (polos)' => 6.7,
                        'Cor Beton Pondasi 1: 2:3 + Bekisting' => 0.6,
                        'Pengurugan tanah' => 0,
                        'Kayu Uber Diameter 6" 4 Mtr' => 5,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 1],
                        ['name' => 'Tukang Listrik', 'quantity' => 2],
                        ['name' => 'Pekerja', 'quantity' => 2],
                    ]
                ],
                'Tiang Pancang Khusus Tanah Gambut U/ Tiang Beton Single, Cor Beton 1:2:3 (1.02 m3)' => [
                    'materials' => [
                        'Cross Arm UNP 100x50x5x1000 mm (Hot dip galvanis)' => 2,
                        'Klemp/Band Pole 10"' => 0,
                        'Bolt & Nut M16x300 + Washer Galvanis' => 2,
                        'Semen (50 kg)' => 7.1,
                        'Kerikil' => 0.3,
                        'Pasir Beton' => 0.5,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 0.6,
                        'Kawat Pengikat' => 0,
                        'Paku Biasa 2" - 5"' => 0.8,
                        'Plywood tebal 9 mm' => 0.6,
                        'Cerocok Bakau Ø 8-10 cm Pj 4 Meter' => 10,
                        'Besi Beton 10 mm' => 3,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 1],
                        ['name' => 'Tukang', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 3],
                    ]
                ],
                'Tiang Pancang Khusus Tanah Gambut U/ Tiang Beton Portal, Cor Beton 1:2:3 (2.38 m3)' => [
                    'materials' => [
                        'Cross Arm UNP 100x50x5x2400 mm (Hot dip galvanis)' => 2,
                        'Klemp/Band Pole 10"' => 0,
                        'Bolt & Nut M16x300 + Washer Galvanis' => 4,
                        'Semen (50 kg)' => 17,
                        'Kerikil' => 0.8,
                        'Pasir Beton' => 1.2,
                        'Seng Plat BJLS Galvalum tb 0,5 mm' => 1.3,
                        'Kawat Pengikat' => 0,
                        'Paku Biasa 2" - 5"' => 1.6,
                        'Plywood tebal 9 mm' => 1,
                        'Cerocok Bakau Ø 8-10 cm Pj 4 Meter' => 22,
                        'Besi Beton 10 mm' => 3,
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0.1],
                        ['name' => 'Tukang', 'quantity' => 0.6],
                        ['name' => 'Pekerja', 'quantity' => 3.9],
                    ]
                ],
                'Pemasangan Pengaman PHB / Panel TR Outdoor' => [
                    'materials' => [
                        'Pipa Galvanise 3"panjang 1,2 mtr 4 bh' => 0.8,
                        'Besi beton Ø 10 mm panjang 0,4 mtr 8 buah' => 3.9,
                        'Cor beton 1 : 2 : 3 + bekisting' => 0.3,
                        'Cat minyak warna kuning' => 0,
                        'Cat minyak warna hitam' => 0,
                        'Kuas' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 0.3],
                    ]
                ],
                'Penyambungan Tiang Besi 14 M - Tiang Besi 26 mtr ( Portal )' => [
                    'materials' => [
                        'Tiang Besi 14 Meter - 350 daN' => 1,
                        'Tiang Besi 12 Meter - 200 daN' => 1,
                        'Sewa Peralatan Las' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 1],
                        ['name' => 'Tukang Listrik', 'quantity' => 1],
                        ['name' => 'Pekerja', 'quantity' => 4],
                    ]
                ],
                'Penyambungan Tiang Besi 14 M - Tiang Besi 25 mtr ( Portal )' => [
                    'materials' => [
                        'Tiang Besi 14 Meter - 350 daN' => 1,
                        'Tiang Besi 11 Meter - 200 daN' => 1,
                        'Sewa Peralatan Las' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 1],
                        ['name' => 'Tukang Listrik', 'quantity' => 1],
                        ['name' => 'Pekerja', 'quantity' => 4],
                    ]
                ],
                'Penyambungan Tiang Besi 14 M - Tiang Besi 23 mtr ( Portal )' => [
                    'materials' => [
                        'Tiang Besi 14 Meter - 350 daN' => 1,
                        'Tiang Besi 9 Meter - 200 daN' => 1,
                        'Sewa Peralatan Las' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 1],
                        ['name' => 'Tukang Listrik', 'quantity' => 1],
                        ['name' => 'Pekerja', 'quantity' => 4],
                    ]
                ],
                'Pemasangan Batu Miring u/ Pondasi Tiang Portal Ganda (Batu Gunung)' => [
                    'materials' => [
                        'Pembersihan 1 M2 Lapangan dan Peralatan' => 16,
                        'Galian Struktur dengan kedalaman 0 -0.5 meter' => 4.5,
                        'Pengurugan tanah' => 13,
                        'Pemadatan Tanah per 20 Cm' => 13,
                        'Pasang Pondasi batu Kali adk 1pc : 3 ps' => 5.6,
                        'Cor lantai tb=15cm Trap turap' => 2.2
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0.5],
                        ['name' => 'Tukang', 'quantity' => 2],
                        ['name' => 'Pekerja', 'quantity' => 2.5],
                    ]
                ],
                'Pemb. Pondasi + Manset Daerah Pesisir (Cerocok Kayu)' => [
                    'materials' => [
                        // Pekerjaan Pemancangan Kayu
                        'Cerocok kayu Bakau Ø 3 " panjang 4-5 mter' => 10,
                        'Cerocok Ø 6" panjang 2-3 mter' => 1,
                        // Pekerjaan Pengecoran Tapak Pondasi Tiang
                        'Galian tanah 100x100x15cm' => 0.2,
                        'Beton 1:2:3 lantai Pondasi 100x100x30cm' => 0.3,
                        'Besi beton (polos)' => 2.5,
                        'Papan Kayu Kamper bekisting' => 2,
                        'Kayu 5/7 Bekisting' => 1,
                        'Paku 2"' => 1.2,
                        // Pekerjaan Pengecoran Manset Tiang
                        'Cor Beton 1:2:3 uk.50x50x350cm' => 0.9,
                        'Galvanized Steel Wire 40mm' => 5,
                        'Staal Draad Clamp' => 10,
                        'Papan Bekisting lebar 15cm panjang 4 meter' => 12,
                        'Kayu 5/7 Bekisting' => 6,
                        'Finishing' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang', 'quantity' => 0.5],
                        ['name' => 'Pekerja', 'quantity' => 2],
                    ]
                ],
                'PONDASI KHUSUS RAWA GAMBUT (TIANG PANCANG/MINI PILE)' => [
                    'materials' => [
                        // Pekerjaan Pondasi
                        'Pemancangan Mini Pile' => 21,
                        'Lantai Kerja' => 0,
                        'Kayu BUlat' => 8,
                        'Papan Gelagar' => 16,
                        'Poor / Pile Cap' => 0,
                        'Semen' => 550,
                        'Pasir' => 0.9,
                        'Split' => 0.8,
                        'Besi Ø 12 mm' => 90,
                        'Papan Bekisting' => 4,
                        'Kayu 5/7 untuk Bekisting' => 7,
                        'Paku 2 inchi' => 1,
                        'Kawat (pengikat)' => 1,
                        'SELONGSONG BETON' => 0,
                        'Besi Ø 8 mm' => 19,
                        'MOBILISASI Dan DEMOBILISASI' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang', 'quantity' => 1],
                        ['name' => 'Pekerja', 'quantity' => 2],
                    ]
                ],
                'Pas. Tiang Beton 9 Meter - 200 daN :' => [
                    'materials' => [
                        'Tiang Beton 9 Meter - 200 daN' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 1.3],
                    ]
                ],
                'Pas. Tiang Beton 11 Meter - 200 daN :' => [
                    'materials' => [
                        'Tiang Beton 11 Meter - 200 daN' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 1.7],
                    ]
                ],
                'Pas. Tiang Beton 12 Meter - 350 daN :' => [
                    'materials' => [
                        'Tiang Beton 12 Meter - 350 daN' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 2],
                    ]
                ],
                'Pas. Tiang Beton 13 Meter - 350 daN :' => [
                    'materials' => [
                        'Tiang Beton 13 Meter - 350 daN' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 2.3],
                    ]
                ],
                'Pas. Tiang Beton 14 Meter - 350 daN :' => [
                    'materials' => [
                        'Tiang Beton 14 Meter - 350 daN' => 1
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 2.7],
                    ]
                ],
                'Pembenahan Tiang Miring besi 9 M - 200 daN' => [
                    'materials' => [
                        'Tiang Besi 9 Meter - 200 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1]
                    ]
                ],
                'Pembenahan Tiang Miring besi 11 M - 200 daN' => [
                    'materials' => [
                        'Tiang Besi 11 Meter - 200 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.1],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1]
                    ]
                ],
                'Pembenahan Tiang Miring besi 12 M - 200 daN' => [
                    'materials' => [
                        'Tiang Besi 12 Meter - 200 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.2]
                    ]
                ],
                'Pembenahan Tiang Miring besi 13 M - 350 daN' => [
                    'materials' => [
                        'Tiang Besi 13 Meter - 350 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.2]
                    ]
                ],
                'Pembenahan Tiang Miring besi 14 M - 350 daN' => [
                    'materials' => [
                        'Tiang Besi 14 Meter - 350 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.3]
                    ]
                ],
                'Pembenahan Tiang Miring beton 9 M - 200 daN' => [
                    'materials' => [
                        'Tiang Beton 9 Meter - 200 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.1],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.1],
                        ['name' => 'Pekerja', 'quantity' => 0.1]
                    ]
                ],
                'Pembenahan Tiang Miring beton 11 M - 200 daN' => [
                    'materials' => [
                        'Tiang Beton 11 Meter - 200 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.2]
                    ]
                ],
                'Pembenahan Tiang Miring beton 12 M - 350 daN' => [
                    'materials' => [
                        'Tiang Beton 12 Meter - 350 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.2]
                    ]
                ],
                'Pembenahan Tiang Miring beton 13 M - 350 daN' => [
                    'materials' => [
                        'Tiang Beton 13 Meter - 350 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.2],
                        ['name' => 'Pekerja', 'quantity' => 0.3]
                    ]
                ],
                'Pembenahan Tiang Miring beton 14 M - 350 daN' => [
                    'materials' => [
                        'Tiang Beton 14 Meter - 350 daN' => 1,
                    ],
                    'labors' => [
                        // Jasas Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 0.3]
                    ]
                ],
                'Konstruksi Verlungstuck (VS) dengan Pipa 3 Meter' => [
                    'materials' => [
                        'Pipa Galvanized 3" @ 3 mtr' => 1,
                        'Double Beugel komplit bolt Galvanis' => 3
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.3],
                        ['name' => 'Pekerja', 'quantity' => 0.2],
                    ]
                ],
                'Konstruksi Verlungstuck (VS) dengan Pipa 6 Meter' => [
                    'materials' => [
                        'Pipa Galvanized 3" @ 6 mtr' => 1,
                        'Double Beugel komplit bolt Galvanis' => 3
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.4],
                        ['name' => 'Pekerja', 'quantity' => 0.2],
                    ]
                ],
                'Konstruksi Verlungstuck (VS) dengan Cross Arm (UNP) 2 Meter' => [
                    'materials' => [
                        'Cross Arm UNP 100x50x5x2000 mm (Hot dip galvanis)' => 2,
                        'Bolt & Nut M16x400 + Washer Galvanis' => 3
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.2],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.4],
                        ['name' => 'Pekerja', 'quantity' => 0.2]
                    ]
                ],
                'Konstruksi Verlungstuck (VS) dengan Cross Arm (UNP) 3 Meter' => [
                    'materials' => [
                        'Cross Arm UNP 100x50x5x3000 mm (Hot dip galvanis)' => 2,
                        'Bolt & Nut M16x400 + Washer Galvanis' => 4
                    ],
                    'labors' => [
                        // Jasa Konstruksi
                        ['name' => 'Kepala Tukang Listrik / Mandor', 'quantity' => 0.3],
                        ['name' => 'Tukang Listrik', 'quantity' => 0.5],
                        ['name' => 'Pekerja', 'quantity' => 0.3]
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
