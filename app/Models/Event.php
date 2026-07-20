<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database jika namanya bukan 'events'
    protected $table = 'events';

    // Menentukan kolom yang boleh diisi (mass assignable)
    protected $fillable = [
        'title',
        'start_date',
        'category',
        'description'
    ];

    // Jika Anda ingin Laravel menganggap start_date sebagai objek tanggal
    protected $casts = [
        'start_date' => 'date',
    ];
}