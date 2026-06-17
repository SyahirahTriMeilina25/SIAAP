@extends('layouts.app')
@section('title','Tambah Pegawai')
@section('page-title','Tambah Pegawai')
@section('page-subtitle','Daftarkan pegawai baru ke sistem')

@section('content')
<div style="max-width:680px;">
    <div class="card">
        <div class="card-header">
            <p style="font-family:'Playfair Display',serif;font-size:16px;">Formulir Pendaftaran Pegawai</p>
            <p style="font-size:12px;color:rgba(255,255,255,0.5);margin-top:3px;">QR akan otomatis digenerate setelah disimpan</p>
        </div>
        <div style="padding:28px;">
            <form method="POST" action="{{ route('pegawai.store') }}">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                    <div>
                        <label class="form-label">NIP <span style="color:#c0392b;">*</span></label>
                        <input type="text" name="nip" class="form-input" placeholder="Nomor Induk Pegawai" value="{{ old('nip') }}" required>
                        @error('nip')<p style="color:#c0392b;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Nama Lengkap <span style="color:#c0392b;">*</span></label>
                        <input type="text" name="nama" class="form-input" placeholder="Nama sesuai dokumen" value="{{ old('nama') }}" required>
                        @error('nama')<p style="color:#c0392b;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:28px;">
                    <div>
                        <label class="form-label">Jabatan <span style="color:#c0392b;">*</span></label>
                        <input type="text" name="jabatan" class="form-input" placeholder="cth. Staf Administrasi" value="{{ old('jabatan') }}" required>
                    </div>
                    <div>
                        <label class="form-label">Departemen / Bidang <span style="color:#c0392b;">*</span></label>
                        <input type="text" name="departemen" class="form-input" placeholder="cth. Kepegawaian" value="{{ old('departemen') }}" required>
                    </div>
                </div>
                <div style="background:var(--cream);border:1px solid var(--cream-dark);border-radius:10px;padding:14px 18px;display:flex;align-items:center;gap:12px;margin-bottom:28px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--navy-light)" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <p style="font-size:13px;color:var(--text-mid);">QR Code akan otomatis digenerate. Cetak dari halaman daftar pegawai.</p>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn-primary" style="padding:12px 28px;font-size:15px;">💾 Daftarkan & Buat QR</button>
                    <a href="{{ route('pegawai.index') }}" class="btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection