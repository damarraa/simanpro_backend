<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>PDO - {{ $pdo->no_pdo }}</title>
    <style>
        @page {
            size: A4;
            margin: 20mm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 11pt;
            color: #222;
        }

        /* Utilities */
        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .page-break {
            page-break-after: always;
        }

        /* Debug Box */
        .debug-box {
            background: #ffe6e6;
            color: #b30000;
            font-size: 10px;
            font-family: monospace;
            padding: 10px;
            border: 1px solid red;
            text-align: left;
            margin-top: 10px;
            white-space: pre-wrap;
        }

        /* Header Styles */
        .header {
            display: table;
            width: 100%;
            padding-bottom: 8px;
            border-bottom: 1.5px solid #111;
            margin-bottom: 8px;
        }

        .logo-cell {
            width: 300px;
            vertical-align: middle;
        }

        /* Lebar disesuaikan agar muat */
        .logo {
            width: 300px;
            height: 60px;
            object-fit: contain;
        }

        .company-cell {
            vertical-align: middle;
            padding-left: 10px;
        }

        .company h1 {
            font-size: 14pt;
            margin: 0;
            text-transform: uppercase;
        }

        .company p {
            margin: 2px 0;
            font-size: 11pt;
        }

        /* Title */
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 13pt;
            text-transform: uppercase;
            margin: 14px 0;
            text-decoration: underline;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10pt;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: middle;
        }

        table th {
            background: #f4f4f4;
            text-align: center;
            font-weight: bold;
        }

        .meta-table th,
        .meta-table td {
            border: none !important;
            padding: 2px 5px;
        }

        .rejected-row {
            color: #888;
            /* Warna abu-abu */
            text-decoration: line-through;
            /* Coret */
        }

        .rejected-label {
            color: red;
            font-size: 8pt;
            text-decoration: none !important;
            /* Label jangan dicoret */
            display: inline-block;
            /* Agar properti text-decoration reset bekerja */
            font-weight: bold;
        }

        /* Signatures */
        .sign-row {
            display: table;
            width: 100%;
            margin-top: 30px;
            border: 1px solid #000;
        }

        .sign-box {
            display: table-cell;
            width: 33.33%;
            vertical-align: bottom;
            text-align: center;
            padding: 10px;
            border-right: 1px solid #000;
        }

        .sign-box:last-child {
            border-right: none;
        }

        .sign-title {
            font-weight: bold;
            margin-bottom: 30px;
            display: block;
            text-transform: uppercase;
            font-size: 10pt;
        }

        .signature-wrapper {
            height: 70px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-bottom: 5px;
        }

        .signature-img {
            max-height: 70px;
            max-width: 100%;
            object-fit: contain;
        }

        .date-place {
            text-align: right;
            margin-top: 10px;
            margin-bottom: 10px;
            font-size: 11pt;
        }

        .footnote {
            font-size: 9pt;
            margin-top: 14px;
            color: #555;
            font-style: italic;
        }

        /* Evidence Section */
        .evidence-header {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            font-size: 12pt;
        }

        .evidence-container {
            text-align: center;
            border: 1px solid #ccc;
            padding: 10px;
            min-height: 200px;
        }

        .evidence-img-large {
            max-width: 100%;
            max-height: 800px;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>

<body>
    {{-- HELPER FUNCTION --}}
    @php
        if (!function_exists('getSmartBase64Image')) {
            function getSmartBase64Image($dbPath)
            {
                $logs = [];
                if (empty($dbPath))
                    return ['error' => 'Path Empty', 'logs' => ['DB Path is empty']];

                $logs[] = "DB: " . $dbPath;
                $pathOnly = parse_url($dbPath, PHP_URL_PATH);
                $cleanPath = ltrim($pathOnly, '/');

                $candidates = [];

                // 1. Cek Root Public (Untuk logo atau file di root public)
                $candidates['Public Root'] = public_path($cleanPath);

                // 2. Cek Public Storage (Symlink)
                if (strpos($cleanPath, 'storage/') === 0) {
                    $candidates['Public Storage Direct'] = public_path($cleanPath);
                } else {
                    $candidates['Public Storage Add Prefix'] = public_path('storage/' . $cleanPath);
                }

                // 3. Cek Real Storage
                $storageRelative = preg_replace('/^storage\//', '', $cleanPath);
                $candidates['Real Storage'] = storage_path('app/public/' . $storageRelative);

                // 4. Fallback Hosting
                $candidates['Public HTML'] = base_path('public_html/storage/' . $storageRelative);

                $foundPath = null;
                foreach ($candidates as $label => $candidate) {
                    if (file_exists($candidate) && !is_dir($candidate)) {
                        $foundPath = $candidate;
                        $logs[] = "FOUND at $label: $candidate";
                        break;
                    }
                    $logs[] = "MISS at $label: $candidate";
                }

                if (!$foundPath) {
                    // Try URL Fallback
                    try {
                        $urlPath = strpos($cleanPath, 'storage/') !== 0 ? 'storage/' . $cleanPath : $cleanPath;
                        $fullUrl = asset($urlPath);
                        $logs[] = "Trying URL: $fullUrl";

                        $arrContextOptions = ["ssl" => ["verify_peer" => false, "verify_peer_name" => false]];
                        $data = @file_get_contents($fullUrl, false, stream_context_create($arrContextOptions));

                        if ($data) {
                            $type = pathinfo($fullUrl, PATHINFO_EXTENSION) ?: 'jpeg';
                            return ['src' => 'data:image/' . $type . ';base64,' . base64_encode($data)];
                        }
                    } catch (\Exception $e) {
                        $logs[] = "URL Error: " . $e->getMessage();
                    }

                    return ['error' => 'Not Found', 'logs' => $logs];
                }

                // Process Local
                try {
                    $type = pathinfo($foundPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($foundPath);
                    return ['src' => 'data:image/' . $type . ';base64,' . base64_encode($data)];
                } catch (\Exception $e) {
                    return ['error' => $e->getMessage(), 'logs' => $logs];
                }
            }
        }

        if (!function_exists('toRupiah')) {
            function toRupiah($value)
            {
                return 'Rp ' . number_format($value, 0, ',', '.');
            }
        }
    @endphp

    {{-- HALAMAN 1 --}}
    <div class="header">
        @php
            // KHUSUS LOGO: Gunakan Logic Simple dari referensi Peminjaman Alat
            // Agar dijamin tampil tanpa masuk logika complex
            $logoPath = public_path('prisan_banner.jpg');
            $logoBase64 = '';
            if (file_exists($logoPath)) {
                $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
                $logoData = file_get_contents($logoPath);
                $logoBase64 = 'data:image/' . $logoType . ';base64,' . base64_encode($logoData);
            }
        @endphp

        <div style="display: table-row;">
            <div class="logo-cell" style="display: table-cell;">
                @if ($logoBase64)
                    <img src="{{ $logoBase64 }}" class="logo" alt="PT Prisan Artha Lestari">
                @else
                    {{-- Fallback jika logo fisik hilang --}}
                    <div style="border:1px dashed #ccc; padding:10px; font-size:10px; color:red;">
                        Logo Missing: {{ basename($logoPath) }}
                    </div>
                @endif
            </div>
            <div class="company-cell" style="display: table-cell;">
                <div class="company">
                    <h1>PT Prisan Artha Lestari</h1>
                    <p>Jl. Tanjung Datuk No 145 A Pekanbaru</p>
                    <p>Phone: (0761) - 25494</p>
                </div>
            </div>
        </div>
    </div>

    <div class="title">PERMINTAAN BIAYA OPERASIONAL (PDO)</div>

    <table class="meta-table" style="border: none; margin-bottom: 20px;">
        <tr>
            <td style="width: 15%">No. PDO</td>
            <td style="width: 2%">:</td>
            <td style="width: 33%"><strong>{{ $pdo->no_pdo }}</strong></td>
            <td style="width: 15%">Proyek</td>
            <td style="width: 2%">:</td>
            <td>{{ $pdo->project->job_name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::parse($pdo->tgl_pdo)->translatedFormat('d F Y') }}</td>
            <td>Lokasi</td>
            <td>:</td>
            <td>{{ $pdo->project->location ?? '-' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 35%">Uraian</th>
                <th style="width: 8%">Vol</th>
                <th style="width: 10%">Sat</th>
                <th style="width: 20%">Harga Satuan</th>
                <th style="width: 22%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pdo->items as $index => $item)
                @php 
                    $isRejected = $item->status === 'REJECTED'; 
                @endphp
                <tr class="{{ $isRejected ? 'rejected-row' : '' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        {{ $item->uraian }}
                        @if($isRejected)
                             <br><span class="rejected-label">(DITOLAK)</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->volume }}</td>
                    <td class="text-center">{{ $item->satuan }}</td>
                    <td class="text-right">{{ toRupiah($item->harga_satuan) }}</td>
                    <td class="text-right">{{ toRupiah($item->jumlah) }}</td>
                </tr>
            @endforeach
            <tr style="background-color: #f9f9f9;">
                <td colspan="5" class="text-right font-bold">TOTAL JUMLAH</td>
                <td class="text-right font-bold">{{ toRupiah($pdo->total_jumlah) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="date-place">
        Pekanbaru, {{ \Carbon\Carbon::parse($pdo->tgl_pdo)->translatedFormat('d F Y') }}
    </div>

    <div class="sign-row">
        {{-- Pemohon --}}
        <div class="sign-box">
            <span class="sign-title">Diajukan Oleh</span>
            <div class="signature-wrapper">
                @php $pemohonInfo = getSmartBase64Image($pdo->pemohon->signature ?? null); @endphp
                @if (isset($pemohonInfo['src']))
                    <img src="{{ $pemohonInfo['src'] }}" class="signature-img">
                @endif
            </div>
            <strong>{{ $pdo->pemohon->name ?? 'User Terhapus' }}</strong><br>
            <span style="font-size: 9pt;">{{ $pdo->pemohon->job_title ?? 'Project Manager' }}</span>
        </div>

        {{-- Pemeriksa --}}
        <div class="sign-box">
            <span class="sign-title">Diperiksa Oleh</span>
            <div class="signature-wrapper">
                @php $pemeriksaInfo = getSmartBase64Image($pdo->pemeriksa->signature ?? null); @endphp
                @if ($pdo->pemeriksa_id && isset($pemeriksaInfo['src']))
                    <img src="{{ $pemeriksaInfo['src'] }}" class="signature-img">
                @endif
            </div>
            <strong>{{ $pdo->pemeriksa->name ?? '( ..................... )' }}</strong><br>
            <span style="font-size: 9pt;">Finance / Admin</span>
        </div>

        {{-- Penyetuju --}}
        <div class="sign-box">
            <span class="sign-title">Disetujui Oleh</span>
            <div class="signature-wrapper">
                @php $direkturInfo = getSmartBase64Image($pdo->direktur->signature ?? null); @endphp
                @if ($pdo->direktur_id && isset($direkturInfo['src']))
                    <img src="{{ $direkturInfo['src'] }}" class="signature-img">
                @endif
            </div>
            <strong>{{ $pdo->direktur->name ?? '( ..................... )' }}</strong><br>
            <span style="font-size: 9pt;">Direktur Utama</span>
        </div>
    </div>

    <div class="footnote">
        * Dokumen ini dibuat otomatis oleh Simanpro.
        @if(!empty($pdo->eviden_bon_path)) Lampiran bukti tersedia pada halaman selanjutnya. @endif
    </div>

    {{-- HALAMAN 2: LAMPIRAN --}}

    @if (!empty($pdo->eviden_bon_path))
        <div class="page-break"></div>

        <div class="evidence-header">
            LAMPIRAN BUKTI TRANSAKSI (BON)
        </div>

        @php
            $evidencePaths = json_decode($pdo->eviden_bon_path, true);
            if (!is_array($evidencePaths)) {
                $evidencePaths = [$pdo->eviden_bon_path];
            }
        @endphp

        @foreach ($evidencePaths as $index => $path)
            <div class="evidence-container" style="margin-bottom: 20px;">
                @php
                    $evidenceInfo = getSmartBase64Image($path);
                @endphp

                @if (isset($evidenceInfo['src']))
                    <img src="{{ $evidenceInfo['src'] }}" class="evidence-img-large">
                    <p class="text-center" style="font-size: 9pt; margin-top: 5px;">
                        Lampiran #{{ $index + 1 }}
                    </p>
                @else
                    <div class="debug-box">
                        <strong>ERROR Load Image #{{ $index + 1 }}:</strong><br>
                        Path: {{ $path }}<br>
                        @foreach ($evidenceInfo['logs'] ?? [] as $log)
                            > {{ $log }} <br>
                        @endforeach
                    </div>
                @endif
            </div>
            @if (!$loop->last)
                <div style="margin-bottom: 30px; border-bottom: 1px dashed #ccc;"></div>
            @endif
        @endforeach

    @endif

</body>

</html>