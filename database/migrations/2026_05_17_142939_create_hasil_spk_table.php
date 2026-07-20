<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('hasil_spk', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->float('skor_akhir'); // Nilai V (0 - 1)
        $table->string('rekomendasi'); // Contoh: Sangat Layak, Layak, dsb.
        $table->json('data_mentah'); // Snapshot: {kehadiran: 98, tepat_waktu: 95, jam_kerja: 168.5}
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_spk');
    }
};
