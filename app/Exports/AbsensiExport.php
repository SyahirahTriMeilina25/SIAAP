<?php

namespace App\Exports;

use App\Models\Absensi;
use App\Models\Izin;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AbsensiExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    protected $tanggal;
    protected $sesi;

    public function __construct($tanggal, $sesi = null)
    {
        $this->tanggal = $tanggal;
        $this->sesi    = $sesi;
    }

    public function collection()
    {
        // Data absensi scan
        $queryAbsensi = Absensi::with('pegawai')->whereDate('tanggal', $this->tanggal);
        if ($this->sesi) $queryAbsensi->where('sesi', $this->sesi);
        $absensi = $queryAbsensi->orderBy('jam_scan')->get();

        // Data izin
        $queryIzin = Izin::with('pegawai')->whereDate('tanggal', $this->tanggal);
        if ($this->sesi && $this->sesi !== 'full_day') $queryIzin->where('sesi', $this->sesi);
        $izin = $queryIzin->get();

        $rows = collect();

        // Baris header section kehadiran
        $rows->push([
            'No'         => '--- DATA KEHADIRAN ---',
            'NIP'        => '',
            'Nama'       => '',
            'Jabatan'    => '',
            'Departemen' => '',
            'Tanggal'    => '',
            'Sesi'       => '',
            'Jam/Jenis'  => '',
            'Status/Ket' => '',
        ]);

        // Data absensi
        foreach ($absensi as $i => $a) {
            $rows->push([
                'No'         => $i + 1,
                'NIP'        => $a->pegawai->nip,
                'Nama'       => $a->pegawai->nama,
                'Jabatan'    => $a->pegawai->jabatan,
                'Departemen' => $a->pegawai->departemen,
                'Tanggal'    => $a->tanggal,
                'Sesi'       => ucfirst($a->sesi),
                'Jam/Jenis'  => substr($a->jam_scan, 0, 5),
                'Status/Ket' => ucfirst($a->status),
            ]);
        }

        if ($absensi->isEmpty()) {
            $rows->push([
                'No'         => '',
                'NIP'        => 'Tidak ada data kehadiran',
                'Nama'       => '', 'Jabatan' => '', 'Departemen' => '',
                'Tanggal'    => '', 'Sesi'    => '', 'Jam/Jenis'  => '', 'Status/Ket' => '',
            ]);
        }

        // Baris kosong pemisah
        $rows->push(array_fill_keys(
            ['No','NIP','Nama','Jabatan','Departemen','Tanggal','Sesi','Jam/Jenis','Status/Ket'], ''
        ));

        // Baris header section izin
        $rows->push([
            'No'         => '--- IZIN & KETIDAKHADIRAN ---',
            'NIP'        => '',
            'Nama'       => '',
            'Jabatan'    => '',
            'Departemen' => '',
            'Tanggal'    => '',
            'Sesi'       => '',
            'Jam/Jenis'  => '',
            'Status/Ket' => '',
        ]);

        // Data izin
        foreach ($izin as $i => $iz) {
            $rows->push([
                'No'         => $i + 1,
                'NIP'        => $iz->pegawai->nip,
                'Nama'       => $iz->pegawai->nama,
                'Jabatan'    => $iz->pegawai->jabatan,
                'Departemen' => $iz->pegawai->departemen,
                'Tanggal'    => $iz->tanggal,
                'Sesi'       => match($iz->sesi) {
                    'pagi'     => 'Pagi',
                    'sore'     => 'Sore',
                    'full_day' => 'Sehari Penuh',
                    default    => $iz->sesi,
                },
                'Jam/Jenis'  => match($iz->jenis) {
                    'sakit'      => 'Sakit',
                    'izin'       => 'Izin',
                    'cuti'       => 'Cuti',
                    'dinas_luar' => 'Dinas Luar',
                    'alfa'       => 'Alfa',
                    default      => $iz->jenis,
                },
                'Status/Ket' => $iz->keterangan ?? '-',
            ]);
        }

        if ($izin->isEmpty()) {
            $rows->push([
                'No'         => '',
                'NIP'        => 'Tidak ada data izin',
                'Nama'       => '', 'Jabatan' => '', 'Departemen' => '',
                'Tanggal'    => '', 'Sesi'    => '', 'Jam/Jenis'  => '', 'Status/Ket' => '',
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['No', 'NIP', 'Nama Pegawai', 'Jabatan', 'Departemen', 'Tanggal', 'Sesi', 'Jam / Jenis', 'Status / Keterangan'];
    }

    public function title(): string
    {
        return 'Rekap Absensi';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 20,
            'C' => 28,
            'D' => 22,
            'E' => 20,
            'F' => 14,
            'G' => 14,
            'H' => 16,
            'I' => 28,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        // Style header kolom (baris 1)
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F2545']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Styling per baris
        for ($i = 2; $i <= $lastRow; $i++) {
            $val = $sheet->getCell('A' . $i)->getValue();

            // Baris section label
            if (str_contains((string)$val, '---')) {
                $sheet->getStyle('A' . $i . ':I' . $i)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'C9A84C']],
                ]);
                $sheet->mergeCells('A' . $i . ':I' . $i);
                $sheet->getStyle('A' . $i)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                continue;
            }

            // Baris kosong pemisah
            if ($val === '') continue;

            // Warna selang-seling baris data
            if (is_numeric($val) && $val % 2 == 0) {
                $sheet->getStyle('A' . $i . ':I' . $i)->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F9F6F0']],
                ]);
            }

            // Warna status kehadiran (kolom I)
            $status = strtolower((string)$sheet->getCell('I' . $i)->getValue());
            if ($status === 'hadir') {
                $sheet->getStyle('I' . $i)->applyFromArray([
                    'font' => ['color' => ['rgb' => '1a6b42'], 'bold' => true],
                ]);
            } elseif ($status === 'terlambat') {
                $sheet->getStyle('I' . $i)->applyFromArray([
                    'font' => ['color' => ['rgb' => '8a5a00'], 'bold' => true],
                ]);
            }

            // Warna jenis izin (kolom H)
            $jenis = strtolower((string)$sheet->getCell('H' . $i)->getValue());
            $color = match($jenis) {
                'sakit'      => '8a1a4a',
                'izin'       => '1a4a8a',
                'cuti'       => '2a6a10',
                'dinas luar' => '4a2080',
                'alfa'       => '8a1a1a',
                default      => '',
            };
            if ($color) {
                $sheet->getStyle('H' . $i)->applyFromArray([
                    'font' => ['color' => ['rgb' => $color], 'bold' => true],
                ]);
            }
        }

        // Border semua sel
        $sheet->getStyle('A1:I' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color'       => ['rgb' => 'E8E0D0'],
                ],
            ],
        ]);

        // Center kolom tertentu
        $sheet->getStyle('A1:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F1:H' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(20);

        return [];
    }
}