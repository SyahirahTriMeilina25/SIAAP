<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pegawai;
use App\Exports\AbsensiExport;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiController extends Controller
{
    // Halaman scan kamera
    public function scanPage()
    {
        return view('absensi.scan');
    }

    // Proses saat QR berhasil dibaca
    public function prosessScan(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        $pegawai = Pegawai::where('qr_token', $request->token)->first();

        if (!$pegawai) {
            return response()->json([
                'success' => false,
                'message' => '❌ QR tidak dikenali dalam sistem!'
            ], 404);
        }

        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggal  = $sekarang->toDateString();
        $jam      = $sekarang->format('H:i:s');
        $jamInt   = $sekarang->hour * 60 + $sekarang->minute;
        $hari     = $sekarang->dayOfWeek; // 0=Minggu, 1=Senin, ..., 5=Jumat, 6=Sabtu

        // Tentukan sesi dan status berdasarkan hari dan jam
        $sesi   = null;
        $status = null;

        // Minggu = libur, tidak ada apel
        if ($hari === 0) {
            return response()->json([
                'success' => false,
                'message' => '🏖️ Hari Minggu tidak ada apel!'
            ]);
        }

        // SENIN - SABTU: Apel Pagi 08.00 - 08.30
        if ($jamInt >= 480 && $jamInt <= 510) {
            $sesi   = 'pagi';
            $status = 'hadir';
        }
        // Setelah 08.30 sampai 09.00 = terlambat pagi
        elseif ($jamInt > 510 && $jamInt <= 540) {
            $sesi   = 'pagi';
            $status = 'terlambat';
        }

        // SENIN - KAMIS: Apel Sore 15.00 - 15.30
        elseif ($hari >= 1 && $hari <= 4 && $jamInt >= 900 && $jamInt <= 930) {
            $sesi   = 'sore';
            $status = 'hadir';
        }
        // Setelah 15.30 sampai 16.00 = terlambat sore (Senin-Kamis)
        elseif ($hari >= 1 && $hari <= 4 && $jamInt > 930 && $jamInt <= 960) {
            $sesi   = 'sore';
            $status = 'terlambat';
        }

        // JUMAT: Apel Siang 13.30 - 14.00
        elseif ($hari === 5 && $jamInt >= 810 && $jamInt <= 840) {
            $sesi   = 'sore';
            $status = 'hadir';
        }
        // Setelah 14.00 sampai 14.30 = terlambat siang Jumat
        elseif ($hari === 5 && $jamInt > 840 && $jamInt <= 870) {
            $sesi   = 'sore';
            $status = 'terlambat';
        }

        // SABTU: Apel Siang 13.00 - 13.30
        elseif ($hari === 6 && $jamInt >= 780 && $jamInt <= 810) {
            $sesi   = 'sore';
            $status = 'hadir';
        }
        // Setelah 13.30 sampai 14.00 = terlambat siang Sabtu
        elseif ($hari === 6 && $jamInt > 810 && $jamInt <= 840) {
            $sesi   = 'sore';
            $status = 'terlambat';
        }

        // Di luar semua jadwal
        if (!$sesi) {
            return response()->json([
                'success' => false,
                'message' => '⏰ Di luar jam apel!',
                'info'    => 'Pagi: 08.00-08.30 (Senin-Sabtu) | Sore: 15.00-15.30 (Senin-Kamis) | Jumat Siang: 13.30-14.00 | Sabtu Siang: 13.00-13.30'
            ]);
        }

        // Cek apakah sudah scan di sesi yang sama hari ini
        $sudahScan = Absensi::where('pegawai_id', $pegawai->id)
            ->where('tanggal', $tanggal)
            ->where('sesi', $sesi)
            ->exists();

        if ($sudahScan) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ ' . $pegawai->nama . ' sudah absen ' . $sesi . ' hari ini!'
            ]);
        }

        Absensi::create([
            'pegawai_id' => $pegawai->id,
            'tanggal'    => $tanggal,
            'sesi'       => $sesi,
            'jam_scan'   => $jam,
            'status'     => $status,
        ]);

        return response()->json([
            'success' => true,
            'message' => ($status === 'hadir' ? '✅' : '⚠️') . ' ' . $pegawai->nama,
            'nama'    => $pegawai->nama,
            'status'  => $status,
            'sesi'    => $sesi,
            'jam'     => $jam,
        ]);
    }

    // Halaman rekap
    public function rekap(Request $request)
    {
        $tanggal = $request->tanggal ?? now()->toDateString();
        $sesi    = $request->sesi;

        // Data absensi scan
        $queryAbsensi = Absensi::with('pegawai')->whereDate('tanggal', $tanggal);
        if ($sesi) $queryAbsensi->where('sesi', $sesi);
        $absensi = $queryAbsensi->orderBy('jam_scan')->get();

        // Data izin
        $queryIzin = \App\Models\Izin::with('pegawai')->whereDate('tanggal', $tanggal);
        if ($sesi) $queryIzin->where('sesi', $sesi);
        $izin = $queryIzin->get();

        return view('absensi.rekap', compact('absensi', 'izin', 'tanggal'));
    }

    // Export Excel
    public function exportExcel(Request $request)
    {
        $tanggal = $request->tanggal ?? now()->toDateString();
        $sesi    = $request->sesi;
    
        return Excel::download(
            new AbsensiExport($tanggal, $sesi),
            'absensi-' . $tanggal . '.xlsx'
        );
    }

    // Export PDF
    public function exportPdf(Request $request)
    {
        $tanggal = $request->tanggal ?? now()->toDateString();
        $sesi    = $request->sesi;

        $queryAbsensi = Absensi::with('pegawai')->whereDate('tanggal', $tanggal);
        if ($sesi) $queryAbsensi->where('sesi', $sesi);
        $absensi = $queryAbsensi->orderBy('jam_scan')->get();

        $queryIzin = \App\Models\Izin::with('pegawai')->whereDate('tanggal', $tanggal);
        if ($sesi && $sesi !== 'full_day') $queryIzin->where('sesi', $sesi);
        $izin = $queryIzin->get();

        $pdf = Pdf::loadView('absensi.pdf', compact('absensi', 'izin', 'tanggal'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('absensi-' . $tanggal . '.pdf');
    }
}
