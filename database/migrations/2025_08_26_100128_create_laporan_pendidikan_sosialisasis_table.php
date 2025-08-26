<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_pendidikan_sosialisasis', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_kegiatan', ['Sosialisasi', 'Pendidikan Dasar']);
            $table->integer('jumlah_peserta');
            $table->string('fasilitator');
            $table->string('co_fasilitator')->nullable();
            $table->date('tanggal_kegiatan');
            $table->decimal('jumlah_biaya', 15, 2)->default(0);
            $table->string('daftar_hadir')->nullable(); // Upload daftar hadir
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_pendidikan_sosialisasis');
    }
};
