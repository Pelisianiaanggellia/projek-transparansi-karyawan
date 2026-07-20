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
    Schema::table('surat_tugas', function (Blueprint $table) {
        // Tambahkan semua kolom yang belum ada di database Anda
        $table->string('nomor_surat')->nullable();
        $table->string('tujuan_kota')->nullable();
        $table->string('periode_tugas')->nullable();
        $table->string('jam_berangkat')->nullable();
        $table->string('transportasi')->nullable();
        $table->string('jabatan')->nullable();
        $table->string('departmen')->nullable();
        $table->string('penginapan')->nullable();
        $table->decimal('uang_muka', 15, 2)->nullable();
        $table->text('tugas_detail')->nullable();
        $table->string('status_approval')->default('pending');
    });
}
    public function down(): void
    {
        //
    }
};
