<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Harian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
            word-wrap: break-word;
            vertical-align: top;
        }

        table {
            width: 100%;
            border-collapse: collapse !important;
            margin-bottom: 12px;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 2px;
            text-align: center;
            vertical-align: top;
            height: 12px;
        }

        .main-header {
            font-weight: bold;
            text-transform: uppercase;
        }

        .compact-cell {
            padding: 1px 2px;
        }

        .vertical-header {
            writing-mode: vertical-rl;
            font-weight: bold;
        }

        .text-left {
            text-align: left !important;
        }

        .text-center {
            text-align: center !important;
        }

        .font-bold {
            font-weight: bold;
        }

        .page-break {
            page-break-after: always;
        }

        /**********************************************
        *   VERSI B — LEBAR KOLOM STABIL PROPORSIONAL
        ***********************************************/
        col.col-no {
            width: 3%;
        }

        col.col-keahlian {
            width: 15%;
        }

        col.col-siang,
        col.col-malam {
            width: 4%;
        }

        col.col-pek-1,
        col.col-pek-2,
        col.col-pek-3 {
            width: 8%;
        }

        col.col-vol,
        col.col-sat,
        col.col-vol2,
        col.col-sat2,
        col.col-vol3,
        col.col-sat3 {
            width: 4%;
        }

        col.col-bahan-1,
        col.col-bahan-2,
        col.col-alat-1,
        col.col-alat-2 {
            width: 6.5%;
        }
    </style>
</head>

