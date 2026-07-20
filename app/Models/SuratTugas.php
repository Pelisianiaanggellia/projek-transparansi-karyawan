<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SuratTugas extends Model
{
    use LogsActivity;
    // Menentukan tabel yang digunakan sesuai dengan database
    protected $table = 'surat_tugas';

    // Menentukan primary key jika tidak menggunakan 'id' (tapi di sini pakai 'id', jadi ini opsional)
    protected $primaryKey = 'id';

    // Mendefinisikan kolom yang bisa diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'nomor_surat',
        'tujuan_kota',
        'periode_tugas',
        'jam_berangkat',
        'transportasi',
        'jabatan',
        'departmen',
        'penginapan',
        'uang_muka',
        'tugas_detail',
        'status_approval'
    ];

    // Relasi balik ke User (Opsional, tapi disarankan)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()    // Mencatat semua perubahan kolom secara otomatis
            ->logOnlyDirty();  // Hanya mencatat kalau ada data yang berubah
    }
}
