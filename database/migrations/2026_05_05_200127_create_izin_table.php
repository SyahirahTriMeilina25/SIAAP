<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai')->onDelete('cascade');
            $table->date('tanggal');
            $table->enum('sesi', ['pagi', 'sore', 'full_day']);
            $table->enum('jenis', ['sakit', 'izin', 'cuti', 'dinas_luar', 'alfa']);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Satu pegawai hanya bisa satu izin per sesi per hari
            $table->unique(['pegawai_id', 'tanggal', 'sesi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izin');
    }
};