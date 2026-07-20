<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
class Absensi extends Model
{
    use LogsActivity;
    use HasFactory;

    // Menentukan nama tabel (opsional jika nama tabel kamu 'absensis')
    protected $table = 'absensis';

    // Kolom yang boleh diisi/edit secara massal
    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'sumber'
    ];

    /**
     * Relasi ke model User
     * Agar kita bisa mengambil nama karyawan dari data absensi
     */
    public function user()
{
    // Ini menghubungkan kolom user_id di tabel absensis ke tabel users
    return $this->belongsTo(User::class, 'user_id');
}
public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()    // Mencatat semua perubahan kolom secara otomatis
            ->logOnlyDirty();  // Hanya mencatat kalau ada data yang berubah
    }
}
