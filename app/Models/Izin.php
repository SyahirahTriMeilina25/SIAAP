<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $table = 'izin';

    protected $fillable = ['pegawai_id', 'tanggal', 'sesi', 'jenis', 'keterangan'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    // Label tampilan
    public function getLabelJenisAttribute(): string
    {
        return match($this->jenis) {
            'sakit'      => '🤒 Sakit',
            'izin'       => '📋 Izin',
            'cuti'       => '🌴 Cuti',
            'dinas_luar' => '✈️ Dinas Luar',
            'alfa'       => '❌ Alfa',
            default      => $this->jenis,
        };
    }

    public function getBadgeClassAttribute(): string
    {
        return match($this->jenis) {
            'sakit'      => 'badge-sakit',
            'izin'       => 'badge-izin',
            'cuti'       => 'badge-cuti',
            'dinas_luar' => 'badge-dinas',
            'alfa'       => 'badge-alfa',
            default      => '',
        };
    }
}