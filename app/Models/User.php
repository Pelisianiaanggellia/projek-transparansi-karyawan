<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\SuratTugas;
use App\Models\HasilSpk;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use LogsActivity;
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'nik',
    'jabatan',
    'status_karyawan',
    'gaji_per_hari',
    'profile_photo_path',
    'gaji_per_hari',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * ==========================================
     * RELASI DATABASES (Eager Loading Eloquent)
     * ==========================================
     */

    /**
     * RELASI: Satu karyawan bisa memiliki banyak riwayat kontrak kerja (One-to-Many)
     */
    // Tambahkan di dalam class User
public function kontrak()
{
    // Asumsi relasi ke tabel kontrak berdasarkan user_id
    // Menambahkan ->where('status', 'aktif') agar hanya yang aktif yang muncul
    return $this->hasOne(Kontrak::class, 'user_id', 'id')->where('status', 'aktif');
}

public function absensis() {
    return $this->hasMany(Absensi::class, 'user_id'); // Sesuaikan 'user_id' dengan nama kolom foreign key Anda
}
// Tambahkan ini di app/Models/User.php jika belum ada
// Tambahkan/sesuaikan di User.php
public function suratTugas() {
    return $this->hasMany(SuratTugas::class, 'user_id');
}

public function hasilSpk() {
    return $this->hasMany(HasilSpk::class, 'user_id');
}
public function getGajiPerHariAttribute()
{
    // Mengambil data dari array attributes untuk menghindari error "Undefined property"
    $attributes = $this->getAttributes();
    $gajiDatabase = isset($attributes['gaji_per_hari']) ? $attributes['gaji_per_hari'] : 0;

    if ($gajiDatabase > 0) {
        return $gajiDatabase;
    }

    $jabatan = strtolower($this->jabatan ?? '');
    return match(true) {
        str_contains($jabatan, 'mandor') => 180350,
        str_contains($jabatan, 'kerani') => 160350,
        str_contains($jabatan, 'operator quick') => 154800,
        default => 142805,
    };
}
public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()    // Mencatat semua perubahan kolom secara otomatis
            ->logOnlyDirty();  // Hanya mencatat kalau ada data yang berubah
    }
    public function actions() {
    // Ganti \App\Models\Activity::class menjadi \App\Models\ActivityLog::class
return $this->hasMany(\App\Models\ActivityLog::class, 'causer_id');
}
}
