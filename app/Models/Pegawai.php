<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = ['nip', 'nama', 'jabatan', 'departemen', 'qr_token', 'qr_code'];

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }
}