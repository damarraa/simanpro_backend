@php
    // Fungsi Helper untuk convert image path ke Base64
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
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Bon Permintaan Material - {{ $data->mr_number }}</title>
    <style>
        @page {
            size: A4;
            margin: 20mm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            color: #222;
        }

        .header {
            display: flex;
            border: 2px solid #000;
            margin-bottom: 10px;
        }

        .header-box {
            flex: 1;
            border-right: 1px solid #000;
            text-align: center;
            padding: 10px;
        }

        .header-box:last-child {
            border-right: none;
        }

        .header-box.center {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            max-height: 80px;
            max-width: 100%;
        }

        .company {
            flex: 1;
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

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 13pt;
            text-transform: uppercase;
            margin: 14px 0;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 11pt;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        table th {
            background: #f4f4f4;
            text-align: center;
        }

        .sign-section {
            margin-top: 20px;
            width: 100%;
        }

        .sign-row {
            display: table;
            /* display: flex; */
            justify-content: space-between;
            margin-top: 40px;
        }

        .sign-box {
            width: 45%;
            text-align: center;
        }

        .signature-wrapper {
            height: 80px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-bottom: 5px;
            position: relative;
        }

        .signature-img {
            max-height: 80px;
            max-width: 150px;
            object-fit: contain;
        }

        .date-place {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        .footnote {
            font-size: 10pt;
            margin-top: 14px;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="header">
        {{-- KOTAK 1 : Logo PAL --}}
        <div class="header-box">
            @php
                $logoPalPath = public_path('logoPAL2.png');
                $logoPalBase64 = '';
                if (file_exists($logoPalPath)) {
                    $type = pathinfo($logoPalPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($logoPalPath);
                    $logoPalBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                }
            @endphp

            @if($logoPalBase64)
                <img src="{{ $logoPalBase64 }}" class="logo">
            @else
                <span>Logo PAL</span>
            @endif
        </div>

        {{-- KOTAK 2 : Teks --}}
        <div class="header-box center">
            <h1>PT Prisan Artha Lestari</h1>
            <p>Jl. Tanjung Datuk No 145 A Pekanbaru</p>
            <p>Phone: (0761) - 25494</p>
        </div>

        {{-- KOTAK 3 : Logo SMK3 --}}
        <div class="header-box">
            @php
                $logoSmk3Path = public_path('smk3_logo.jpg');
                $logoSmk3Base64 = '';
                if (file_exists($logoSmk3Path)) {
                    $type = pathinfo($logoSmk3Path, PATHINFO_EXTENSION);
                    $data = file_get_contents($logoSmk3Path);
                    $logoSmk3Base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                }
            @endphp

            @if($logoSmk3Base64)
                <img src="{{ $logoSmk3Base64 }}" class="logo">
            @else
                <span>Logo SMK3</span>
            @endif
        </div>
    </div>


    <div class="title">Bon Permintaan Material</div>

    <div class="meta-info">
        <table>
            <tr>
                <td style="width: 15%">No. Dokumen</td>
                <td style="width: 2%">:</td>
                <td style="width: 33%"><strong>{{ $data->mr_number }}</strong></td>
                <td style="width: 15%">Proyek</td>
                <td style="width: 2%">:</td>
                <td>{{ $data->project->job_name ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal Request</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($data->request_date)->translatedFormat('d F Y') }}</td>
                <td>Status</td>
                <td>:</td>
                <td>{{ $data->status }}</td>
            </tr>
        </table>
    </div>

    <p>Telah diterima material sebagai berikut:</p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 45%">Kode / Nama Material</th>
                <th style="width: 10%">Satuan</th>
                <th style="width: 15%">Jumlah</th>
                <th style="width: 25%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data->items as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>
                        {{-- Mengakses relasi material --}}
                        <strong>{{ $item->material->name ?? 'Item Tidak Ditemukan' }}</strong> <br>
                        <small style="color: #666;">Code: {{ $item->material->sku ?? '-' }}</small>
                    </td>
                    <td style="text-align: center;">
                        {{ $item->material->unit ?? 'Unit' }}
                    </td>
                    <td style="text-align: center;">
                        {{ $item->quantity_requested }}
                    </td>
                    <td>
                        {{-- Tampilkan notes hanya di baris pertama agar tidak berulang --}}
                        @if ($index === 0 && $data->notes)
                            {{ $data->notes }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="date-place">
        <div>Pekanbaru,
            <span>
                {{ \Carbon\Carbon::parse($data->approved_at ?? now())->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>

    <div class="sign-row">

        <div class="sign-box">
            <div>Pihak yang Menyerahkan</div>
            <div class="signature-wrapper">
                @if (in_array($data->status, ['Approved', 'Issued', 'Returned']) && $data->approver)
                    {{-- Cek Signature Approver --}}
                    @php $appSign = getBase64Signature($data->approver->signature ?? null); @endphp

                    @if ($appSign)
                        <img src="{{ $appSign }}" class="signature-img" alt="TTD Approver">
                    @else
                        {{-- Jika Approved tapi user belum upload TTD --}}
                        <br><br><br>
                        <span style="font-size: 8pt; color: #888;">(Ditandatangani Digital)</span>
                    @endif
                @else
                    {{-- Masih Pending / Belum ada Approver --}}
                    <br><br><br>
                @endif
            </div>

            @if (in_array($data->status, ['Approved', 'Issued', 'Returned']) && $data->approver)
                <strong>{{ $data->approver->name }}</strong>
            @else
                <div>( ..................................... )</div>
            @endif
        </div>
        <div class="sign-box">
            <div>Pihak Peminjam</div>
            {{-- Logic Signature Requester --}}
            <div class="signature-wrapper">
                @php $reqSign = getBase64Signature($data->requester->signature ?? null); @endphp

                @if ($reqSign)
                    <img src="{{ $reqSign }}" class="signature-img" alt="TTD Peminjam">
                @else
                    <br><br><br>
                @endif
            </div>

            <strong>{{ $data->requester->name ?? '(..................)' }}</strong>
        </div>


    </div>

    <div class="footnote">
        Catatan: Bon ini dibuat dalam rangkap untuk arsip perusahaan dan peminjam.
    </div>

</body>

</html>