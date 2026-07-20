<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Absensi;
use Carbon\Carbon;

class AbsensiMassalSeeder extends Seeder
{
    public function run()
    {
        // 1. Ambil semua user KECUALI ID 7
        $users = User::where('id', '!=', 7)->get();

        $start = Carbon::create(2026, 1, 1);
        $end = Carbon::now();

        foreach ($users as $user) {
            $current = $start->copy();

            while ($current <= $end) {
                if ($current->isWeekday()) {

                    // Kuncinya di sini: Kita acak statusnya
                    $acak = rand(1, 100);

                    if ($acak <= 80) {
                        // 80% kemungkinan Hadir
                        $status = 'hadir';
                        $jam_masuk = '08:00:00';
                        $jam_pulang = '17:00:00';
                    } elseif ($acak <= 90) {
                        // 10% kemungkinan Terlambat
                        $status = 'terlambat';
                        $jam_masuk = '08:' . rand(10, 30) . ':00'; // Telat antara 10-30 menit
                        $jam_pulang = '17:00:00';
                    } elseif ($acak <= 95) {
                        // 5% kemungkinan Izin
                        $status = 'izin';
                        $jam_masuk = null;
                        $jam_pulang = null;
                    } else {
                        // 5% sisanya Alpa (Bolong)
                        $status = 'alpa';
                        $jam_masuk = null;
                        $jam_pulang = null;
                    }

                    Absensi::updateOrCreate(
                        ['user_id' => $user->id, 'tanggal' => $current->toDateString()],
                        [
                            'jam_masuk'  => $jam_masuk,
                            'jam_pulang' => $jam_pulang,
                            'status'     => $status,
                            'sumber'     => 'Sistem',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
                $current->addDay();
            }
        }

        $this->command->info('Data absen acak berhasil dibuat! Kalender sekarang terlihat lebih manusiawi.');
    }
}
