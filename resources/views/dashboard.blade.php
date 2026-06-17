@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('page-subtitle','Ringkasan kehadiran hari ini')

@section('content')

{{-- Tanggal + sesi badge --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <div style="background:var(--navy);color:var(--cream);border-radius:10px;padding:9px 16px;font-size:13px;display:inline-flex;align-items:center;gap:8px;">
        📅 {{ \Carbon\Carbon::now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y') }}
    </div>
    <div id="sesi-badge"></div>
</div>

{{-- Stat cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:24px;">
    <div class="stat-card blue">
        <p style="font-size:11px;font-weight:600;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;">Total Pegawai</p>
        <p style="font-family:'Playfair Display',serif;font-size:36px;color:var(--navy);line-height:1;">{{ $totalPegawai }}</p>
        <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">Terdaftar dalam sistem</p>
    </div>
    <div class="stat-card gold">
        <p style="font-size:11px;font-weight:600;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;">Hadir Pagi</p>
        <p style="font-family:'Playfair Display',serif;font-size:36px;color:var(--navy);line-height:1;">{{ $hadirPagi }}</p>
        <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">08.00 – 08.30 WIB</p>
    </div>
    <div class="stat-card green">
        <p style="font-size:11px;font-weight:600;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;">Hadir Sore</p>
        <p style="font-family:'Playfair Display',serif;font-size:36px;color:var(--navy);line-height:1;">{{ $hadirSore }}</p>
        <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">15.00 – 15.30 WIB</p>
    </div>
    <div class="stat-card red">
        <p style="font-size:11px;font-weight:600;letter-spacing:0.07em;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;">Terlambat</p>
        <p style="font-family:'Playfair Display',serif;font-size:36px;color:var(--navy);line-height:1;">{{ $terlambat }}</p>
        <p style="font-size:12px;color:var(--text-muted);margin-top:4px;">Total pagi + sore</p>
    </div>
</div>

{{-- Tabel absensi hari ini --}}
<div class="card">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div>
            <p style="font-family:'Playfair Display',serif;font-size:16px;font-weight:600;">Aktivitas Absensi Hari Ini</p>
            <p style="font-size:12px;color:rgba(255,255,255,0.5);margin-top:2px;">{{ \Carbon\Carbon::now('Asia/Jakarta')->format('d M Y') }}</p>
        </div>
        <a href="{{ route('absensi.rekap') }}" class="btn-gold" style="font-size:13px;padding:7px 14px;">Rekap Lengkap</a>
    </div>
    <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
        <table class="data-table" style="min-width:500px;">
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>Jabatan</th>
                    <th>Sesi</th>
                    <th>Jam Scan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absensiHariIni as $a)
                <tr>
                    <td>
                        <div style="font-weight:500;">{{ $a->pegawai->nama }}</div>
                        <div style="font-size:12px;color:var(--text-muted);">{{ $a->pegawai->nip }}</div>
                    </td>
                    <td style="font-size:13px;color:var(--text-mid);">{{ $a->pegawai->jabatan }}</td>
                    <td><span class="badge badge-{{ $a->sesi }}">{{ ucfirst($a->sesi) }}</span></td>
                    <td style="font-weight:600;font-variant-numeric:tabular-nums;">{{ substr($a->jam_scan,0,5) }}</td>
                    <td><span class="badge badge-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted);">
                        Belum ada absensi hari ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
const now  = new Date();
const mnt  = now.getHours() * 60 + now.getMinutes();
const badge = document.getElementById('sesi-badge');
let text = '', bg = '', color = '';
if (mnt >= 480 && mnt <= 510)      { text = '🟢 Sesi Apel Pagi Berlangsung'; bg = '#dcf5ea'; color = '#1a6b42'; }
else if (mnt >= 900 && mnt <= 930) { text = '🟢 Sesi Apel Sore Berlangsung'; bg = '#dcf5ea'; color = '#1a6b42'; }
else                                { text = 'Di luar jam apel'; bg = 'var(--cream-dark)'; color = 'var(--text-muted)'; }
badge.innerHTML = `<span style="background:${bg};color:${color};border-radius:8px;padding:8px 14px;font-size:13px;font-weight:500;">${text}</span>`;
</script>
@endpush