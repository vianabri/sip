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
        Schema::create('pendampingan_komunitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_komunitas');
            $table->string('tempat_pendampingan');
            $table->text('deskripsi')->nullable();
            $table->integer('jumlah_peserta')->default(0);
            $table->text('catatan')->nullable();
            $table->string('komter')->nullable();
            $table->string('fasilitator')->nullable();
            $table->string('notulis')->nullable();
            $table->string('dokumentasi')->nullable();
            $table->date('tanggal_kegiatan');
            $table->foreignId('pengaju_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
        Schema::create('pendampingan_staf', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendampingan_id')->constrained('pendampingan_komunitas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendampingan_staf');
        Schema::dropIfExists('pendampingan_komunitas');
    }
};
