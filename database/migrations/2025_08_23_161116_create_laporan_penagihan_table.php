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
                Schema::create('laporan_penagihans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_nasabah');
            $table->date('tanggal_tagihan');
            $table->decimal('jumlah_tagihan', 15, 2);
            $table->enum('status', ['pending','lunas','terlambat'])->default('pending');
            $table->text('keterangan')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->foreignId('penginput_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_penagihan');
    }
};
