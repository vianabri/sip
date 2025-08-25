<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_requests', function (Blueprint $table) {
            $table->id();
            $table->string('judul_kegiatan', 150);
            $table->date('tanggal_pengajuan');
            $table->text('deskripsi')->nullable();
            $table->integer('frekuensi')->default(1);
            $table->string('lama_kegiatan')->nullable();
            $table->integer('jumlah_peserta')->default(0);
            $table->enum('status', ['pending','disetujui','ditolak'])->default('pending');
            $table->foreignId('pengaju_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_requests');
    }
};
