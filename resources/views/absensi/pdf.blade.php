<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi — {{ $tanggal }}</title>
    <style>
        * { font-family: 'DejaVu Sans', Arial, sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { font-size: 10px; color: #1a1a2e; padding: 20px 24px; }

        /* Header */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .header-left-tag { font-size: 8px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #c9a84c; margin-bottom: 4px; }
        .header-title { font-size: 18px; font-weight: 700; color: #0f2545; margin-bottom: 2px; }
        .header-date { font-size: 9px; color: #7a8fa8; }
        .header-meta { font-size: 9px; color: #7a8fa8; line-height: 1.8; text-align: right; }
        .header-divider { border: none; border-top: 2px solid #0f2545; margin-bottom: 12px; }

        /* Summary */
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .summary-cell { padding: 0 3px; }
        .summary-cell:first-child { padding-left: 0; }
        .summary-cell:last-child  { padding-right: 0; }
        .summary-box {
            border: 1px solid #e8e0d0;
            border-radius: 5px;
            padding: 8px 6px;
            background: #f9f6f0;
            text-align: center;
        }
        .summary-label { font-size: 7px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #8a9aaa; margin-bottom: 4px; }
        .summary-value { font-size: 18px; font-weight: 700; line-height: 1; }

        /* Section title */
        .section-title-table { width: 100%; border-collapse: collapse; margin: 14px 0 8px; }
        .section-bar { width: 3px; background: #c9a84c; border-radius: 2px; }
        .section-text { font-size: 10px; font-weight: 700; color: #0f2545; padding-left: 8px; }

        /* Tabel data */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .data-table thead th {
            background: #0f2545;
            color: rgba(255,255,255,0.9);
            padding: 7px 8px;
            text-align: left;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .data-table tbody tr { border-bottom: 1px solid #e8e0d0; }
        .data-table tbody tr:nth-child(even) { background: #f9f6f0; }
        .data-table tbody td { padding: 6px 8px; font-size: 9px; vertical-align: middle; }
        .data-table .empty { text-align: center; padding: 14px; color: #8a9aaa; font-style: italic; }

        /* Badge */
        .badge { display: inline; padding: 2px 7px; border-radius: 10px; font-size: 8px; font-weight: 700; }
        .b-hadir     { background: #dcf5ea; color: #1a6b42; }
        .b-terlambat { background: #fef3dc; color: #8a5a00; }
        .b-pagi      { background: #ddeeff; color: #1a4a8a; }
        .b-sore      { background: #ede8f5; color: #4a2080; }
        .b-full      { background: #e8e0d0; color: #3d5a8a; }
        .b-sakit     { background: #fde8f0; color: #8a1a4a; }
        .b-izin      { background: #ddeeff; color: #1a4a8a; }
        .b-cuti      { background: #e8f5e0; color: #2a6a10; }
        .b-dinas     { background: #ede8f5; color: #4a2080; }
        .b-alfa      { background: #fde8e8; color: #8a1a1a; }

        /* TTD */
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        .ttd-box { text-align: center; font-size: 9px; color: #3d5a8a; width: 180px; }
        .ttd-line { width: 140px; border-bottom: 1px solid #3d5a8a; margin: 48px auto 4px; }

        /* Footer */
        .footer-table { width: 100%; border-collapse: collapse; margin-top: 14px; border-top: 1px solid #e8e0d0; padding-top: 8px; }
        .footer-left  { font-size: 8px; color: #8a9aaa; }
        .footer-right { font-size: 8px; color: #8a9aaa; text-align: right; }
    </style>
</head>
<body>

@php
    $tTotal = $absensi->count();
    $tH     = $absensi->where('status','hadir')->count();
    $tT     = $absensi->where('status','terlambat')->count();
    $tP     = $absensi->where('sesi','pagi')->count();
    $tS     = $absensi->where('sesi','sore')->count();
    $tIz    = isset($izin) ? $izin->count() : 0;
@endphp

{{-- Header --}}
<table class="header-table">
    <tr>
        <td style="vertical-align:top;">
            <p class="header-left-tag">SIAAP — Sistem Informasi Absensi Apel Pegawai</p>
            <p class="header-title">Rekap Absensi</p>
            <p class="header-date">{{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}</p>
        </td>
        <td style="vertical-align:top;">
            <p class="header-meta">Dicetak: {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d/m/Y H:i') }}</p>
            <p class="header-meta">Oleh: {{ auth()->user()->name ?? 'Admin' }}</p>
        </td>
    </tr>
</table>
<hr class="header-divider">

{{-- Summary --}}
<table class="summary-table">
    <tr>
        <td class="summary-cell">
            <div class="summary-box">
                <p class="summary-label">Total Scan</p>
                <p class="summary-value" style="color:#0f2545;">{{ $tTotal }}</p>
            </div>
        </td>
        <td class="summary-cell">
            <div class="summary-box">
                <p class="summary-label">Hadir</p>
                <p class="summary-value" style="color:#1a6b42;">{{ $tH }}</p>
            </div>
        </td>
        <td class="summary-cell">
            <div class="summary-box">
                <p class="summary-label">Terlambat</p>
                <p class="summary-value" style="color:#8a5a00;">{{ $tT }}</p>
            </div>
        </td>
        <td class="summary-cell">
            <div class="summary-box">
                <p class="summary-label">Apel Pagi</p>
                <p class="summary-value" style="color:#1a4a8a;">{{ $tP }}</p>
            </div>
        </td>
        <td class="summary-cell">
            <div class="summary-box">
                <p class="summary-label">Apel Sore</p>
                <p class="summary-value" style="color:#4a2080;">{{ $tS }}</p>
            </div>
        </td>
        <td class="summary-cell">
            <div class="summary-box">
                <p class="summary-label">Izin/Sakit</p>
                <p class="summary-value" style="color:#8a1a4a;">{{ $tIz }}</p>
            </div>
        </td>
    </tr>
</table>

{{-- Section: Data Kehadiran --}}
<table class="section-title-table">
    <tr>
        <td class="section-bar">&nbsp;</td>
        <td class="section-text">Data Kehadiran</td>
    </tr>
</table>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:22px;">No</th>
            <th>NIP</th>
            <th>Nama Pegawai</th>
            <th>Jabatan</th>
            <th>Departemen</th>
            <th>Sesi</th>
            <th>Jam Scan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($absensi as $i => $a)
        <tr>
            <td>{{ $i+1 }}</td>
            <td style="font-family:monospace;font-size:8px;">{{ $a->pegawai->nip }}</td>
            <td style="font-weight:600;">{{ $a->pegawai->nama }}</td>
            <td>{{ $a->pegawai->jabatan }}</td>
            <td>{{ $a->pegawai->departemen }}</td>
            <td><span class="badge b-{{ $a->sesi }}">{{ ucfirst($a->sesi) }}</span></td>
            <td style="font-weight:700;font-size:10px;">{{ substr($a->jam_scan,0,5) }}</td>
            <td><span class="badge b-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
        </tr>
        @empty
        <tr><td colspan="8" class="empty">Tidak ada data kehadiran untuk tanggal ini</td></tr>
        @endforelse
    </tbody>
</table>

{{-- Section: Data Izin --}}
@if(isset($izin) && $izin->count() > 0)

<table class="section-title-table">
    <tr>
        <td class="section-bar">&nbsp;</td>
        <td class="section-text">Catatan Izin / Ketidakhadiran</td>
    </tr>
</table>

<table class="data-table">
    <thead>
        <tr>
            <th style="width:22px;">No</th>
            <th>NIP</th>
            <th>Nama Pegawai</th>
            <th>Jabatan</th>
            <th>Departemen</th>
            <th>Sesi</th>
            <th>Jenis</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($izin as $i => $iz)
        @php
            $sesiLabel = match($iz->sesi) {
                'pagi'     => ['class'=>'b-pagi', 'label'=>'Pagi'],
                'sore'     => ['class'=>'b-sore', 'label'=>'Sore'],
                'full_day' => ['class'=>'b-full', 'label'=>'Sehari Penuh'],
                default    => ['class'=>'',       'label'=>$iz->sesi],
            };
            $jenisLabel = match($iz->jenis) {
                'sakit'      => ['class'=>'b-sakit', 'label'=>'Sakit'],
                'izin'       => ['class'=>'b-izin',  'label'=>'Izin'],
                'cuti'       => ['class'=>'b-cuti',  'label'=>'Cuti'],
                'dinas_luar' => ['class'=>'b-dinas', 'label'=>'Dinas Luar'],
                'alfa'       => ['class'=>'b-alfa',  'label'=>'Alfa'],
                default      => ['class'=>'',        'label'=>$iz->jenis],
            };
        @endphp
        <tr>
            <td>{{ $i+1 }}</td>
            <td style="font-family:monospace;font-size:8px;">{{ $iz->pegawai->nip }}</td>
            <td style="font-weight:600;">{{ $iz->pegawai->nama }}</td>
            <td>{{ $iz->pegawai->jabatan }}</td>
            <td>{{ $iz->pegawai->departemen }}</td>
            <td><span class="badge {{ $sesiLabel['class'] }}">{{ $sesiLabel['label'] }}</span></td>
            <td><span class="badge {{ $jenisLabel['class'] }}">{{ $jenisLabel['label'] }}</span></td>
            <td style="color:#5a7090;">{{ $iz->keterangan ?? '—' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endif

{{-- TTD --}}
<table class="ttd-table">
    <tr>
        <td></td>
        <td style="text-align:right;">
            <div class="ttd-box" style="display:inline-block;">
                <p>Mengetahui,</p>
                <p style="font-weight:700;margin-top:3px;">Admin Kepegawaian</p>
                <div class="ttd-line"></div>
                <p>( _________________________ )</p>
            </div>
        </td>
    </tr>
</table>

{{-- Footer --}}
<table class="footer-table">
    <tr>
        <td class="footer-left">SIAAP — Sistem Informasi Absensi Apel Pegawai</td>
        <td class="footer-right">{{ \Carbon\Carbon::parse($tanggal)->isoFormat('D MMMM Y') }}</td>
    </tr>
</table>

</body>
</html>