<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 100%;
            background: white;
        }

        .report-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 15px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 11px;
        }

        .info-table td {
            padding: 2px;
            vertical-align: top;
        }

        .list-clean {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .list-clean li {
            padding: 1px 0;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 4px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .main-table th {
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            background-color: #f0f0f0; /* Sedikit abu untuk header */
        }

        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .bg-gray { background-color: #eaeaea; }

        /* Lebar Kolom Proporsional */
        .col-no { width: 25px; }
        .col-uraian { width: auto; }
        .col-sat { width: 35px; }
        .col-angka { width: 60px; } /* Sedikit diperlebar */
        .col-bobot { width: 45px; }
        .col-progress { width: 50px; }
    </style>
</head>

<body>
    {{--
    =================================================================
    HELPER LOGIC: PATH HUNTER (UPDATED FOR /STORAGE PREFIX)
    =================================================================
    --}}
    @php
        if (!function_exists('getSmartBase64Image')) {
            function getSmartBase64Image($dbPath)
            {
                if (empty($dbPath))
                    return null;

                // 1. Bersihkan path
                $cleanPath = ltrim($dbPath, '/');
                $foundPath = null;
                $attemptedPaths = [];

                // 2. DAFTAR KANDIDAT PATH (Updated Logic)
                $candidates = [
                    // PRIORITAS 1: Cek dengan prefix 'storage/' di folder public
                    // Ini untuk menangani data 'daily-reports/...' yang butuh 'public/storage/daily-reports/...'
                    public_path('storage/' . $cleanPath),

                    // PRIORITAS 2: Cek di Public HTML biasa (untuk cPanel yang path-nya mungkin beda)
                    base_path('public_html/storage/' . $cleanPath),

                    // PRIORITAS 3: Cek langsung (siapa tahu path DB sudah ada string 'storage'-nya)
                    public_path($cleanPath),

                    // PRIORITAS 4: Cek path fisik storage (tanpa lewat public)
                    storage_path('app/public/' . $cleanPath),
                ];

                // 3. Loop cek file
                foreach ($candidates as $path) {
                    $attemptedPaths[] = $path;
                    if (file_exists($path) && !is_dir($path)) {
                        $foundPath = $path;
                        break;
                    }
                }

                // 4. Jika tidak ketemu
                if (!$foundPath) {
                    // Tampilkan path Prioritas 1 agar mudah didebug
                    $debugMsg = "Not Found. Tried: " . $attemptedPaths[0];
                    return ['error' => $debugMsg, 'full_log' => $attemptedPaths];
                }

                // 5. Konversi ke Base64
                try {
                    $type = pathinfo($foundPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($foundPath);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                    return ['src' => $base64];
                } catch (\Exception $e) {
                    return ['error' => 'Read Error: ' . $e->getMessage()];
                }
            }
        }
    @endphp

    <div class="container">
        
        <div class="report-title">
            LAPORAN BULANAN
        </div>

        {{-- HEADER INFO --}}
        <table class="info-table">
            <tr>
                <td style="width: 50%;">
                    <ul class="list-clean">
                        <li>Pekerjaan: {{ $project->job_name ?? '-' }}</li>
                        <li>Lokasi: {{ $project->location ?? '-' }}</li>
                        <li>Sumber Dana: {{ $project->fund_source ?? '-' }}</li>
                        <li>No. Kontrak: {{ $project->contract_num ?? '-' }}</li>
                        <li>Tanggal Kontrak: {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->translatedFormat('d F Y') : '-' }}</li>
                        <li>Nilai Kontrak: Rp {{ number_format($project->contract_value ?? 0, 0, ',', '.') }}</li>
                    </ul>
                </td>
                <td style="width: 50%;">
                    <ul class="list-clean" style="margin-left: 20px;">
                        <li>Bulan Ke-: {{ $weekNumber ?? '-' }}</li>
                        <li>Hari / Tanggal: {{ now()->translatedFormat('l, d F Y') }}</li>
                        <li>Periode: {{ $periodStart ?? '-' }} s/d {{ $periodEnd ?? '-' }}</li>
                        <li>Kontraktor Pelaksana: {{ $project->projectManager->name ?? '-' }}</li>
                        <li>Konsultan Pengawas: {{ $project->teamMembers->where('role', 'consultant')->first()->user->name ?? '-' }}</li>
                    </ul>
                </td>
            </tr>
        </table>

        {{-- TABEL UTAMA --}}
        <table class="main-table">
            <thead>
                <tr>
                    <th rowspan="2" class="col-no">NO</th>
                    <th rowspan="2" class="col-uraian">URAIAN PEKERJAAN</th>
                    <th rowspan="2" class="col-sat">SAT</th>
                    
                    {{-- KONTRAK --}}
                    <th rowspan="2" class="col-angka">VOLUME</th>
                    <th rowspan="2" class="col-bobot">BOBOT (%)</th>
                    
                    {{-- MINGGU LALU --}}
                    <th colspan="2">KEMAJUAN BULAN LALU</th>
                    
                    {{-- MINGGU INI --}}
                    <th colspan="2">KEMAJUAN BULAN INI</th>
                    
                    {{-- S/D MINGGU INI --}}
                    <th colspan="2">KEMAJUAN S/D BULAN INI</th>
                    
                    <th rowspan="2" class="col-progress">PROGRESS (%)</th>
                </tr>

                <tr>
                    {{-- Sub Header --}}
                    <th class="col-angka">VOLUME</th>
                    <th class="col-bobot">BOBOT</th>
                    
                    <th class="col-angka">VOLUME</th>
                    <th class="col-bobot">BOBOT</th>
                    
                    <th class="col-angka">VOLUME</th>
                    <th class="col-bobot">BOBOT</th>
                </tr>
            </thead>
            
            <tbody>                
                @php 
                    // Inisialisasi Grand Total Variable
                    $grandTotalBobot = 0;
                    $grandLastWeight = 0;
                    $grandCurrWeight = 0;
                    $grandTotalWeight = 0;
                    $grandProgress = 0; // Secara logika, ini sama dengan grandTotalWeight jika total bobot 100%
                @endphp

                @forelse($categories as $categoryIndex => $category)
                    {{-- BARIS KATEGORI --}}
                    <tr class="bg-gray">
                        <td class="font-bold text-center">{{ $category->code }}</td> 
                        <td class="font-bold" colspan="11">{{ $category->name }}</td> 
                    </tr>

                    @foreach($category->items as $index => $item)
                        {{-- BARIS ITEM PEKERJAAN --}}
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td class="text-center">{{ $item->unit }}</td>
                            
                            {{-- Data Kontrak --}}
                            <td class="text-right">{{ number_format($item->volume_contract, 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($item->weight_contract, 2, ',', '.') }}%</td>
                                                        
                            {{-- Minggu Lalu --}}
                            <td class="text-right">{{ number_format($item->last_period_vol, 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($item->last_period_weight, 2, ',', '.') }}%</td>

                            {{-- Minggu Ini --}}
                            <td class="text-right">{{ number_format($item->current_period_vol, 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($item->current_period_weight, 2, ',', '.') }}%</td>

                            {{-- S/D Minggu Ini --}}
                            <td class="text-right font-bold">{{ number_format($item->total_vol, 2, ',', '.') }}</td>
                            <td class="text-right font-bold">{{ number_format($item->total_weight, 2, ',', '.') }}%</td>

                            {{-- Progress Fisik (%) --}}
                            <td class="text-right">
                                {{ number_format($item->progress_percent, 2, ',', '.') }}%
                            </td>
                        </tr>
                    @endforeach

                    {{-- BARIS SUBTOTAL PER KATEGORI --}}
                    @php
                        // Hitung Subtotal menggunakan Collection Method (Lebih Bersih)
                        $subBobot = $category->items->sum('weight_contract');
                        $subLastWeight = $category->items->sum('last_week_weight');
                        $subCurrWeight = $category->items->sum('current_week_weight');
                        $subTotalWeight = $category->items->sum('total_weight');
                        
                        // Tambahkan ke Grand Total
                        $grandTotalBobot += $subBobot;
                        $grandLastWeight += $subLastWeight;
                        $grandCurrWeight += $subCurrWeight;
                        $grandTotalWeight += $subTotalWeight;
                    @endphp

                    <tr class="font-bold bg-gray">
                        <td colspan="3" class="text-right">JUMLAH SUB TOTAL {{ $category->code }}</td>
                        
                        {{-- Subtotal Kontrak --}}
                        <td class="text-right">-</td> 
                        <td class="text-right">{{ number_format($subBobot, 2, ',', '.') }}%</td>
                        
                        {{-- Subtotal Lalu --}}
                        <td class="text-right">-</td>
                        <td class="text-right">{{ number_format($subLastWeight, 2, ',', '.') }}%</td>

                        {{-- Subtotal Ini --}}
                        <td class="text-right">-</td> 
                        <td class="text-right">{{ number_format($subCurrWeight, 2, ',', '.') }}%</td>

                        {{-- Subtotal S/D Ini --}}
                        <td class="text-right">-</td>
                        <td class="text-right">{{ number_format($subTotalWeight, 2, ',', '.') }}%</td>
                        
                        {{-- Progress Kategori (Sama dengan Bobot Kumulatif jika dilihat dari kacamata project) --}}
                        <td class="text-right">{{ number_format($subTotalWeight, 2, ',', '.') }}%</td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="12" class="text-center p-4">Belum ada item pekerjaan.</td>
                    </tr>
                @endforelse

                {{-- BARIS GRAND TOTAL --}}
                <tr class="font-bold" style="border-top: 2px solid #000;">
                    <td colspan="3" class="text-center">TOTAL KESELURUHAN</td>
                    
                    <td class="text-right">-</td>
                    <td class="text-right">{{ number_format($grandTotalBobot, 2, ',', '.') }}%</td> {{-- Seharusnya mendekati 100% --}}

                    <td class="text-right">-</td>
                    <td class="text-right">{{ number_format($grandLastWeight, 2, ',', '.') }}%</td>

                    <td class="text-right">-</td>
                    <td class="text-right">{{ number_format($grandCurrWeight, 2, ',', '.') }}%</td>

                    <td class="text-right">-</td>
                    <td class="text-right">{{ number_format($grandTotalWeight, 2, ',', '.') }}%</td>

                    <td class="text-right">{{ number_format($grandTotalWeight, 2, ',', '.') }}%</td>
                </tr>

            </tbody>
        </table>

        {{-- FOOTER TANDA TANGAN --}}
        <div style="margin-top: 30px; page-break-inside: avoid;">
            <table style="width: 100%; text-align: center; font-size: 11px;">
                <tr>
                    <td style="width: 33%;">
                        Disetujui Oleh,<br>
                        <strong>Konsultan Pengawas</strong>
                        <br><br><br><br><br>
                        (...................................)
                    </td>
                    <td style="width: 33%;">
                        Diperiksa Oleh,<br>
                        <strong>Direksi Teknis</strong>
                        <br><br><br><br><br>
                        (...................................)
                    </td>
                    <td style="width: 33%;">
                        Dibuat Oleh,<br>
                        Kontraktor Pelaksana<br>
                        <strong>PT Prisan Artha Lestari</strong>

                        @php
                            // Logic Mengambil Data PM
                            $pmName = '-';
                            $pmSignInfo = null;

                            // Cek Project Manager
                            if ($project->projectManager) {
                                $pmUser = $project->projectManager;
                                $pmName = $pmUser->name;
                                
                                // Proses Gambar Tanda Tangan
                                if (!empty($pmUser->signature)) {
                                    $pmSignInfo = getSmartBase64Image($pmUser->signature);
                                }
                            } 
                            // Fallback jika tidak ada PM assign (misal ambil dari user login/pembuat report)
                            // Disini kita biarkan '-' jika kosong karena ini Weekly Report level Project
                        @endphp

                        {{-- Area Tanda Tangan (Gambar) --}}
                        <div style="height: 50px; margin-top: 10px; margin-bottom: 5px; display: flex; align-items: center; justify-content: center;">
                            @if(isset($pmSignInfo['src']))
                                <img src="{{ $pmSignInfo['src'] }}" style="max-height: 50px; width: auto; display: inline-block;">
                            @else
                                <br><br>
                            @endif
                        </div>

                        {{-- Nama & Jabatan --}}
                        <div style="text-decoration: underline; font-weight: bold;">
                            {{ strtoupper($pmName) }}
                        </div>
                        <div>Project Manager</div>
                    </td>
                </tr>
            </table>
        </div>

    </div>
</body>
</html>