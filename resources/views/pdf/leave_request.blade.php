<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Cuti - {{ $leaveRequest->user->name }}</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: "Times New Roman", serif; font-size: 11pt; color: #222; }

        /* --- STYLES DARI PDO (Header & Layout) --- */
        .header { display: table; width: 100%; padding-bottom: 8px; border-bottom: 1.5px solid #111; margin-bottom: 8px; }
        .logo-cell { width: 300px; vertical-align: middle; display: table-cell; }
        .logo { width: 300px; height: 60px; object-fit: contain; }
        .company-cell { vertical-align: middle; padding-left: 10px; display: table-cell; }
        .company h1 { font-size: 14pt; margin: 0; text-transform: uppercase; }
        .company p { margin: 2px 0; font-size: 11pt; }
        
        /* Title Style */
        .doc-title { text-align: center; font-weight: bold; font-size: 13pt; text-transform: uppercase; margin: 20px 0; text-decoration: underline; }

        /* Utilities */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        .page-break { page-break-after: always; }

        /* Tabel Biodata & Detail */
        .info-table { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .info-table td { padding: 4px; vertical-align: top; }
        .label { width: 160px; font-weight: bold; }
        .colon { width: 10px; }

        /* Kotak Status */
        .status-box { padding: 8px 15px; border: 1px solid #000; display: inline-block; font-weight: bold; text-transform: uppercase; font-size: 10pt; }
        .status-approved { background-color: #dff0d8; border-color: #d6e9c6; color: #3c763d; }
        .status-rejected { background-color: #f2dede; border-color: #ebccd1; color: #a94442; }
        .status-pending { background-color: #fcf8e3; border-color: #faebcc; color: #8a6d3b; }

        /* Tanda Tangan (Mengikuti style PDO tapi disesuaikan layoutnya) */
        .sign-row { display: table; width: 100%; margin-top: 40px; border: 1px solid #000; }
        .sign-box { display: table-cell; width: 50%; vertical-align: bottom; text-align: center; padding: 10px; border-right: 1px solid #000; }
        .sign-box:last-child { border-right: none; }
        .sign-title { font-weight: bold; margin-bottom: 30px; display: block; text-transform: uppercase; font-size: 10pt; }
        .signature-wrapper { height: 70px; display: flex; align-items: flex-end; justify-content: center; margin-bottom: 5px; }
        .signature-img { max-height: 70px; max-width: 100%; object-fit: contain; }

        .date-place { text-align: right; margin-top: 10px; margin-bottom: 10px; font-size: 11pt; }
        .footnote { font-size: 9pt; margin-top: 14px; color: #555; font-style: italic; }

        /* Lampiran */
        .attachment-img { max-width: 100%; max-height: 500px; border: 1px solid #ccc; margin-top: 10px; display: block; margin-left: auto; margin-right: auto; }
        .debug-box { background: #ffe6e6; color: #b30000; font-size: 10px; font-family: monospace; padding: 10px; border: 1px solid red; text-align: left; }
    </style>
</head>
<body>
    {{-- HELPER FUNCTION (Sama seperti PDO) --}}
    @php
        if (!function_exists('getSmartBase64Image')) {
            function getSmartBase64Image($dbPath) {
                $logs = []; 
                if (empty($dbPath)) return ['error' => 'Path Empty', 'logs' => ['DB Path is empty']];

                $pathOnly = parse_url($dbPath, PHP_URL_PATH);
                $cleanPath = ltrim($pathOnly, '/'); 
                
                // Urutan prioritas pencarian file
                $candidates = [
                    'Public Root' => public_path($cleanPath),
                    'Public Storage Direct' => (strpos($cleanPath, 'storage/') === 0) ? public_path($cleanPath) : public_path('storage/' . $cleanPath),
                    'Real Storage' => storage_path('app/public/' . preg_replace('/^storage\//', '', $cleanPath))
                ];

                $foundPath = null;
                foreach ($candidates as $label => $candidate) {
                    if (file_exists($candidate) && !is_dir($candidate)) {
                        $foundPath = $candidate;
                        break;
                    }
                }

                if ($foundPath) {
                    try {
                        $type = pathinfo($foundPath, PATHINFO_EXTENSION);
                        $data = file_get_contents($foundPath);
                        return ['src' => 'data:image/' . $type . ';base64,' . base64_encode($data)];
                    } catch (\Exception $e) { return ['error' => $e->getMessage()]; }
                }
                
                // Fallback URL jika local file gagal
                try {
                   $fullUrl = asset($cleanPath);
                   $arrContextOptions = ["ssl" => ["verify_peer" => false, "verify_peer_name" => false]];
                   $data = @file_get_contents($fullUrl, false, stream_context_create($arrContextOptions));
                   if ($data) {
                       $type = pathinfo($fullUrl, PATHINFO_EXTENSION) ?: 'jpeg';
                       return ['src' => 'data:image/' . $type . ';base64,' . base64_encode($data)];
                   }
                } catch (\Exception $e) {}

                return ['error' => 'Not Found', 'logs' => $logs];
            }
        }

        if (!function_exists('toRupiah')) {
            function toRupiah($value) {
                return 'Rp ' . number_format($value, 0, ',', '.');
            }
        }
    @endphp

    {{-- HEADER (KOP SURAT) --}}
    <div class="header">
        @php
            $logoPath = public_path('prisan_banner.jpg');
            $logoBase64 = '';
            if (file_exists($logoPath)) {
                $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
                $logoData = file_get_contents($logoPath);
                $logoBase64 = 'data:image/' . $logoType . ';base64,' . base64_encode($logoData);
            }
        @endphp

        <div style="display: table-row;">
            <div class="logo-cell">
                @if ($logoBase64)
                    <img src="{{ $logoBase64 }}" class="logo" alt="PT Prisan Artha Lestari">
                @else
                    <div style="border:1px dashed #ccc; padding:10px; font-size:10px; color:red;">
                        Logo Missing: {{ basename($logoPath) }}
                    </div>
                @endif
            </div>
            <div class="company-cell">
                <div class="company">
                    <h1>PT Prisan Artha Lestari</h1>
                    <p>Jl. Tanjung Datuk No 145 A Pekanbaru</p>
                    <p>Phone: (0761) - 25494</p>
                </div>
            </div>
        </div>
    </div>

    <div class="doc-title">FORMULIR PENGAJUAN CUTI / IZIN</div>

    {{-- 1. Identitas Karyawan --}}
    <table class="info-table">
        <tr>
            <td class="label">Nama Karyawan</td>
            <td class="colon">:</td>
            <td><strong>{{ $leaveRequest->user->name }}</strong></td>
        </tr>
        <tr>
            <td class="label">NIP / ID</td>
            <td class="colon">:</td>
            <td>{{ $leaveRequest->user->employee_id ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Departemen</td>
            <td class="colon">:</td>
            <td>{{ $leaveRequest->user->department->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Jabatan</td>
            <td class="colon">:</td>
            <td>{{ $leaveRequest->user->job_title ?? '-' }}</td>
        </tr>
    </table>

    <hr style="border: 0.5px solid #ccc; margin-bottom: 15px;">

    {{-- 2. Detail Cuti --}}
    <table class="info-table">
        <tr>
            <td class="label">Jenis Pengajuan</td>
            <td class="colon">:</td>
            <td class="uppercase">{{ $leaveRequest->type }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td class="colon">:</td>
            <td>
                {{ \Carbon\Carbon::parse($leaveRequest->start_date)->translatedFormat('d F Y') }}
                s/d
                {{ \Carbon\Carbon::parse($leaveRequest->end_date)->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr>
            <td class="label">Durasi</td>
            <td class="colon">:</td>
            <td>{{ $leaveRequest->days_count }} Hari Kerja</td>
        </tr>
        <tr>
            <td class="label">Alasan / Keterangan</td>
            <td class="colon">:</td>
            <td>
                <em>"{{ $leaveRequest->reason }}"</em>
            </td>
        </tr>
    </table>

    {{-- 3. Status Persetujuan --}}
    <div style="margin-top: 20px; border: 1px solid #000; padding: 15px;">
        <div style="margin-bottom: 5px; font-weight: bold;">STATUS PENGAJUAN:</div>
        
        @if($leaveRequest->status == 'Approved')
            <span class="status-box status-approved">DISETUJUI</span>
            <div style="margin-top: 10px; font-size: 10pt;">
                Disetujui oleh: <strong>{{ $leaveRequest->approver->name ?? 'Admin/HR' }}</strong><br>
                Pada tanggal: {{ \Carbon\Carbon::parse($leaveRequest->approved_at)->translatedFormat('d F Y H:i') }}
            </div>
        @elseif($leaveRequest->status == 'Rejected')
            <span class="status-box status-rejected">DITOLAK</span>
            <div style="margin-top: 10px; font-size: 10pt;">
                Ditolak oleh: <strong>{{ $leaveRequest->approver->name ?? 'Admin/HR' }}</strong><br>
                Alasan: <span style="color: red;">{{ $leaveRequest->rejection_reason }}</span>
            </div>
        @else
            <span class="status-box status-pending">MENUNGGU PERSETUJUAN</span>
        @endif
    </div>

    {{-- 4. Tanda Tangan --}}
    <div class="date-place">
        Pekanbaru, {{ \Carbon\Carbon::parse($leaveRequest->created_at)->translatedFormat('d F Y') }}
    </div>

    <div class="sign-row">
        {{-- Kolom Pemohon --}}
        <div class="sign-box">
            <span class="sign-title">Diajukan Oleh</span>
            <div class="signature-wrapper">
                @php $pemohonInfo = getSmartBase64Image($leaveRequest->user->signature ?? null); @endphp
                @if (isset($pemohonInfo['src']))
                    <img src="{{ $pemohonInfo['src'] }}" class="signature-img">
                @endif
            </div>
            <strong>{{ $leaveRequest->user->name }}</strong><br>
            <span style="font-size: 9pt;">{{ $leaveRequest->user->job_title ?? 'Karyawan' }}</span>
        </div>

        {{-- Kolom Penyetuju --}}
        <div class="sign-box">
            <span class="sign-title">Disetujui / Diketahui</span>
            <div class="signature-wrapper">
                @if($leaveRequest->status == 'approved')
                    @php $approverInfo = getSmartBase64Image($leaveRequest->approver->signature ?? null); @endphp
                    @if (isset($approverInfo['src']))
                        <img src="{{ $approverInfo['src'] }}" class="signature-img">
                    @else
                        {{-- Stempel Digital Approved (Opsional) --}}
                        <div style="border: 2px solid green; color: green; display: inline-block; padding: 5px; transform: rotate(-10deg); font-weight: bold; opacity: 0.5;">
                            APPROVED DIGITAL
                        </div>
                    @endif
                @endif
            </div>
            <strong>{{ $leaveRequest->approver->name ?? '( ..................... )' }}</strong><br>
            <span style="font-size: 9pt;">HRD / Atasan</span>
        </div>
    </div>

    <div class="footnote">
        * Dokumen ini dibuat otomatis oleh Simanpro.
        @if($leaveRequest->attachment_path) Lampiran bukti tersedia pada halaman selanjutnya. @endif
    </div>

    {{-- 5. Lampiran Bukti (Halaman Baru) --}}
    @if($leaveRequest->attachment_path)
        <div class="page-break"></div>
        <div class="doc-title" style="margin-top: 30px;">LAMPIRAN BUKTI</div>
        
        @php
            $attachmentInfo = getSmartBase64Image($leaveRequest->attachment_path);
        @endphp

        <div class="evidence-container text-center">
            @if(isset($attachmentInfo['src']))
                <img src="{{ $attachmentInfo['src'] }}" class="attachment-img">
            @else
                <div class="debug-box">
                    <strong>Attachment Error:</strong><br>
                    @foreach($attachmentInfo['logs'] ?? [] as $log)
                        > {{ $log }} <br>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

</body>
</html>