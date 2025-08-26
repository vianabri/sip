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
        Schema::create('laporan_kredit_lalais', function (Blueprint $table) {
        $table->id();
        $table->decimal('total_kl', 15, 2); // Kredit Lalai
        $table->decimal('total_kb', 15, 2); // Kredit Beredar
        $table->date('tanggal');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kredit_lalais');
    }
};
