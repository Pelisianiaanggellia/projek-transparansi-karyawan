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
    Schema::create('izins', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('jabatan');
        $table->string('departmen');
        $table->text('tugas');
        $table->string('tujuan');
        $table->date('tgl_tugas');
        $table->time('jam');
        $table->string('transportasi');
        $table->string('penginapan');
        $table->integer('uang_muka');
        // Ini kuncinya: Status awal otomatis 'menunggu'
        $table->enum('status', ['menunggu', 'proses', 'disetujui', 'ditolak'])->default('menunggu');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('izins');
    }
};
