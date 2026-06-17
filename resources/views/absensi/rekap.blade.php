@extends('layouts.app')
@section('title','Rekap Absensi')
@section('page-title','Rekap Absensi')
@section('page-subtitle','Data kehadiran harian pegawai')

@section('content')

@php
    $totalHadir     = $absensi->where('status','hadir')->count();
    $totalTerlambat = $absensi->where('status','terlambat')->count();
    $totalPagi      = $absensi->where('sesi','pagi')->count();
    $totalSore      = $absensi->where('sesi','sore')->count();
    $totalIzin      = $izin->count();
@endphp

{{-- Filter + Export --}}
<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
    <form method="GET" action="{{ route('absensi.rekap') }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
        <input type="date" name="tanggal" class="form-input" value="{{ $tanggal }}" style="width:170px;">
        <select name="sesi" class="form-input" style="width:160px;">
            <option value="">Semua Sesi</option>
            <option value="pagi"     {{ request('sesi')=='pagi'    ?'selected':'' }}>Apel Pagi</option>
            <option value="sore"     {{ request('sesi')=='sore'    ?'selected':'' }}>Apel Sore</option>
            <option value="full_day" {{ request('sesi')=='full_day'?'selected':'' }}>Sehari Penuh</option>
        </select>
        <button type="submit" class="btn-primary" style="padding:10px 18px;">Tampilkan</button>
    </form>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('absensi.excel',['tanggal'=>$tanggal,'sesi'=>request('sesi')]) }}" class="btn-outline" style="font-size:13px;">📊 Export Excel</a>
        <a href="{{ route('absensi.pdf',['tanggal'=>$tanggal,'sesi'=>request('sesi')]) }}" class="btn-outline" style="font-size:13px;">📄 Export PDF</a>
    </div>
</div>

{{-- Stat cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;margin-bottom:20px;">
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Total Scan</p>
        <p style="font-family:'Playfair Display',serif;font-size:30px;color:var(--navy);line-height:1;">{{ $absensi->count() }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Hadir</p>
        <p style="font-family:'Playfair Display',serif;font-size:30px;color:#1a6b42;line-height:1;">{{ $totalHadir }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Terlambat</p>
        <p style="font-family:'Playfair Display',serif;font-size:30px;color:#8a5a00;line-height:1;">{{ $totalTerlambat }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Apel Pagi</p>
        <p style="font-family:'Playfair Display',serif;font-size:30px;color:#1a4a8a;line-height:1;">{{ $totalPagi }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Apel Sore</p>
        <p style="font-family:'Playfair Display',serif;font-size:30px;color:#4a2080;line-height:1;">{{ $totalSore }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Izin/Sakit</p>
        <p style="font-family:'Playfair Display',serif;font-size:30px;color:#8a5a00;line-height:1;">{{ $totalIzin }}</p>
    </div>
</div>

{{-- Tanggal label --}}
<div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
    <div style="width:3px;height:20px;background:var(--gold);border-radius:2px;flex-shrink:0;"></div>
    <p style="font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);">
        {{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}
    </p>
</div>

{{-- Tabel Kehadiran --}}
<div class="card">
    <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
        <table class="data-table" style="min-width:650px;">
            <thead>
                <tr>
                    <th style="width:40px;">No</th>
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
                    <td style="color:var(--text-muted);font-size:13px;">{{ $i+1 }}</td>
                    <td style="font-family:monospace;font-size:12px;color:var(--text-mid);">{{ $a->pegawai->nip }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:30px;height:30px;background:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:11px;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($a->pegawai->nama,0,1)) }}
                            </div>
                            <span style="font-weight:500;font-size:13px;">{{ $a->pegawai->nama }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $a->pegawai->jabatan }}</td>
                    <td style="font-size:13px;color:var(--text-mid);">{{ $a->pegawai->departemen }}</td>
                    <td><span class="badge badge-{{ $a->sesi }}">{{ ucfirst($a->sesi) }}</span></td>
                    <td style="font-weight:700;font-variant-numeric:tabular-nums;">{{ substr($a->jam_scan,0,5) }}</td>
                    <td><span class="badge badge-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:50px;color:var(--text-muted);">
                        <p style="font-size:15px;font-weight:500;">Tidak ada data untuk tanggal ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel Izin --}}
@if($izin->count() > 0)
<div style="margin-top:24px;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
        <div style="width:3px;height:20px;background:var(--gold);border-radius:2px;flex-shrink:0;"></div>
        <p style="font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);">Catatan Izin / Ketidakhadiran</p>
    </div>
    <div class="card">
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <table class="data-table" style="min-width:650px;">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th>NIP</th>
                        <th>Pegawai</th>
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
                            'pagi'     => ['class'=>'badge-pagi', 'label'=>'Pagi'],
                            'sore'     => ['class'=>'badge-sore', 'label'=>'Sore'],
                            'full_day' => ['class'=>'',           'label'=>'Sehari Penuh'],
                            default    => ['class'=>'',           'label'=>$iz->sesi],
                        };
                        $jenisStyle = match($iz->jenis) {
                            'sakit'      => ['bg'=>'#fde8f0','color'=>'#8a1a4a'],
                            'izin'       => ['bg'=>'#ddeeff','color'=>'#1a4a8a'],
                            'cuti'       => ['bg'=>'#e8f5e0','color'=>'#2a6a10'],
                            'dinas_luar' => ['bg'=>'#ede8f5','color'=>'#4a2080'],
                            'alfa'       => ['bg'=>'#fde8e8','color'=>'#8a1a1a'],
                            default      => ['bg'=>'#eee',   'color'=>'#333'],
                        };
                    @endphp
                    <tr>
                        <td style="color:var(--text-muted);font-size:13px;">{{ $i+1 }}</td>
                        <td style="font-family:monospace;font-size:12px;color:var(--text-mid);">{{ $iz->pegawai->nip }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:30px;height:30px;background:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:11px;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($iz->pegawai->nama,0,1)) }}
                                </div>
                                <span style="font-weight:500;font-size:13px;">{{ $iz->pegawai->nama }}</span>
                            </div>
                        </td>
                        <td style="font-size:13px;">{{ $iz->pegawai->jabatan }}</td>
                        <td style="font-size:13px;color:var(--text-mid);">{{ $iz->pegawai->departemen }}</td>
                        <td>
                            <span class="badge {{ $sesiLabel['class'] }}"
                                  style="{{ $iz->sesi==='full_day'?'background:#e8e0d0;color:#3d5a8a;':'' }}">
                                {{ $sesiLabel['label'] }}
                            </span>
                        </td>
                        <td>
                            <span class="badge"
                                  style="background:{{ $jenisStyle['bg'] }};color:{{ $jenisStyle['color'] }};">
                                {{ $iz->label_jenis }}
                            </span>
                        </td>
                        <td style="font-size:13px;color:var(--text-mid);">{{ $iz->keterangan ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection