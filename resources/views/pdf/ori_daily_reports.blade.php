<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Laporan Harian</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 0; padding: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; vertical-align: top; word-wrap: break-word; }
        .page-break { page-break-after: always; }
        .main-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .main-table th, .main-table td { border: 1px solid #000; padding: 2px; text-align: center; vertical-align: top; height: 12px; }
        .vertical-header { /* width: 12px; */ writing-mode: vertical-rl; font-weight: bold; }
        
        .col-small {
            width: 20px !important;
            max-width: 20px !important;
            padding: 0 1px !important;
        }
        
        .col-medium {
            width: 30px !important;
            max-width: 30px !important;
            padding: 0 1px !important;
        }
        
        .col-no {
            /* width: 20px; */
        }

        .col-keahlian {
            /* width: 80px; */
            text-align: left;
        }

        .col-jumlah {
            /* width: 25px; */
        }

        .col-pekerjaan {
            /* width: 120px; */
            text-align: left;
        }

        .col-vol,
        .col-sat {
            /* width: 12px; */
        }

        .col-pengadaan {
            /* width: 60px; */
        }

        .col-jenis {
            /* width: 60px; */
            text-align: left;
        }
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .main-header { font-weight: bold; text-transform: uppercase; }
        .compact-cell { padding: 1px 2px; }
        table { width: 100%; border-collapse: collapse !important; margin-bottom: 15px; }
    </style>
</head>

<body>
@forelse ($reports as $report)
    <div class="report-container">
        <div class="header">
            <table class="main-table">
                <thead>
                    <tr>
                        <th colspan="4" class="main-header" style="font-size: 16px; text-align: center; vertical-align: middle;">LAPORAN HARIAN</th>
                        <th colspan="5" class="compact-cell text-left">
                            <p style="text-align: left; padding-left: 1px;">PROYEK: <strong>{{ $report->project->job_name ?? ($projectName ?? 'N/A') }}</strong></p>
                            <p style="text-align: left; padding-left: 1px;">LOKASI: <strong>{{ $report->project->location ?? '-' }}</strong></p>
                        </th>
                        <th colspan="4" rowspan="2" class="compact-cell text-left">
                            <p style="text-align: left;"><strong>KONTRAKTOR PELAKSANA: <br> PT PRISAN ARTHA LESTARI</strong></p><br>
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
                                <img src="{{ $logoBase64 }}" height="30px" width="200px" alt="PT Prisan Artha Lestari">
                            @else
                                <p>(Logo tidak ditemukan)</p>
                            @endif
                        </th>
                        <th colspan="4" rowspan="2" class="compact-cell">
                            <p style="text-align: left;"><strong>PENGAWAS: .....</strong></p>
                        </th>
                    </tr>

                    <tr>
                        <th colspan="4" class="compact-cell text-left" style="text-align: left;">
                            Tanggal:
                            {{ $report->report_date ? \Carbon\Carbon::parse($report->report_date)->translatedFormat('d/m/Y') : '-' }}
                        </th>

                        <th colspan="5" class="compact-cell text-left" style="text-align: left;">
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
                        <th rowspan="2" class="col-small" style="width: 3%;">No.</th>
                        <th rowspan="2" class="col-keahlian" style="width: 15%;">KEAHLIAN TENAGA KERJA</th>
                        <th colspan="2" class="col-jumlah" style="width: 8%;">JUMLAH</th>
                        <th colspan="3" rowspan="2" style="width: 24%;">PEKERJAAN YANG DILAKSANAKAN PADA HARI INI</th>
                        <th rowspan="2" class="vertical-header col-medium" style="width: 4%;">VOL</th>
                        <th rowspan="2" class="vertical-header col-medium" style="width: 4%;">SAT</th>
                        <th colspan="2" style="width: 13%;">PENGADAAN BAHAN</th>
                        <th rowspan="2" class="vertical-header col-medium" style="width: 4%;">VOL</th>
                        <th rowspan="2" class="vertical-header col-medium" style="width: 4%;">SAT</th>
                        <th colspan="2" style="width: 13%;">PENGADAAN ALAT</th>
                        <th rowspan="2" class="vertical-header col-medium" style="width: 4%;">VOL</th>
                        <th rowspan="2" class="vertical-header col-medium" style="width: 4%;">SAT</th>
                    </tr>

                    <tr class="main-header">
                        <th class="col-jumlah" style="width: 4%;">SIANG</th>
                        <th class="col-jumlah" style="width: 4%;">MALAM</th>
                        <th colspan="2">JENIS BAHAN</th>
                        <th colspan="2">JENIS ALAT</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $roles = $teamRoleList->values();
                        $activities = collect($report->workActivities ?? []);
                        $maxRows = max($roles->count(), $activities->count());
                    @endphp

                    @if ($maxRows === 0)
                        <tr><td colspan="17" class="text-center" style="padding: 10px;">- Tidak ada data -</td></tr>
                    @else
                        @for ($i = 0; $i < $maxRows; $i++)
                            <tr>
                                {{-- Data Tenaga Kerja --}}
                                @if (isset($roles[$i]))
                                    <td>{{ $i + 1 }}</td>
                                    <td class="text-left">{{ strtoupper($roles[$i]->role) }}</td>
                                    <td>{{ $roles[$i]->count }}</td>
                                    <td>N/A</td>
                                @else
                                    <td></td><td></td><td></td><td></td>
                                @endif

                                {{-- Aktivitas Kerja --}}
                                @php
                                    $act = $activities[$i] ?? null;
                                @endphp

                                @if ($act)
                                    @php
                                        $workName = $act->workItem->work_name ?? '';
                                        $subWork = $act->workItem->sub_work_name ?? '';
                                        $unit = $act->workItem->unit ?? 'Sat';
                                        $vol  = $act->realized_volume ?? '-';
                                    @endphp
                                    <td colspan="3" class="text-left">
                                       {{ $subWork ? '- ' . $subWork : '' }}
                                    </td>
                                    {{-- <td colspan="3" class="text-left">
                                        {{-- {{ $workName }} {{ $subWork ? '- ' . $subWork : '' }} --}}
                                    </td> --}}
                                    <td>{{ $vol }}</td>
                                    <td>{{ $unit }}</td>
                                @else
                                    <td colspan="3"></td><td></td><td></td>
                                @endif

                                {{-- Placeholder bahan & alat --}}
                                <td colspan="2">-</td><td>-</td><td>-</td>
                                <td colspan="2">-</td><td>-</td><td>-</td>
                            </tr>
                        @endfor
                    @endif

                    <tr>
                        <td colspan="4" style="text-align: left; font-weight: bold; border-bottom: 1px solid #fff;">KETERANGAN:</td>
                        <td colspan="5" style="text-align: center; font-weight: bold;">INSTRUKSI/CATATAN SUPERVISOR</td>
                        <td colspan="4" style="text-align: left; font-weight: bold; border-bottom: 1px solid #fff;">KEADAAN CUACA:</td>
                        <td colspan="4" style="text-align: left; font-weight: bold; border-bottom: 1px solid #fff;"><strong>DIBUAT OLEH: KONTRAKTOR</strong></td>
                    </tr>

                    <tr>
                        <td colspan="4" rowspan="2" class="text-left">
                            <p style="text-align: left;">
                                @if ($report->start_time && $report->end_time)
                                JAM KERJA SIANG:
                                {{ \Carbon\Carbon::parse($report->start_time)->diffInHours(\Carbon\Carbon::parse($report->end_time)) }}
                                Jam
                            @else
                                JAM KERJA SIANG: - Jam
                            @endif
                            </p>
                            <p style="text-align: left;">JAM KERJA MALAM: - Jam</p>
                            <p style="text-align: left;">HARI SEPENUHNYA DAPAT DIPERGUNAKAN <br>
                                UNTUK BEKERJA KARENA: -
                            </p>
                            <p style="text-align: left;">HARI SEBAGIAN DAPAT DIPERGUNAKAN <br>
                                UNTUK BEKERJA KARENA: -
                            </p>
                            <p style="text-align: left;">
                                DARI JAM:
                                {{ $report->start_time ? \Carbon\Carbon::parse($report->start_time)->format('H:i') : '-' }}
                                -
                                {{ $report->end_time ? \Carbon\Carbon::parse($report->end_time)->format('H:i') : '-' }}
                            </p>
                        </td>

                        <td colspan="5" rowspan="2">
                            <p style="text-align: left;">Material pengadaan sudah diserahkan ke gudang</p>
                        </td>

                        <td colspan="4" rowspan="2">
                            <p style="text-align: left;">PAGI: Cerah</p>
                            <p style="text-align: left;">SIANG: Cerah</p>
                            <p style="text-align: left;">SORE: Cerah</p>
                            <p style="text-align: left;">MALAM: -</p>
                        </td>

                        <td colspan="4">
                            <p style="text-align: left;">NAMA: ...</p>
                            <p style="text-align: left;">JABATAN: ...</p>
                            <p style="text-align: left;">TANDA TANGAN:&nbsp;</p>
                            <br>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="4" style="text-align: left;">
                            <strong>DISETUJUI OLEH: ...</strong>
                            <p style="text-align: left;">NAMA: ...</p>
                            <p style="text-align: left;">JABATAN: ...</p>
                            <p style="text-align: left;">TANDA TANGAN:&nbsp;</p>
                            <br>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    @if (!$loop->last)
        <div class="page-break"></div>
    @endif
@empty
    <p style="text-align: center; font-weight: bold;">Tidak ada data laporan harian.</p>
@endforelse
</body>

</html>