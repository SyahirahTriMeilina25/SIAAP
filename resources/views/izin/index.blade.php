@extends('layouts.app')
@section('title','Izin & Ketidakhadiran')
@section('page-title','Izin & Ketidakhadiran')
@section('page-subtitle','Kelola catatan izin, sakit, cuti, dan ketidakhadiran pegawai')

@section('content')

<style>
    .badge-sakit { background:#fde8f0; color:#8a1a4a; }
    .badge-izin  { background:#ddeeff; color:#1a4a8a; }
    .badge-cuti  { background:#e8f5e0; color:#2a6a10; }
    .badge-dinas { background:#ede8f5; color:#4a2080; }
    .badge-alfa  { background:#fde8e8; color:#8a1a1a; }
</style>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <form method="GET" action="{{ route('izin.index') }}" style="display:flex;gap:10px;align-items:center;">
        <input type="date" name="tanggal" class="form-input" value="{{ $tanggal }}" style="width:180px;">
        <button type="submit" class="btn-primary" style="padding:10px 18px;">Tampilkan</button>
    </form>
    <a href="{{ route('izin.create') }}" class="btn-primary">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Input Izin Pegawai
    </a>
</div>

{{-- Summary --}}
@php
    $totalSakit  = $data->where('jenis','sakit')->count();
    $totalIzin   = $data->where('jenis','izin')->count();
    $totalCuti   = $data->where('jenis','cuti')->count();
    $totalDinas  = $data->where('jenis','dinas_luar')->count();
    $totalAlfa   = $data->where('jenis','alfa')->count();
@endphp

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;margin-bottom:20px;">
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:14px 16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Sakit</p>
        <p style="font-family:'Playfair Display',serif;font-size:28px;color:#8a1a4a;">{{ $totalSakit }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:14px 16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Izin</p>
        <p style="font-family:'Playfair Display',serif;font-size:28px;color:#1a4a8a;">{{ $totalIzin }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:14px 16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Cuti</p>
        <p style="font-family:'Playfair Display',serif;font-size:28px;color:#2a6a10;">{{ $totalCuti }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:14px 16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Dinas Luar</p>
        <p style="font-family:'Playfair Display',serif;font-size:28px;color:#4a2080;">{{ $totalDinas }}</p>
    </div>
    <div style="background:#fff;border:1px solid var(--cream-dark);border-radius:12px;padding:14px 16px;">
        <p style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:6px;">Alfa</p>
        <p style="font-family:'Playfair Display',serif;font-size:28px;color:#8a1a1a;">{{ $totalAlfa }}</p>
    </div>
</div>

<div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;">
    <div style="width:3px;height:20px;background:var(--gold);border-radius:2px;"></div>
    <p style="font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);">
        {{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}
    </p>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>NIP</th>
                    <th>Nama Pegawai</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th>Sesi</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>
                    <th>Dicatat</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $d)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px;">{{ $i+1 }}</td>
                    <td style="font-family:monospace;font-size:12px;color:var(--text-mid);">{{ $d->pegawai->nip }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:32px;height:32px;background:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:12px;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($d->pegawai->nama,0,1)) }}
                            </div>
                            <span style="font-weight:500;font-size:14px;">{{ $d->pegawai->nama }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $d->pegawai->jabatan }}</td>
                    <td style="font-size:13px;color:var(--text-mid);">{{ $d->pegawai->departemen }}</td>
                    <td>
                        @php
                            $sesiLabel = match($d->sesi) {
                                'pagi'     => ['class'=>'badge-pagi', 'label'=>'Pagi'],
                                'sore'     => ['class'=>'badge-sore', 'label'=>'Sore'],
                                'full_day' => ['class'=>'',           'label'=>'Sehari Penuh'],
                                default    => ['class'=>'',           'label'=>$d->sesi],
                            };
                        @endphp
                        <span class="badge {{ $sesiLabel['class'] }}" style="{{ $d->sesi==='full_day' ? 'background:#e8e0d0;color:#3d5a8a;' : '' }}">
                            {{ $sesiLabel['label'] }}
                        </span>
                    </td>
                    <td><span class="badge {{ $d->badge_class }}">{{ $d->label_jenis }}</span></td>
                    <td style="font-size:13px;color:var(--text-mid);max-width:180px;">{{ $d->keterangan ?? '—' }}</td>
                    <td style="font-size:12px;color:var(--text-muted);">{{ $d->created_at->format('H:i') }}</td>
                    <td style="text-align:center;">
                        <form method="POST" action="{{ route('izin.destroy',$d) }}"
                              onsubmit="return confirm('Hapus data izin {{ $d->pegawai->nama }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:#fde8e8;color:#8a1a1a;border:1px solid #f0b0b0;border-radius:8px;padding:5px 14px;font-size:12px;cursor:pointer;font-weight:500;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center;padding:50px;color:var(--text-muted);">
                        <p style="font-size:15px;font-weight:500;">Tidak ada data izin hari ini</p>
                        <p style="font-size:13px;margin-top:4px;">Klik "Input Izin Pegawai" untuk menambahkan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection