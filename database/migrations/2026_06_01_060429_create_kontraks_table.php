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
        Schema::create('kontraks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('jenis_kontrak'); // Untuk menampung 'Kontrak Kerja', 'Karyawan Tetap', dll.
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable(); // Bisa dikosongkan jika karyawan tetap
            $table->string('status')->default('aktif'); // Menandakan kontrak sedang aktif atau tidak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontraks');
    }
};
