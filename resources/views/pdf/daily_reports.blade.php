<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Harian</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 0; padding: 10px; }
        table { width: 100%; border-collapse: collapse !important; margin: 0; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; vertical-align: top; word-wrap: break-word; }
        .page-break { page-break-after: always; }
        .main-table { width: 100%; border-collapse: collapse; }
        
        /* Utility Classes */
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .main-header { font-weight: bold; text-transform: uppercase; }
        .vertical-header { writing-mode: vertical-rl; font-weight: bold; }
        .title-large { font-size: 16px; text-align: center; vertical-align: middle; }
        
        /* Column Widths */
        .col-no { width: 30px; text-align: center; vertical-align: middle; }
        .col-small { width: 40px; text-align: center; }
        .col-medium { width: 40px; text-align: center; vertical-align: middle; }
        
        /* Evidence Section */
        .evidence-title { text-align: left; font-size: 12px; font-weight: bold; margin-top: 15px; margin-bottom: 5px; text-decoration: underline; color: #333; }
        
        /* Debug Box Style (Hanya muncul jika error) */
        .debug-box { background: #ffe6e6; color: #cc0000; padding: 4px; font-size: 7px; font-family: monospace; border: 1px solid #ffcccc; overflow-wrap: break-word; }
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
            function getSmartBase64Image($dbPath) {
                if (empty($dbPath)) return null;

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

    @forelse ($reports as $report)
        <div class="report-container">

            {{-- HEADER UTAMA --}}
            <table class="main-table">
                <colgroup><col span="4"><col span="5"><col span="4"><col span="4"></colgroup>
                <thead>
                    <tr>
                        <th colspan="4" class="main-header title-large">LAPORAN HARIAN</th>
                        <th colspan="5">
                            <p style="margin:0;">PROYEK: <strong>{{ $report->project->job_name ?? 'N/A' }}</strong></p>
                            <p style="margin:0;">LOKASI: <strong>{{ $report->project->location ?? '-' }}</strong></p>
                        </th>
                        <th colspan="4" rowspan="2">
                            <p style="margin:0;"><strong>KONTRAKTOR PELAKSANA:</strong></p><br>
                            @php
                                // Logo biasanya ada di root public, jadi panggil langsung
                                $logoData = getSmartBase64Image('prisan_banner.jpg');
                            @endphp
                            @if(isset($logoData['src']))
                                <img src="{{ $logoData['src'] }}" height="30px" width="180px">
                            @else
                                <small>(Logo Missing)</small>
                            @endif
                        </th>
                        <th colspan="4" rowspan="2">
                            <p style="margin:0;"><strong>PENGAWAS: .....</strong></p>
                        </th>
                    </tr>
                    <tr>
                        <th colspan="4">Tanggal: {{ $report->report_date ? \Carbon\Carbon::parse($report->report_date)->translatedFormat('d/m/Y') : '-' }}</th>
                        <th colspan="5">
                            Lampiran: 
                            @php
                                $hasLampiran = false;
                                $p = is_string($report->pictures) ? json_decode($report->pictures, true) : $report->pictures;
                                $a = is_string($report->attachments) ? json_decode($report->attachments, true) : $report->attachments;
                                if (!empty($p) || !empty($a)) $hasLampiran = true;
                                if (!$hasLampiran && !empty($report->workActivities)) {
                                    foreach ($report->workActivities as $act) {
                                        $d = is_string($act->realization_docs_path) ? json_decode($act->realization_docs_path, true) : $act->realization_docs_path;
                                        if (!empty($d)) { $hasLampiran = true; break; }
                                    }
                                }
                            @endphp
                            {{ $hasLampiran ? 'ADA' : 'TIDAK ADA' }}
                        </th>
                    </tr>
                </thead>
            </table>

            {{-- BODY TABEL --}}
            <table class="main-table compact-row">
                <colgroup>
                    <col class="col-no"><col><col><col class="col-small"><col class="col-small">
                    <col><col><col class="col-medium"><col class="col-medium">
                    <col><col><col class="col-medium"><col class="col-medium">
                    <col><col><col class="col-medium"><col class="col-medium">
                </colgroup>
                <thead>
                    <tr class="main-header">
                        <th rowspan="2" class="col-no">No.</th>
                        <th rowspan="2" class="text-center">KEAHLIAN TENAGA KERJA</th>
                        <th colspan="2" class="text-center">JUMLAH</th>
                        <th colspan="3" rowspan="2" class="text-center">PEKERJAAN HARI INI</th>
                        <th rowspan="2" class="vertical-header col-medium">VOL</th>
                        <th rowspan="2" class="vertical-header col-medium">SAT</th>
                        <th colspan="2" class="text-center">PENGADAAN BAHAN</th>
                        <th rowspan="2" class="vertical-header col-medium">VOL</th>
                        <th rowspan="2" class="vertical-header col-medium">SAT</th>
                        <th colspan="2" class="text-center">PENGADAAN ALAT</th>
                        <th rowspan="2" class="vertical-header col-medium">VOL</th>
                        <th rowspan="2" class="vertical-header col-medium">SAT</th>
                    </tr>
                    <tr class="main-header">
                        <th class="col-small">SIANG</th>
                        <th class="col-small">MALAM</th>
                        <th colspan="2" class="text-center">JENIS BAHAN</th>
                        <th colspan="2" class="text-center">JENIS ALAT</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $roles = $teamRoleList->values();
                        $activities = collect($report->workActivities ?? []);
                        $maxRows = max($roles->count(), $activities->count());
                    @endphp

                    @if ($maxRows === 0)
                        <tr><td colspan="17" class="text-center" style="padding:10px">- Tidak ada data -</td></tr>
                    @else
                        @for ($i = 0; $i < $maxRows; $i++)
                            <tr>
                                {{-- Tenaga Kerja --}}
                                @if (isset($roles[$i]))
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>{{ strtoupper($roles[$i]->role) }}</td>
                                    <td class="text-center">{{ $roles[$i]->count }}</td>
                                    <td class="text-center">N/A</td>
                                @else
                                    <td></td><td></td><td></td><td></td>
                                @endif

                                {{-- Aktivitas --}}
                                @php $act = $activities[$i] ?? null; @endphp
                                @if ($act)
                                    <td colspan="3">{{ ($act->workItem->sub_work_name ?? '') ? '- ' . $act->workItem->sub_work_name : '' }}</td>
                                    <td class="text-center">{{ $act->realized_volume ?? '-' }}</td>
                                    <td class="text-center">{{ $act->workItem->unit ?? 'Sat' }}</td>
                                @else
                                    <td colspan="3"></td><td></td><td></td>
                                @endif
                                
                                <td colspan="2">-</td><td>-</td><td>-</td>
                                <td colspan="2">-</td><td>-</td><td>-</td>
                            </tr>
                        @endfor
                    @endif

                    {{-- FOOTER INFO --}}
                    <tr>
                        <td colspan="4" class="font-bold">KETERANGAN:</td>
                        <td colspan="5" class="text-center font-bold">INSTRUKSI/CATATAN SUPERVISOR</td>
                        <td colspan="4" class="font-bold">KEADAAN CUACA:</td>
                        <td colspan="4" class="font-bold">DIBUAT OLEH: KONTRAKTOR</td>
                    </tr>

                    <tr>
                        <td colspan="4" rowspan="2">
                            @php
                                $dur = '-';
                                if ($report->start_time && $report->end_time) {
                                    $tm = \Carbon\Carbon::parse($report->start_time)->diffInMinutes(\Carbon\Carbon::parse($report->end_time));
                                    $dur = floor($tm / 60) . '.' . str_pad($tm % 60, 2, '0', STR_PAD_LEFT);
                                }
                            @endphp
                            <p style="margin:0">JAM KERJA SIANG: {{ $dur }} Jam</p>
                            <p style="margin:0">JAM KERJA MALAM: - Jam</p>
                            <p style="margin:0">DARI JAM: {{ $report->start_time ? substr($report->start_time,0,5) : '-' }} - {{ $report->end_time ? substr($report->end_time,0,5) : '-' }}</p>
                        </td>

                        <td colspan="5" rowspan="2">
                            <p style="margin:0">{{ $report->notes ?? '-' }}</p>
                        </td>

                        <td colspan="4" rowspan="2">
                            @php
                                $w = $report->weather;
                                if (is_string($w) && (str_starts_with($w, '{') || str_starts_with($w, '['))) $w = json_decode($w, true);
                            @endphp
                            <p style="margin:0">PAGI: {{ is_array($w) ? ($w['pagi'] ?? '-') : $w }}</p>
                            <p style="margin:0">SIANG: {{ is_array($w) ? ($w['siang'] ?? '-') : $w }}</p>
                            <p style="margin:0">SORE: {{ is_array($w) ? ($w['sore'] ?? '-') : $w }}</p>
                        </td>

                        {{-- TTD PROJECT MANAGER --}}
                        <td colspan="4">
                            @php
                                $pmName = '-'; $pmPos = 'Kontraktor'; $pmSignInfo = null;
                                if ($report->project->projectManager) {
                                    $pmUser = $report->project->projectManager;
                                    $pmName = $pmUser->name;
                                    $pmPos = 'Project Manager';
                                    if (!empty($pmUser->signature)) {
                                        $pmSignInfo = getSmartBase64Image($pmUser->signature);
                                    }
                                } else {
                                    $pmName = $report->submittedBy->name ?? '-';
                                }
                            @endphp
                            <p style="margin:0">NAMA: {{ $pmName }}</p>
                            <p style="margin:0">JABATAN: {{ $pmPos }}</p>
                            <p style="margin:0">TANDA TANGAN:</p>
                            
                            <div style="height: 40px; text-align: left; margin-top: 5px;">
                                @if(isset($pmSignInfo['src']))
                                    <img src="{{ $pmSignInfo['src'] }}" style="max-height: 40px; width: auto;">
                                @elseif(isset($pmSignInfo['error']))
                                    <div class="debug-box">Err: {{ basename($pmUser->signature) }}</div>
                                @else
                                    <br>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <tr>
                        {{-- TTD SUPERVISOR --}}
                        <td colspan="4">
                            <strong>DISETUJUI OLEH: PENGAWAS</strong>
                            <p style="margin:0">NAMA: {{ $report->supervisor_name ?? '................' }}</p>
                            <p style="margin:0">JABATAN: {{ $report->supervisor_position ?? '................' }}</p>
                            <p style="margin:0">TANDA TANGAN:</p>
                            
                            @php
                                $spvSignInfo = null;
                                if (!empty($report->supervisor_signature)) {
                                    $spvSignInfo = getSmartBase64Image($report->supervisor_signature);
                                }
                            @endphp

                            <div style="height: 40px; text-align: left; margin-top: 5px;">
                                @if(isset($spvSignInfo['src']))
                                    <img src="{{ $spvSignInfo['src'] }}" style="max-height: 40px; width: auto;">
                                @elseif(isset($spvSignInfo['error']))
                                    <div class="debug-box">Err: {{ basename($report->supervisor_signature) }}</div>
                                @else
                                    <br>
                                @endif
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>

        {{-- ================================================================= --}}
        {{--                        HALAMAN LAMPIRAN                           --}}
        {{-- ================================================================= --}}
        
        @php
            $briefingImages = [];
            $workImages = [];

            // Collect Briefing Images
            $rawBriefing = is_string($report->pictures) ? json_decode($report->pictures, true) : $report->pictures;
            if ($rawBriefing) {
                foreach ($rawBriefing as $pic) {
                    if (preg_match('/\.(jpg|jpeg|png)$/i', $pic)) $briefingImages[] = $pic;
                }
            }

            // Collect Work Images
            if (!empty($report->workActivities)) {
                foreach ($report->workActivities as $act) {
                    $docs = is_string($act->realization_docs_path) ? json_decode($act->realization_docs_path, true) : $act->realization_docs_path;
                    if ($docs) {
                        foreach ($docs as $doc) {
                            if (preg_match('/\.(jpg|jpeg|png)$/i', $doc)) $workImages[] = $doc;
                        }
                    }
                }
            }

            $sections = [
                ['title' => '1. DOKUMENTASI UMUM / BRIEFING', 'imgs' => $briefingImages],
                ['title' => '2. DOKUMENTASI REALISASI PEKERJAAN', 'imgs' => $workImages]
            ];
            
            $hasAny = count($briefingImages) > 0 || count($workImages) > 0;
        @endphp

        @if ($hasAny)
            <div class="page-break"></div>
            <div style="margin-top: 10px;">
                <p style="text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 20px;">
                    E. LAMPIRAN DOKUMENTASI (EVIDENCE)
                </p>

                @foreach ($sections as $sec)
                    @if (count($sec['imgs']) > 0)
                        <div class="evidence-title">{{ $sec['title'] }}</div>
                        
                        <table style="width: 100%; border: 0;">
                            @foreach (array_chunk($sec['imgs'], 2) as $row)
                                <tr>
                                    @foreach ($row as $imgPath)
                                        @php
                                            $imgInfo = getSmartBase64Image($imgPath);
                                        @endphp

                                        <td style="width: 50%; padding: 5px; border: 0; text-align: center;">
                                            <div style="border: 1px solid #ccc; padding: 5px;">
                                                @if (isset($imgInfo['src']))
                                                    <img src="{{ $imgInfo['src'] }}" style="max-width: 100%; max-height: 220px; display: block; margin: auto;">
                                                @else
                                                    {{-- Debug Box Detail --}}
                                                    <div class="debug-box">
                                                        <strong>FAILED</strong><br>
                                                        DB: {{ basename($imgPath) }}<br>
                                                        {{ $imgInfo['error'] ?? '' }}
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                    @endforeach
                                    @if (count($row) < 2) <td style="width: 50%; border: 0;"></td> @endif
                                </tr>
                            @endforeach
                        </table>
                    @endif
                @endforeach
            </div>
        @endif

        @if (!$loop->last) <div class="page-break"></div> @endif
    @empty
        <p class="text-center font-bold">Tidak ada data.</p>
    @endforelse
</body>
</html>