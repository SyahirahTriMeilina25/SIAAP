<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class IzinController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?? now()->toDateString();
        $data    = Izin::with('pegawai')
                       ->whereDate('tanggal', $tanggal)
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('izin.index', compact('data', 'tanggal'));
    }

    public function create()
    {
        $pegawai = Pegawai::orderBy('nama')->get();
        return view('izin.create', compact('pegawai'));
    }

    public function store(Request $request)
{
    $request->validate([
        'pegawai_id'  => 'required|exists:pegawai,id',
        'tanggal'     => 'required|date',
        'sesi'        => 'required|in:pagi,sore,full_day',
        'jenis'       => 'required|in:sakit,izin,cuti,dinas_luar,alfa',
        'keterangan'  => 'nullable|string|max:500',
    ]);

    $pegawai = \App\Models\Pegawai::find($request->pegawai_id);

    // Cek apakah sudah ada absensi scan (hadir/terlambat) di sesi ini
    if ($request->sesi === 'full_day') {
        $sudahScan = \App\Models\Absensi::where('pegawai_id', $request->pegawai_id)
                                        ->where('tanggal', $request->tanggal)
                                        ->exists();
    } else {
        $sudahScan = \App\Models\Absensi::where('pegawai_id', $request->pegawai_id)
                                        ->where('tanggal', $request->tanggal)
                                        ->where('sesi', $request->sesi)
                                        ->exists();
    }

    if ($sudahScan) {
        return back()
            ->withInput()
            ->with('error', $pegawai->nama . ' sudah tercatat hadir atau terlambat di sesi tersebut. Tidak bisa diisi izin!');
    }

    // Cek apakah sudah ada izin di sesi ini
    if ($request->sesi === 'full_day') {
        $sudahIzin = Izin::where('pegawai_id', $request->pegawai_id)
                         ->where('tanggal', $request->tanggal)
                         ->exists();
    } else {
        $sudahIzin = Izin::where('pegawai_id', $request->pegawai_id)
                         ->where('tanggal', $request->tanggal)
                         ->where('sesi', $request->sesi)
                         ->exists();
    }

    if ($sudahIzin) {
        return back()
            ->withInput()
            ->with('error', $pegawai->nama . ' sudah ada catatan izin di sesi tersebut!');
    }

    Izin::create([
        'pegawai_id' => $request->pegawai_id,
        'tanggal'    => $request->tanggal,
        'sesi'       => $request->sesi,
        'jenis'      => $request->jenis,
        'keterangan' => $request->keterangan,
    ]);

    return redirect()->route('izin.index')
                     ->with('success', 'Data izin ' . $pegawai->nama . ' berhasil disimpan!');
}

    public function destroy(Izin $izin)
    {
        $izin->delete();
        return back()->with('success', 'Data izin berhasil dihapus!');
    }
}