<body>

    @forelse ($reports as $report)
        <div class="report-container">

            <table class="main-table">
                <!-- VERSI B: COLGROUP 17 KOLOM (proporsional & stabil) -->
                <colgroup>
                    <col class="col-no">
                    <col class="col-keahlian">
                    <col class="col-siang">
                    <col class="col-malam">

                    <col class="col-pek-1">
                    <col class="col-pek-2">
                    <col class="col-pek-3">

                    <col class="col-vol">
                    <col class="col-sat">

                    <col class="col-bahan-1">
                    <col class="col-bahan-2">

                    <col class="col-vol2">
                    <col class="col-sat2">

                    <col class="col-alat-1">
                    <col class="col-alat-2">

                    <col class="col-vol3">
                    <col class="col-sat3">
                </colgroup>

                <thead>
                    <tr>
                        <th colspan="4" class="main-header" style="font-size: 16px; text-align:center;">LAPORAN
                            HARIAN</th>

                        <th colspan="5" class="compact-cell text-left">
                            <p>PROYEK:
                                <strong>{{ $report->project->job_name ?? ($projectName ?? 'N/A') }}</strong>
                            </p>
                            <p>LOKASI:
                                <strong>{{ $report->project->location ?? '-' }}</strong>
                            </p>
                        </th>

                        <th colspan="4" rowspan="2" class="compact-cell text-left">
                            <strong>KONTRAKTOR PELAKSANA:<br>PT PRISAN ARTHA LESTARI</strong>

                            @php
                                $logoPath = public_path('prisan_banner.jpg');
                                if (file_exists($logoPath)) {
                                    $logoType = pathinfo($logoPath, PATHINFO_EXTENSION);
                                    $logoData = file_get_contents($logoPath);
                                    $logoBase64 = 'data:image/' . $logoType . ';base64,' . base64_encode($logoData);
                                } else {
                                    $logoBase64 = '';
                                }
                            @endphp

                            @if ($logoBase64)
                                <br><img src="{{ $logoBase64 }}" height="30" width="200">
                            @else
                                <p>(Logo tidak ditemukan)</p>
                            @endif
                        </th>

                        <th colspan="4" rowspan="2" class="compact-cell">
                            <p><strong>PENGAWAS: ..... </strong></p>
                        </th>
                    </tr>

                    <tr>
                        <th colspan="4" class="text-left compact-cell">
                            Tanggal:
                            {{ $report->report_date ? \Carbon\Carbon::parse($report->report_date)->translatedFormat('d/m/Y') : '-' }}
                        </th>

                        <th colspan="5" class="text-left compact-cell">
                            Lampiran:
                            @php
                                $hasLampiran = false;
                                if (!empty($report->workActivities)) {
                                    $firstAct = $report->workActivities[0] ?? null;
                                    if ($firstAct && !empty($firstAct->realization_docs_path)) {
                                        $hasLampiran = true;
                                    }
                                }
                            @endphp
                            {{ $hasLampiran ? 'ADA' : 'TIDAK ADA' }}
                        </th>
                    </tr>

                    <tr class="main-header">
                        <th rowspan="2">No.</th>
                        <th rowspan="2">KEAHLIAN TENAGA KERJA</th>
                        <th colspan="2">JUMLAH</th>

                        <th colspan="3" rowspan="2">PEKERJAAN<br>HARI INI</th>

                        <th rowspan="2" class="vertical-header">VOL</th>
                        <th rowspan="2" class="vertical-header">SAT</th>

                        <th colspan="2">PENGADAAN BAHAN</th>

                        <th rowspan="2" class="vertical-header">VOL</th>
                        <th rowspan="2" class="vertical-header">SAT</th>

                        <th colspan="2">PENGADAAN ALAT</th>

                        <th rowspan="2" class="vertical-header">VOL</th>
                        <th rowspan="2" class="vertical-header">SAT</th>
                    </tr>

                    <tr class="main-header">
                        <th>SIANG</th>
                        <th>MALAM</th>
                        <th>JENIS BAHAN</th>
                        <th>JENIS BAHAN</th>
                        <th>JENIS ALAT</th>
                        <th>JENIS ALAT</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $roles = $teamRoleList->values();
                        $activities = collect($report->workActivities ?? []);
                        $maxRows = max($roles->count(), $activities->count());
                    @endphp

                    @if ($maxRows === 0)
                        <tr>
                            <td colspan="17" class="text-center" style="padding:10px;">- Tidak ada data -</td>
                        </tr>
                    @else
                        @for ($i = 0; $i < $maxRows; $i++)
                            <tr>
                                {{-- TENAGA KERJA --}}
                                @if (isset($roles[$i]))
                                    <td>{{ $i + 1 }}</td>
                                    <td class="text-left">{{ strtoupper($roles[$i]->role) }}</td>
                                    <td>{{ $roles[$i]->count }}</td>
                                    <td>N/A</td>
                                @else
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                @endif

                                {{-- AKTIVITAS --}}
                                @php $act = $activities[$i] ?? null; @endphp

                                @if ($act)
                                    @php
                                        $subWork = $act->workItem->sub_work_name ?? '';
                                        $unit = $act->workItem->unit ?? 'Sat';
                                        $vol = $act->realized_volume ?? '-';
                                    @endphp

                                    <td colspan="3" class="text-left">
                                        {{ $subWork ? '- ' . $subWork : '' }}
                                    </td>

                                    <td>{{ $vol }}</td>
                                    <td>{{ $unit }}</td>
                                @else
                                    <td colspan="3"></td>
                                    <td></td>
                                    <td></td>
                                @endif

                                {{-- BAHAN & ALAT (placeholder) --}}
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>

                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                        @endfor
                    @endif

                    {{-- FOOTER INFORMASI --}}
                    <tr>
                        <td colspan="4" class="text-left font-bold" style="border-bottom:1px solid #fff;">
                            KETERANGAN:
                        </td>

                        <td colspan="5" class="font-bold text-center">
                            INSTRUKSI/CATATAN SUPERVISOR
                        </td>

                        <td colspan="4" class="font-bold text-left" style="border-bottom:1px solid #fff;">
                            KEADAAN CUACA:
                        </td>

                        <td colspan="4" class="font-bold text-left" style="border-bottom:1px solid #fff;">
                            DIBUAT OLEH: KONTRAKTOR
                        </td>
                    </tr>

                    <tr>
                        <td colspan="4" rowspan="2" class="text-left">
                            <p>
                                @if ($report->start_time && $report->end_time)
                                    JAM KERJA SIANG:
                                    {{ \Carbon\Carbon::parse($report->start_time)->diffInHours(\Carbon\Carbon::parse($report->end_time)) }}
                                    Jam
                                @else
                                    JAM KERJA SIANG: - Jam
                                @endif
                            </p>

                            <p>JAM KERJA MALAM: - Jam</p>
                            <p>HARI SEPENUHNYA DAPAT DIPERGUNAKAN UNTUK BEKERJA KARENA: -</p>
                            <p>HARI SEBAGIAN DAPAT DIPERGUNAKAN UNTUK BEKERJA KARENA: -</p>

                            <p>
                                DARI JAM:
                                {{ $report->start_time ? \Carbon\Carbon::parse($report->start_time)->format('H:i') : '-' }}
                                -
                                {{ $report->end_time ? \Carbon\Carbon::parse($report->end_time)->format('H:i') : '-' }}
                            </p>
                        </td>

                        <td colspan="5" rowspan="2">
                            Material pengadaan sudah diserahkan ke gudang
                        </td>

                        <td colspan="4" rowspan="2">
                            <p>PAGI: Cerah</p>
                            <p>SIANG: Cerah</p>
                            <p>SORE: Cerah</p>
                            <p>MALAM: -</p>
                        </td>

                        <td colspan="4" class="text-left">
                            <p>NAMA: ...</p>
                            <p>JABATAN: ...</p>
                            <p>TANDA TANGAN:</p><br>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="4" class="text-left">
                            <strong>DISETUJUI OLEH: ...</strong>
                            <p>NAMA: ...</p>
                            <p>JABATAN: ...</p>
                            <p>TANDA TANGAN:</p><br>
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>

        @if (!$loop->last)
            <div class="page-break"></div>
        @endif

    @empty
        <p style="text-align:center; font-weight:bold;">Tidak ada data laporan harian.</p>
    @endforelse

</body>

</html>
