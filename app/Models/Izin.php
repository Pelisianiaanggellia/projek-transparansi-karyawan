<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Izin extends Model
{
    use LogsActivity;
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     */
    protected $table = 'surat_tugas';

    /**
     * Kolom yang boleh diisi (Mass Assignment).
     * Lebih aman daripada $guarded = [] untuk mencegah user iseng kirim data ilegal.
     */
    protected $fillable = [
        'user_id',

        'jabatan',
        'nomor_surat',
        'tujuan_kota',
        'periode_tugas',
        'jam_berangkat',
        'transportasi',
        'penginapan',
        'uang_muka',
        'tugas_detail',
        'status_approval',
        'pemberi_tugas_id',
    ];

    /**
     * Casting atribut.
     * Ini penting supaya kamu bisa pakai fungsi ->format() langsung di Blade
     * tanpa perlu Carbon::parse() manual terus-menerus.
     */
    protected $casts = [
        'periode_tugas' => 'date',
        'uang_muka' => 'decimal:2',
    ];

    /**
     * Relasi: Satu Surat Tugas dimiliki oleh satu Karyawan (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi: Siapa yang memberikan tugas (Jika ada kolom pemberi_tugas_id).
     */
    public function pemberiTugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemberi_tugas_id');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()    // Mencatat semua perubahan kolom secara otomatis
            ->logOnlyDirty();  // Hanya mencatat kalau ada data yang berubah
    }
}
