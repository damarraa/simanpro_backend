<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Report</title>
    <style>
        /* ===== GLOBAL RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 9px;
            line-height: 1.2;
            color: #000;
            background: #fff;
            padding: 15px;
        }

        .container {
            width: 100%;
            max-width: 100%;
        }

        /* ===== TYPOGRAPHY ===== */
        .report-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 12px;
            padding: 3px 0;
            letter-spacing: 0.5px;
        }

        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .font-small { font-size: 8px; }

        /* ===== PROJECT INFO TABLE ===== */
        .info-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 2px 3px;
            vertical-align: top;
            white-space: nowrap;
            border: none;
            font-size: 9px;
        }

        .info-table td:first-child {
            width: 60px;
            font-weight: 500;
        }

        /* ===== MAIN REPORT TABLE ===== */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 1px solid #000;
        }

        .main-table th {
            border: 1px solid #000;
            padding: 3px 2px;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            background-color: #f0f0f0;
            font-size: 8px;
            text-transform: uppercase;
            line-height: 1.1;
        }

        .main-table td {
            border: 1px solid #000;
            padding: 3px 2px;
            font-size: 9px;
            vertical-align: middle;
            line-height: 1.2;
        }

        /* ===== COLUMN WIDTHS ===== */
        .col-no { width: 8px; }           /* Kolom NO - sangat kecil */
        .col-uraian { width: 200px; }      /* Kolom URAIAN - sangat lebar */
        .col-sat { width: 15px; }          /* Kolom SAT - kecil */
        .col-material { width: 40px; }
        .col-jasa { width: 40px; }
        .col-fisik { width: 30px; }
        .col-harga { width: 40px; }

        /* Cell specific styles */
        .cell-no { text-align: center; }
        .cell-uraian { text-align: left; padding-left: 4px; }
        .cell-sat { text-align: center; }
        .cell-number { text-align: right; padding-right: 4px; }
        .cell-total { text-align: right; padding-right: 4px; font-weight: bold; }

        /* ===== BACKGROUND COLORS ===== */
        .bg-category {
            background-color: #e8e8e8;
            font-weight: bold;
        }

        .bg-item {
            background-color: #f9f9f9;
        }

        .bg-subtotal {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .bg-grandtotal {
            background-color: #e0e0e0;
            font-weight: bold;
        }

        /* ===== BORDERS ===== */
        .border-top-bold {
            border-top: 2px solid #000 !important;
        }

        .border-bottom-bold {
            border-bottom: 2px solid #000 !important;
        }

        /* ===== TEXT FORMATTING ===== */
        .text-ellipsis {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .text-wrap {
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* ===== SIGNATURE SECTION ===== */
        .signature-section {
            margin-top: 25px;
            page-break-inside: avoid;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .signature-table td {
            width: 33.33%;
            vertical-align: top;
            padding: 0 10px;
            text-align: center;
            font-size: 9px;
        }

        .signature-title {
            font-weight: bold;
            margin-bottom: 3px;
        }

        .signature-img-container {
            height: 45px;
            margin: 8px 0 5px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .signature-img {
            max-height: 40px;
            max-width: 120px;
            object-fit: contain;
        }

        .signature-line {
            margin-top: 25px;
            padding-top: 8px;
            border-top: 1px solid #000;
            display: inline-block;
            width: 160px;
        }

        .signature-name {
            margin-top: 3px;
            font-weight: 500;
        }

        /* ===== PRINT OPTIMIZATION ===== */
        @media print {
            body {
                padding: 10px;
                font-size: 8px;
            }
            
            .container {
                width: 100%;
            }
            
            .report-title {
                font-size: 12px;
                margin-bottom: 8px;
            }
            
            .main-table th {
                font-size: 7px;
                padding: 2px 1px;
            }
            
            .main-table td {
                font-size: 8px;
                padding: 2px 1px;
            }
            
            /* Adjust column widths for print */
            .col-no { width: 8px; }
            .col-uraian { width: 180px; }
            .col-sat { width: 14px; }
            .col-material { width: 35px; }
            .col-jasa { width: 35px; }
            .col-fisik { width: 25px; }
            .col-harga { width: 35px; }
            
            .signature-section {
                margin-top: 20px;
            }
            
            .signature-line {
                width: 140px;
                margin-top: 20px;
            }
            
            .signature-img-container {
                height: 40px;
            }
        }

        /* ===== NUMBER FORMATTING ===== */
        .number {
            font-family: 'Consolas', 'Monaco', monospace;
            letter-spacing: -0.3px;
        }

        /* ===== UTILITY CLASSES ===== */
        .mb-1 { margin-bottom: 4px; }
        .mt-2 { margin-top: 8px; }
        .p-1 { padding: 2px; }
        .p-2 { padding: 4px; }
        
        /* ===== HEADER SPANNING ===== */
        .header-spanner {
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>

<body>
    {{-- ===== HELPER FUNCTIONS ===== --}}
    @php
        if (!function_exists('getSmartBase64Image')) {
            function getSmartBase64Image($dbPath) {
                if (empty($dbPath)) return null;

                // Clean path
                $cleanPath = ltrim($dbPath, '/');
                $foundPath = null;
                $attemptedPaths = [];

                // Candidate paths (priority order)
                $candidates = [
                    public_path('storage/' . $cleanPath),
                    base_path('public_html/storage/' . $cleanPath),
                    public_path($cleanPath),
                    storage_path('app/public/' . $cleanPath),
                ];

                // Check each path
                foreach ($candidates as $path) {
                    $attemptedPaths[] = $path;
                    if (file_exists($path) && !is_dir($path)) {
                        $foundPath = $path;
                        break;
                    }
                }

                // If not found
                if (!$foundPath) {
                    $debugMsg = "Not Found. Tried: " . $attemptedPaths[0];
                    return ['error' => $debugMsg, 'full_log' => $attemptedPaths];
                }

                // Convert to Base64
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

        // Format number function
        // function formatNumber($number, $decimals = 0) {
        //     return number_format($number, $decimals, ',', '.');
        // }

        function formatVolume($number, $maxDecimals = 3) {
            if ($number === null) return '-';

            // Jika integer, tampilkan tanpa desimal
            if (floor($number) == $number) {
                return number_format($number, 0, ',', '.');
            }

            // Jika decimal, tampilkan tanpa trailing zero
            return rtrim(
                rtrim(number_format($number, $maxDecimals, ',', '.'), '0'),
                ','
            );
        }

        function toFloat($value) {
            if ($value === null || $value === '') return 0;

            // Kalau string berformat "1.234.567"
            if (is_string($value)) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            }

            return (float) $value;
        }
    @endphp

    <div class="container">
        {{-- ===== REPORT TITLE ===== --}}
        <div class="report-title">
            LAPORAN PELAKSANAAN KONTRAK
        </div>

        {{-- ===== PROJECT INFORMATION ===== --}}
        <table class="info-table">
            <tr>
                <td>SPBJ No.</td>
                <td>: {{ $project->contract_num ?? '-' }}</td>
            </tr>
            <tr>
                <td style="width: 60px;">Tanggal</td>
                <td>: {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->translatedFormat('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <td>Lokasi</td>
                <td colspan="3">: {{ $project->location ?? '-' }}</td>
            </tr>
        </table>

        {{-- ===== MAIN REPORT TABLE ===== --}}
        <table class="main-table">
            {{-- TABLE HEADER --}}
            <thead>
                <tr>
                    <th rowspan="3" class="col-no">NO</th>
                    <th rowspan="3" class="col-uraian">URAIAN PEKERJAAN</th>
                    <th rowspan="3" class="col-sat">SAT</th>
                    <th colspan="2">HARGA SATUAN</th>
                    <th colspan="2">KONTRAK</th>
                    <th colspan="2">REALISASI</th>
                    <th colspan="2">KERJA TAMBAH</th>
                    <th colspan="2">KERJA KURANG</th>
                </tr>
                <tr>
                    <th class="col-material">MATERIAL</th>
                    <th class="col-jasa">JASA / PEMASANGAN</th>
                    <th class="col-fisik">FISIK</th>
                    <th class="col-harga">HARGA</th>
                    <th class="col-fisik">FISIK</th>
                    <th class="col-harga">HARGA</th>
                    <th class="col-fisik">FISIK</th>
                    <th class="col-harga">HARGA</th>
                    <th class="col-fisik">FISIK</th>
                    <th class="col-harga">HARGA</th>
                </tr>
                <tr class="font-small">
                    <th>(Rp)</th>
                    <th>(Rp)</th>
                    <th></th>
                    <th>(Rp)</th>
                    <th></th>
                    <th>(Rp)</th>
                    <th></th>
                    <th>(Rp)</th>
                    <th></th>
                    <th>(Rp)</th>
                </tr>
            </thead>
            
            {{-- TABLE BODY --}}
            <tbody>
                @php
                    // ===== GRAND TOTAL VALUE =====
                    $grandContractValue = 0;
                    $grandRealValue = 0;
                    $grandExtraValue = 0;
                    $grandMinusValue = 0;

                    // ===== GRAND TOTAL VOLUME =====
                    $grandContractVolume = 0;
                    $grandRealVolume = 0;
                    $grandExtraVolume = 0;
                    $grandMinusVolume = 0;
                @endphp

                @forelse($categories as $category)
                    {{-- CATEGORY HEADER ROW --}}
                    <tr class="bg-category">
                        <td class="cell-no">{{ $category->code }}</td>
                        <td class="cell-uraian text-wrap" colspan="12">
                            {{ strtoupper($category->name) }}
                        </td>
                    </tr>

                    {{-- CATEGORY ITEMS --}}
                    @foreach($category->items as $i => $item)
                        <tr class="bg-item">
                            <td class="cell-no">{{ $i + 1 }}</td>
                            <td class="cell-uraian text-wrap">{{ $item->name }}</td>
                            <td class="cell-sat">{{ $item->unit }}</td>
                            
                            {{-- Harga Satuan --}}
                            <td class="cell-number number">{{ formatVolume($item->material_price) }}</td>
                            <td class="cell-number number">{{ formatVolume($item->service_price) }}</td>
                            
                            {{-- Kontrak --}}
                            <td class="cell-number">{{ formatVolume($item->contract_volume) }}</td>
                            <td class="cell-number number">{{ formatVolume($item->contract_value) }}</td>
                            
                            {{-- Realisasi --}}
                            <td class="cell-number">{{ formatVolume($item->realization_volume) }}</td>
                            <td class="cell-number number">{{ formatVolume($item->realization_value) }}</td>
                            
                            {{-- Kerja Tambah --}}
                            <td class="cell-number">{{ formatVolume($item->extra_volume) }}</td>
                            <td class="cell-number number">{{ formatVolume($item->extra_value) }}</td>
                            
                            {{-- Kerja Kurang --}}
                            <td class="cell-number">{{ formatVolume($item->minus_volume) }}</td>
                            <td class="cell-number number">{{ formatVolume($item->minus_value) }}</td>
                        </tr>
                    @endforeach

                    @php
                        // Calculate category subtotals
                        $subContractValue = $category->items->sum(
                            fn ($item) => toFloat($item->contract_value)
                        );

                        $subRealValue = $category->items->sum(
                            fn ($item) => toFloat($item->realization_value)
                        );

                        $subExtraValue = $category->items->sum(
                            fn ($item) => toFloat($item->extra_value)
                        );

                        $subMinusValue = $category->items->sum(
                            fn ($item) => toFloat(value: $item->minus_value)
                        );

                        // ===== SUBTOTAL PER CATEGORY =====
                        $subContractVolume = $category->items->sum(
                            fn ($item) => (float) $item->contract_volume
                        );

                        $subRealVolume = $category->items->sum(
                            fn ($item) => (float) $item->realization_volume
                        );

                        $subExtraVolume = $category->items->sum(
                            fn ($item) => (float) $item->extra_volume
                        );

                        $subMinusVolume = $category->items->sum(
                            fn ($item) => (float) $item->minus_volume
                        );

                        // $subContractValue = $category->items->sum('contract_value');
                        // $subRealValue = $category->items->sum('realization_value');
                        // $subExtraValue = $category->items->sum('extra_value');
                        // $subMinusValue = $category->items->sum('minus_value');
                        
                        // Add to grand value totals
                        $grandContractValue += $subContractValue;
                        $grandRealValue += $subRealValue;
                        $grandExtraValue += $subExtraValue;
                        $grandMinusValue += $subMinusValue;

                        // Add to grand volume totals
                        $grandContractVolume += $subContractVolume;
                        $grandRealVolume += $subRealVolume;
                        $grandExtraVolume += $subExtraVolume;
                        $grandMinusVolume += $subMinusVolume;
                    @endphp

                    {{-- CATEGORY SUBTOTAL ROW --}}
                    <tr class="bg-subtotal">
                        <td colspan="3" class="cell-uraian text-center">
                            SUB JUMLAH {{ $category->code }}
                        </td>
                        <td class="cell-number">-</td>
                        <td class="cell-number">-</td>
                        <td class="cell-total number">{{ formatVolume($subContractVolume) }}</td>
                        <td class="cell-total number">{{ formatVolume($subContractValue) }}</td>
                        <td class="cell-total number">{{ formatVolume($subRealVolume) }}</td>
                        <td class="cell-total number">{{ formatVolume($subRealValue) }}</td>
                        <td class="cell-total number">{{ formatVolume($subExtraVolume) }}</td>
                        <td class="cell-total number">{{ formatVolume($subExtraValue) }}</td>
                        <td class="cell-total number">{{ formatVolume($subMinusVolume) }}</td>
                        <td class="cell-total number">{{ formatVolume($subMinusValue) }}</td>
                    </tr>

                @empty
                    {{-- EMPTY STATE --}}
                    <tr>
                        <td colspan="13" class="text-center p-2">
                            Belum ada item pekerjaan.
                        </td>
                    </tr>
                @endforelse

                {{-- GRAND TOTAL ROW --}}
                <tr class="bg-grandtotal border-top-bold">
                    <td colspan="3" class="cell-uraian text-center">
                        TOTAL KESELURUHAN
                    </td>
                    <td class="cell-number">-</td>
                    <td class="cell-number">-</td>
                    <td class="cell-total number">{{ formatVolume($grandContractVolume) }}</td>
                    <td class="cell-total number">{{ formatVolume($grandContractValue) }}</td>
                    <td class="cell-total number">{{ formatVolume($grandRealVolume) }}</td>
                    <td class="cell-total number">{{ formatVolume($grandRealValue) }}</td>
                    <td class="cell-total number">{{ formatVolume($grandExtraVolume) }}</td>
                    <td class="cell-total number">{{ formatVolume($grandExtraValue) }}</td>
                    <td class="cell-total number">{{ formatVolume($grandMinusVolume) }}</td>
                    <td class="cell-total number">{{ formatVolume($grandMinusValue) }}</td>
                </tr>
            </tbody>
        </table>

        {{-- ===== SIGNATURE SECTION ===== --}}
        <div class="signature-section">
            <table class="signature-table">
                <tr>
                    {{-- Konsultan Pengawas --}}
                    <td>
                        <div class="signature-title">Disetujui Oleh,</div>
                        <div class="font-bold">Konsultan Pengawas</div>
                        <div class="signature-img-container">
                            {{-- Signature image placeholder --}}
                        </div>
                        <div class="signature-line"></div>
                        <div class="signature-name">(...................................)</div>
                    </td>
                    
                    {{-- Direksi Teknis --}}
                    <td>
                        <div class="signature-title">Diperiksa Oleh,</div>
                        <div class="font-bold">Direksi Teknis</div>
                        <div class="signature-img-container">
                            {{-- Signature image placeholder --}}
                        </div>
                        <div class="signature-line"></div>
                        <div class="signature-name">(...................................)</div>
                    </td>
                    
                    {{-- Kontraktor Pelaksana --}}
                    <td>
                        <div class="signature-title">Dibuat Oleh,</div>
                        <div>Kontraktor Pelaksana</div>
                        <div class="font-bold">PT Prisan Artha Lestari</div>
                        
                        @php
                            // Get Project Manager data
                            $pmName = '-';
                            $pmSignInfo = null;
                            
                            if ($project->projectManager) {
                                $pmUser = $project->projectManager;
                                $pmName = $pmUser->name;
                                
                                if (!empty($pmUser->signature)) {
                                    $pmSignInfo = getSmartBase64Image($pmUser->signature);
                                }
                            }
                        @endphp
                        
                        {{-- Signature Image --}}
                        <div class="signature-img-container">
                            @if(isset($pmSignInfo['src']))
                                <img src="{{ $pmSignInfo['src'] }}" 
                                     class="signature-img" 
                                     alt="Tanda Tangan Project Manager">
                            @endif
                        </div>
                        
                        {{-- Name and Position --}}
                        <div class="font-bold" style="text-decoration: underline; margin-top: 2px;">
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