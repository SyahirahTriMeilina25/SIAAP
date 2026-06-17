<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::latest()->paginate(20);
        return view('pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('pegawai.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip'        => 'required|unique:pegawai',
            'nama'       => 'required',
            'jabatan'    => 'required',
            'departemen' => 'required',
        ]);

        // Buat token unik untuk QR
        $token = Str::uuid()->toString();

        // Buat folder jika belum ada
        $folder = public_path('qrcodes');
        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }

        // Generate file QR
        $filename = 'qr_' . $token . '.svg';
        QrCode::format('svg')
              ->size(300)
              ->errorCorrection('H')
              ->generate($token, $folder . '/' . $filename);

        Pegawai::create([
            'nip'        => $request->nip,
            'nama'       => $request->nama,
            'jabatan'    => $request->jabatan,
            'departemen' => $request->departemen,
            'qr_token'   => $token,
            'qr_code'    => 'qrcodes/' . $filename,
        ]);

        return redirect()->route('pegawai.index')
                         ->with('success', 'Pegawai berhasil didaftarkan dan QR sudah dibuat!');
    }

    public function edit(Pegawai $pegawai)
    {
        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nip'        => 'required|unique:pegawai,nip,' . $pegawai->id,
            'nama'       => 'required',
            'jabatan'    => 'required',
            'departemen' => 'required',
        ]);

        $pegawai->update([
            'nip'        => $request->nip,
            'nama'       => $request->nama,
            'jabatan'    => $request->jabatan,
            'departemen' => $request->departemen,
        ]);

        return redirect()->route('pegawai.index')
                         ->with('success', 'Data pegawai berhasil diperbarui!');
    }

    public function destroy(Pegawai $pegawai)
    {
        // Hapus file QR jika ada
        if ($pegawai->qr_code && file_exists(public_path($pegawai->qr_code))) {
            unlink(public_path($pegawai->qr_code));
        }

        $pegawai->delete();

        return redirect()->route('pegawai.index')
                         ->with('success', 'Pegawai berhasil dihapus!');
    }

    public function cetakQr(Pegawai $pegawai)
    {
        return view('pegawai.cetak-qr', compact('pegawai'));
    }
}