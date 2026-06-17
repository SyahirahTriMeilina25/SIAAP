<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pegawai;

class DashboardController extends Controller
{
    public function index()
    {
        $today          = now()->toDateString();
        $totalPegawai   = Pegawai::count();
        $hadirPagi      = Absensi::whereDate('tanggal', $today)->where('sesi', 'pagi')->count();
        $hadirSore      = Absensi::whereDate('tanggal', $today)->where('sesi', 'sore')->count();
        $terlambat      = Absensi::whereDate('tanggal', $today)->where('status', 'terlambat')->count();
        $absensiHariIni = Absensi::with('pegawai')
                                 ->whereDate('tanggal', $today)
                                 ->latest()
                                 ->take(15)
                                 ->get();

        return view('dashboard', compact(
            'totalPegawai', 'hadirPagi', 'hadirSore', 'terlambat', 'absensiHariIni'
        ));
    }
}