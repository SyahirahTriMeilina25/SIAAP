@extends('layouts.app')
@section('title','Data Pegawai')
@section('page-title','Data Pegawai')
@section('page-subtitle','Kelola daftar pegawai dan QR code')

@section('content')

{{-- Toolbar --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div style="position:relative;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2"
             style="position:absolute;left:12px;top:50%;transform:translateY(-50%);">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" id="cari" placeholder="Cari nama / NIP…" class="form-input"
               style="padding-left:36px;width:240px;font-size:13px;">
    </div>
    <a href="{{ route('pegawai.create') }}" class="btn-primary">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Pegawai
    </a>
</div>

{{-- Tabel --}}
<div class="card">
    <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
        <table class="data-table" id="tbl" style="min-width:700px;">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>NIP</th>
                    <th>Nama Pegawai</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th style="width:60px;">QR</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pegawai as $i => $p)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px;">{{ $pegawai->firstItem()+$i }}</td>
                    <td style="font-family:monospace;font-size:12px;color:var(--text-mid);">{{ $p->nip }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;background:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:13px;font-weight:700;flex-shrink:0;">
                                {{ strtoupper(substr($p->nama,0,1)) }}
                            </div>
                            <span style="font-weight:500;">{{ $p->nama }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $p->jabatan }}</td>
                    <td style="font-size:13px;color:var(--text-mid);">{{ $p->departemen }}</td>
                    <td>
                        @if($p->qr_code)
                        <img src="{{ asset($p->qr_code) }}" style="width:44px;height:44px;border-radius:6px;border:1px solid var(--cream-dark);">
                        @else
                        <span style="font-size:12px;color:var(--text-muted);">—</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:center;flex-wrap:wrap;">
                            <a href="{{ route('pegawai.cetak-qr',$p) }}" class="btn-gold" style="font-size:12px;padding:6px 12px;" target="_blank">
                                🖨 Cetak QR
                            </a>
                            <a href="{{ route('pegawai.edit',$p) }}" class="btn-outline" style="font-size:12px;padding:5px 12px;">Edit</a>
                            <form method="POST" action="{{ route('pegawai.destroy',$p) }}"
                                  onsubmit="return confirm('Hapus {{ $p->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="background:#fde8e8;color:#8a1a1a;border:1px solid #f0b0b0;border-radius:8px;padding:5px 12px;font-size:12px;cursor:pointer;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:50px;color:var(--text-muted);">
                        <p style="font-size:15px;font-weight:500;">Belum ada data pegawai</p>
                        <p style="font-size:13px;margin-top:4px;">Klik "Tambah Pegawai" untuk mulai</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pegawai->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--cream-dark);">
        {{ $pegawai->links() }}
    </div>
    @endif
</div>

@endsection

@push('styles')
<style>
@media (max-width: 600px) {
    #cari { width: 100% !important; }
}
</style>
@endpush

@push('scripts')
<script>
document.getElementById('cari').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tbl tbody tr').forEach(r => {
        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endpush