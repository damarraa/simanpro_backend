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

    // Helper Tanggal
    // Menggunakan approved_at (jika sudah disetujui) atau request_date
    $dateObj = \Carbon\Carbon::parse($data->approved_at ?? ($data->request_date ?? now()))->locale('id');

    $hari = $dateObj->translatedFormat('l');
    $tanggal = $dateObj->translatedFormat('d');
    $bulan = $dateObj->translatedFormat('F');
    $tahun = $dateObj->translatedFormat('Y');
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>Berita Acara Serah Terima Kendaraan - {{ $data->vr_number }}</title>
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

    <div class="title">Berita Acara Serah Terima Kendaraan</div>

    <table class="meta">
        <tr>
            <td style="line-height: 1.6;">
                Pada hari <span class="fill">{{ $hari }}</span>
                tanggal <span class="fill">{{ $tanggal }}</span>
                bulan <span class="fill">{{ $bulan }}</span>
                tahun <span class="fill">{{ $tahun }}</span>,
                telah dilakukan serah terima kendaraan untuk keperluan Operasional Proyek
                <strong>{{ $data->project->name ?? '-' }}</strong>
                dengan rincian sebagai berikut:
            </td>
        </tr>
    </table>

    @foreach ($data->items as $index => $item)
        <div style="margin-bottom: 20px;">
            @if (count($data->items) > 1)
                <strong>Kendaraan #{{ $index + 1 }}</strong>
            @endif

            <table class="data-table">
                <tr>
                    <th>Nopol (Plat)</th>
                    <td><strong>{{ $item->vehicle->license_plate ?? '-' }}</strong></td>
                </tr>
                <tr>
                    <th>Merk / Tipe / Unit</th>
                    <td>{{ $item->vehicle->name ?? 'Unit Tidak Dikenal' }}</td>
                </tr>
                <tr>
                    <th>Warna</th>
                    <td>{{ $item->vehicle->color ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Permintaan</th>
                    <td>{{ \Carbon\Carbon::parse($data->request_date)->translatedFormat('d F Y') }}</td>
                </tr>
                {{--
                  Field seperti KM Awal/Akhir biasanya diisi manual saat serah terima fisik.
                  Kita biarkan titik-titik jika datanya belum ada di DB.
                --}}
                <tr>
                    <th>KM Saat Ini</th>
                    <td>{{ $item->current_km ?? '..........................................' }}</td>
                </tr>
                <tr>
                    <th>Driver / Peminjam</th>
                    <td>{{ $data->requester->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Keperluan</th>
                    <td>{{ $data->notes ?? 'Operasional Proyek' }}</td>
                </tr>
                <tr>
                    <th>Kelengkapan (STNK/Kunci)</th>
                    <td>
                        [ &nbsp; ] STNK &nbsp;&nbsp;
                        [ &nbsp; ] Kunci Kontak &nbsp;&nbsp;
                        [ &nbsp; ] Tools
                    </td>
                </tr>
            </table>
        </div>
    @endforeach

    <p>
        Dengan ini dinyatakan bahwa kendaraan tersebut di atas telah diserahkan dalam keadaan baik dan layak pakai.
        Peminjam bertanggung jawab penuh atas keamanan dan kebersihan kendaraan selama masa peminjaman.
    </p>

    <table class="sign-table">
        <tr>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <div style="margin-bottom: 5px;">Yang Menyerahkan</div>
                {{-- <div style="font-size: 10pt; color: #555; margin-bottom: 10px;">(Bagian Logistik / Approver)</div> --}}

                <div class="signature-wrapper">
                    @if (in_array($data->status, ['Approved', 'Issued', 'Returned']) && $data->approver)
                        @php $appSign = getBase64Signature($data->approver->signature ?? null); @endphp
                        @if ($appSign)
                            <img src="{{ $appSign }}" class="signature-img" alt="TTD Approver">
                        @else
                            <br><br><br>
                            <div style="font-size: 8pt; color: #888;">(Ditandatangani Digital)</div>
                        @endif
                    @else
                        <br><br><br>
                    @endif
                </div>

                <div style="font-weight: bold; text-decoration: underline;">
                    @if (in_array($data->status, ['Approved', 'Issued', 'Returned']) && $data->approver)
                        {{ $data->approver->name }}
                    @else
                        ( ............................................. )
                    @endif
                </div>
            </td>

            <td style="width: 50%; text-align: center; vertical-align: top;">
                <div style="margin-bottom: 5px;">Yang Menerima</div>
                {{-- <div style="font-size: 10pt; color: #555; margin-bottom: 10px;">(Driver / Peminjam)</div> --}}

                <div class="signature-wrapper">
                    @php $reqSign = getBase64Signature($data->requester->signature ?? null); @endphp
                    @if ($reqSign)
                        <img src="{{ $reqSign }}" class="signature-img" alt="TTD Peminjam">
                    @else
                        <br><br><br>
                    @endif
                </div>

                <div style="font-weight: bold; text-decoration: underline;">
                    {{ $data->requester->name ?? '( ............................................. )' }}
                </div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        Catatan: Dokumen ini digenerate otomatis oleh Sistem ERP PT. Prisan Artha Lestari. No Dok:
        {{ $data->vr_number }}
    </div>

</body>

</html>
