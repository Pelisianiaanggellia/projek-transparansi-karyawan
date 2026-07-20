<?php

namespace App\Services;

use App\Models\Event;
use Carbon\Carbon;

class HolidayService
{
    public static function isHoliday($date)
    {
        // Ambil semua tanggal dari tabel events dan ubah ke format Y-m-d
        // Ubah baris 13 di app/Services/HolidayService.php menjadi:
$holidays = Event::pluck('start_date')->map(function ($date) {
    return Carbon::parse($date)->format('Y-m-d');
})->toArray();

        $d = Carbon::parse($date);
        // Return true jika hari Minggu ATAU ada di daftar events
        return $d->isSunday() || in_array($d->format('Y-m-d'), $holidays);
    }
   public static function getAllHolidays()
{
    // Mengambil libur nasional dari database
    $holidays = \App\Models\Event::where('category', 'holiday')
        ->pluck('start_date')
        ->map(function ($date) {
            return \Carbon\Carbon::parse($date)->format('Y-m-d');
        })->toArray();
    
    return $holidays; // Kita kembalikan ini saja
}}