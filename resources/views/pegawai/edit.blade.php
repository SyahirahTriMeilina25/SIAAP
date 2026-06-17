@extends('layouts.app')
@section('title','Edit Pegawai')
@section('page-title','Edit Pegawai')
@section('page-subtitle','Perbarui data pegawai')

@section('content')
<div style="max-width:680px;">
    <div class="card">
        <div class="card-header">
            <p style="font-family:'Playfair Display',serif;font-size:16px;">Edit Data Pegawai</p>
        </div>
        <div style="padding:28px;">
            <form method="POST" action="{{ route('pegawai.update',$pegawai) }}">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                    <div>
                        <label class="form-label">NIP <span style="color:#c0392b;">*</span></label>
                        <input type="text" name="nip" class="form-input" value="{{ old('nip',$pegawai->nip) }}" required>
                        @error('nip')<p style="color:#c0392b;font-size:12px;margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Nama Lengkap <span style="color:#c0392b;">*</span></label>
                        <input type="text" name="nama" class="form-input" value="{{ old('nama',$pegawai->nama) }}" required>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:28px;">
                    <div>
                        <label class="form-label">Jabatan <span style="color:#c0392b;">*</span></label>
                        <input type="text" name="jabatan" class="form-input" value="{{ old('jabatan',$pegawai->jabatan) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Departemen / Bidang <span style="color:#c0392b;">*</span></label>
                        <input type="text" name="departemen" class="form-input" value="{{ old('departemen',$pegawai->departemen) }}" required>
                    </div>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn-primary" style="padding:12px 28px;">💾 Simpan Perubahan</button>
                    <a href="{{ route('pegawai.index') }}" class="btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection