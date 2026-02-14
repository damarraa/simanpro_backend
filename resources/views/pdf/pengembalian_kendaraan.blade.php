@php
function getBase64Signature($signaturePath)
{
if (!$signaturePath) {
return null;
}
$path = public_path($signaturePath);
if (file_exists($path)) {
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
return 'data:image/' . $type . ';base64,' . base64_encode($data);
}
return null;
}

// Helper Tanggal (Gunakan tanggal pengembalian / end_datetime)
$dateObj = \Carbon\Carbon::parse($data->end_datetime ?? now())->locale('id');

$hari = $dateObj->translatedFormat('l');
$tanggal = $dateObj->translatedFormat('d');
$bulan = $dateObj->translatedFormat('F');
$tahun = $dateObj->translatedFormat('Y');

// Hitung durasi hari (opsional, bisa dihapus jika tidak perlu)
$start = \Carbon\Carbon::parse($data->start_datetime);
$end = \Carbon\Carbon::parse($data->end_datetime);
$durasi = $start->diffInDays($end) + 1;
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>Berita Acara Pengembalian Kendaraan - {{ $data->vehicleRequisition->vr_number ?? '-' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        /* ====== Reset ringan ====== */
        * {
            box-sizing: border-box;
        }

        @page {
            size: A4;
            margin: 20mm 18mm 22mm 18mm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            color: #222;
            font-size: 12pt;
            line-height: 1.4;
            background: #fff;
        }

        /* HEADER DENGAN TABLE (DOMPDF FRIENDLY) */
        table.header-table {
            width: 100%;
            border-bottom: 2px solid #111;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .logo {
            width: 70px;
            height: auto;
            max-height: 70px;
        }

        .company-info h1 {
            font-size: 16pt;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .company-info p {
            margin: 2px 0;
            font-size: 11pt;
            color: #444;
        }

        /* Judul dokumen */
        .title {
            text-align: center;
            margin: 20px 0;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
            font-size: 14pt;
            text-decoration: underline;
        }

        /* Info dokumen */
        table.meta {
            width: 100%;
            margin-bottom: 20px;
            font-size: 12pt;
        }

        /* Tabel data */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12pt;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #111;
            padding: 8px;
            vertical-align: top;
        }

        table.data-table th {
            background: #f0f0f0;
            text-align: left;
            width: 35%;
        }

        /* Bidang isian */
        .fill {
            font-weight: bold;
            display: inline-block;
            border-bottom: 1px dotted #666;
            padding: 0 5px;
            min-width: 50px;
            text-align: center;
        }

        /* SIGNATURE DENGAN TABLE (DOMPDF FRIENDLY) */
        table.sign-table {
            width: 100%;
            margin-top: 40px;
        }

        .signature-wrapper {
            height: 90px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            text-align: center;
        }

        .signature-img {
            max-height: 80px;
            max-width: 150px;
            object-fit: contain;
        }

        /* Catatan kaki */
        .footnote {
            margin-top: 30px;
            font-size: 10pt;
            color: #555;
            font-style: italic;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td style="width: 80px; vertical-align: middle;">
                @php
                $logoPath = public_path('prisan_banner.jpg');
                $logoBase64 = '';
                if (file_exists($logoPath)) {
                $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
                $logoData = file_get_contents($logoPath);
                $logoBase64 = 'data:image/' . $logoType . ';base64,' . base64_encode($logoData);
                }
                @endphp

                @if ($logoBase64)
                <img src="{{ $logoBase64 }}" class="logo" alt="Logo">
                @else
                <div style="font-size: 9pt; border: 1px dashed #ccc; padding: 5px;">No Logo</div>
                @endif
            </td>
            <td class="company-info" style="padding-left: 15px;">
                <h1>PT. Prisan Artha Lestari</h1>
                <p>Jl. Tanjung Datuk No 145 A Pekanbaru</p>
                <p>Telp: (0761) - 25494</p>
            </td>
        </tr>
    </table>

    <div class="title">Berita Acara Pengembalian Kendaraan</div>

    <table class="meta">
        <tr>
            <td style="line-height: 1.6;">
                Pada hari <span class="fill">{{ $hari }}</span>
                tanggal <span class="fill">{{ $tanggal }}</span>
                bulan <span class="fill">{{ $bulan }}</span>
                tahun <span class="fill">{{ $tahun }}</span>,
                telah diterima kembali kendaraan operasional dari Proyek
                <strong>{{ $data->project->job_name ?? '-' }}</strong>
                dengan rincian sebagai berikut:
            </td>
        </tr>
    </table>

    <div style="margin-bottom: 20px;">
        <table class="data-table">
            <tr>
                <th>Nopol (Plat)</th>
                <td><strong>{{ $data->vehicle->license_plate ?? '-' }}</strong></td>
            </tr>
            <tr>
                <th>Merk / Tipe / Unit</th>
                <td>{{ $data->vehicle->name ?? 'Unit Tidak Dikenal' }}</td>
            </tr>
            <tr>
                <th>Driver / Peminjam</th>
                <td>{{ $data->driver->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Peminjaman</th>
                <td>
                    {{ \Carbon\Carbon::parse($data->start_datetime)->translatedFormat('d F Y') }}
                    s/d
                    {{ \Carbon\Carbon::parse($data->end_datetime)->translatedFormat('d F Y') }}
                    ({{ $durasi }} Hari)
                </td>
            </tr>
            <tr>
                <th>Odometer Awal</th>
                <td>{{ number_format($data->start_odometer, 0, ',', '.') }} KM/HM</td>
            </tr>
            <tr>
                <th>Odometer Akhir</th>
                <td>{{ number_format($data->end_odometer, 0, ',', '.') }} KM/HM</td>
            </tr>
            <tr>
                <th>Total Pemakaian</th>
                <td>{{ number_format($data->end_odometer - $data->start_odometer, 0, ',', '.') }} KM/HM</td>
            </tr>
            <tr>
                <th>Catatan / Kondisi</th>
                <td>{{ $data->notes ?? 'Kondisi Baik / Layak' }}</td>
            </tr>
        </table>
    </div>

    <p>
        Dengan ini dinyatakan bahwa kendaraan tersebut di atas telah diterima kembali oleh pihak Logistik/Perusahaan
        dalam kondisi sebagaimana tercatat di atas.
        Tanggung jawab peminjam atas unit kendaraan tersebut dinyatakan selesai terhitung sejak tanggal serah terima
        kembali ini.
    </p>

    <table class="sign-table">
        <tr>
            {{-- KIRI: Yang Menyerahkan (Driver / Peminjam) --}}
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <div style="margin-bottom: 5px;">Yang Menyerahkan</div>
                <!--<div style="font-size: 10pt; color: #555; margin-bottom: 10px;">(Driver / Peminjam)</div>-->

                <div class="signature-wrapper">
                    @php $drvSign = getBase64Signature($data->driver->signature ?? null); @endphp
                    @if ($drvSign)
                    <img src="{{ $drvSign }}" class="signature-img" alt="TTD Driver">
                    @else
                    <br><br><br>
                    @endif
                </div>

                <div style="font-weight: bold; text-decoration: underline;">
                    {{ $data->driver->name ?? '( ............................................. )' }}
                </div>
            </td>

            {{-- KANAN: Yang Menerima (Logistik / Admin) --}}
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <div style="margin-bottom: 5px;">Yang Menerima</div>
                <!--<div style="font-size: 10pt; color: #555; margin-bottom: 10px;">(Logistik / PT. PAL)</div>-->

                <div class="signature-wrapper">
                    {{-- Cek Receiver (Logistik yang menerima pengembalian) --}}
                    @php $recSign = getBase64Signature($data->receiver->signature ?? null); @endphp
                    @if ($recSign)
                    <img src="{{ $recSign }}" class="signature-img" alt="TTD Logistik">
                    @else
                    {{-- Jika Receiver belum terekam atau tidak ada TTD --}}
                    <br><br><br>
                    <div style="font-size: 8pt; color: #888;">(Ditandatangani Digital)</div>
                    @endif
                </div>

                <div style="font-weight: bold; text-decoration: underline;">
                    @if ($data->receiver)
                    {{ $data->receiver->name }}
                    @else
                    ( ............................................. )
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        Catatan: Dokumen Pengembalian ini digenerate otomatis oleh Sistem ERP PT. Prisan Artha Lestari. <br>
        Ref Dokumen Peminjaman: {{ $data->vehicleRequisition->vr_number ?? '-' }}
    </div>

</body>

</html>