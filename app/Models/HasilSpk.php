<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class HasilSpk extends Model
{
    use LogsActivity;
    protected $table = 'hasil_spk';

    // TAMBAHKAN BAGIAN INI:
    protected $fillable = [
        'user_id',
        'skor_akhir',
        'rekomendasi',
        'data_mentah',
        'created_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()    // Mencatat semua perubahan kolom secara otomatis
            ->logOnlyDirty();  // Hanya mencatat kalau ada data yang berubah
    }
}
