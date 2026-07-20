<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Kontrak extends Model
{
    use HasFactory;
    use LogsActivity;

    // Menentukan nama tabel secara spesifik
    protected $table = 'kontraks';

    // Daftarkan kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'jenis_kontrak',
        'status_karyawan',
        'kontrak_karyawan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    /**
     * Hubungkan kontrak kembali ke data User/Karyawan
     */
   public function user() {
    return $this->belongsTo(User::class, 'user_id');
}
public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()    // Mencatat semua perubahan kolom secara otomatis
            ->logOnlyDirty();  // Hanya mencatat kalau ada data yang berubah
    }
}
