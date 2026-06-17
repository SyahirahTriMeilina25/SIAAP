@extends('layouts.app')
@section('title','Input Izin')
@section('page-title','Input Izin Pegawai')
@section('page-subtitle','Catat ketidakhadiran pegawai')

@section('content')
<div style="max-width:640px;">
    <div class="card">
        <div class="card-header">
            <p style="font-family:'Playfair Display',serif;font-size:16px;">Form Input Izin / Ketidakhadiran</p>
            <p style="font-size:12px;color:rgba(255,255,255,0.5);margin-top:3px;">Isi data pegawai yang tidak hadir</p>
        </div>
        <div style="padding:28px;">

            @if(session('error'))
            <div style="background:#fde8e8;border:1px solid #f0b0b0;color:#8a1a1a;border-radius:10px;padding:12px 16px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
            @endif

            <form method="POST" action="{{ route('izin.store') }}">
                @csrf

                {{-- Pegawai --}}
                <div style="margin-bottom:20px;">
                    <label class="form-label">Pegawai <span style="color:#c0392b;">*</span></label>
                    <div style="position:relative;">
                        <select name="pegawai_id" class="form-input" required style="appearance:none;padding-right:36px;cursor:pointer;">
                            <option value="">-- Pilih Pegawai --</option>
                            @foreach($pegawai as $p)
                            <option value="{{ $p->id }}" {{ old('pegawai_id')==$p->id?'selected':'' }}>
                                {{ $p->nama }} — {{ $p->jabatan }}
                            </option>
                            @endforeach
                        </select>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2.5" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);pointer-events:none;"><polyline points="6 9 12 15 18 9"/></svg>
                    </div>
                    @error('pegawai_id')<p style="color:#c0392b;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                {{-- Tanggal --}}
                <div style="margin-bottom:20px;">
                    <label class="form-label">Tanggal <span style="color:#c0392b;">*</span></label>
                    <input type="date" name="tanggal" class="form-input"
                           value="{{ old('tanggal', now()->toDateString()) }}" required>
                    @error('tanggal')<p style="color:#c0392b;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                {{-- Sesi --}}
                <div style="margin-bottom:20px;">
                    <label class="form-label">Sesi <span style="color:#c0392b;">*</span></label>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">

                        @foreach([
                            ['pagi',      'Apel Pagi',       '08.00 – 08.30'],
                            ['sore',      'Apel Sore/Siang', '15.00 / 13.00'],
                            ['full_day',  'Sehari Penuh',    'Pagi & Sore'],
                        ] as [$val, $label, $sub])
                        <label style="cursor:pointer;">
                            <input type="radio" name="sesi" value="{{ $val }}"
                                   {{ old('sesi')==$val?'checked':'' }}
                                   class="sesi-radio" style="display:none;">
                            <div class="sesi-card" data-val="{{ $val }}" style="
                                border: 1.5px solid var(--cream-dark);
                                border-radius: 10px;
                                padding: 14px 12px;
                                text-align: center;
                                transition: all 0.2s;
                                background: var(--cream);
                            ">
                                <p style="font-size:13px;font-weight:600;color:var(--navy);margin-bottom:3px;">{{ $label }}</p>
                                <p style="font-size:11px;color:var(--text-muted);">{{ $sub }}</p>
                            </div>
                        </label>
                        @endforeach

                    </div>
                    @error('sesi')<p style="color:#c0392b;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                {{-- Jenis Ketidakhadiran --}}
                <div style="margin-bottom:20px;">
                    <label class="form-label">Jenis Ketidakhadiran <span style="color:#c0392b;">*</span></label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">

                        @foreach([
                            ['sakit',      'S',  'Sakit'],
                            ['izin',       'I',  'Izin'],
                            ['cuti',       'C',  'Cuti'],
                            ['dinas_luar', 'DL', 'Dinas Luar'],
                            ['alfa',       'A',  'Alfa'],
                        ] as [$val, $kode, $label])
                        <label style="cursor:pointer;">
                            <input type="radio" name="jenis" value="{{ $val }}"
                                   {{ old('jenis')==$val?'checked':'' }}
                                   class="jenis-radio" style="display:none;">
                            <div class="jenis-card" data-val="{{ $val }}" style="
                                border: 1.5px solid var(--cream-dark);
                                border-radius: 10px;
                                padding: 12px 16px;
                                display: flex;
                                align-items: center;
                                gap: 12px;
                                transition: all 0.2s;
                                background: var(--cream);
                            ">
                                <div style="
                                    width: 32px; height: 32px;
                                    background: var(--navy);
                                    color: var(--gold);
                                    border-radius: 8px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    font-size: 11px;
                                    font-weight: 800;
                                    letter-spacing: 0.02em;
                                    flex-shrink: 0;
                                ">{{ $kode }}</div>
                                <span style="font-size:14px;font-weight:600;color:var(--navy);">{{ $label }}</span>
                            </div>
                        </label>
                        @endforeach

                    </div>
                    @error('jenis')<p style="color:#c0392b;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                {{-- Keterangan --}}
                <div style="margin-bottom:28px;">
                    <label class="form-label">Keterangan <span style="font-weight:400;color:var(--text-muted);">(opsional)</span></label>
                    <textarea name="keterangan" class="form-input" rows="3"
                              placeholder="cth. Sakit demam, ada surat dokter..."
                              style="resize:vertical;padding-right:16px;">{{ old('keterangan') }}</textarea>
                </div>

                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn-primary" style="padding:12px 28px;font-size:15px;">
                        💾 Simpan Data Izin
                    </button>
                    <a href="{{ route('izin.index') }}" class="btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Highlight sesi
document.querySelectorAll('.sesi-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.sesi-card').forEach(card => {
            card.style.borderColor = 'var(--cream-dark)';
            card.style.background  = 'var(--cream)';
            card.style.boxShadow   = 'none';
            card.querySelector('p').style.color = 'var(--navy)';
        });
        const card = this.nextElementSibling;
        card.style.borderColor = 'var(--navy)';
        card.style.background  = '#fff';
        card.style.boxShadow   = '0 0 0 3px rgba(15,37,69,0.08)';
    });
});

// Highlight jenis
document.querySelectorAll('.jenis-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.jenis-card').forEach(card => {
            card.style.borderColor = 'var(--cream-dark)';
            card.style.background  = 'var(--cream)';
            card.style.boxShadow   = 'none';
        });
        const card = this.nextElementSibling;
        card.style.borderColor = 'var(--navy)';
        card.style.background  = '#fff';
        card.style.boxShadow   = '0 0 0 3px rgba(15,37,69,0.08)';
    });
});

// Restore pilihan lama
const oldSesi = '{{ old("sesi") }}';
if (oldSesi) {
    const card = document.querySelector(`.sesi-card[data-val="${oldSesi}"]`);
    if (card) {
        card.style.borderColor = 'var(--navy)';
        card.style.background  = '#fff';
        card.style.boxShadow   = '0 0 0 3px rgba(15,37,69,0.08)';
    }
}

const oldJenis = '{{ old("jenis") }}';
if (oldJenis) {
    const card = document.querySelector(`.jenis-card[data-val="${oldJenis}"]`);
    if (card) {
        card.style.borderColor = 'var(--navy)';
        card.style.background  = '#fff';
        card.style.boxShadow   = '0 0 0 3px rgba(15,37,69,0.08)';
    }
}
</script>
@endpush