<?php

namespace App\Imports;

use App\Models\Absensi;
use App\Models\User;
use Carbon\Carbon;

class AbsensiImport
{
    public function importCsv($filePath)
    {
        $handle = fopen($filePath, 'r');

        // 1. Cari baris header (baris yang mengandung kata 'nik')
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $row = array_map('strtolower', array_map('trim', $data));
            if (in_array('nik', $row)) {
                break; // Header ditemukan, lanjut ke data berikutnya
            }
        }

        // 2. Loop data setelah header
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Skip jika baris kosong
            if (empty(array_filter($data))) continue;

            $nikExcel   = trim($data[0] ?? '');
            $tanggalRaw = trim($data[2] ?? '');
            $rawMasuk   = trim($data[3] ?? '');
            $rawPulang  = trim($data[4] ?? '');
            $statusRaw  = strtolower(trim($data[5] ?? ''));

            // Cari User berdasarkan NIK
            $user = User::where('nik', (string)$nikExcel)->first();
            if (!$user) continue;

            // Parse Tanggal
            try {
                $tanggal = Carbon::parse(str_replace('/', '-', $tanggalRaw))->format('Y-m-d');
            } catch (\Exception $e) { continue; }

            // Simpan atau Update
            Absensi::updateOrCreate(
                ['user_id' => $user->id, 'tanggal' => $tanggal],
                [
                    'jam_masuk'  => $this->formatJam($rawMasuk, null),
                    'jam_pulang' => $this->formatJam($rawPulang, null),
                    'status' => !empty($statusRaw) ? ucfirst($statusRaw) : 'Mangkir',
                    'sumber'     => 'Fingerprint'

                ]
            );
        }
        fclose($handle);
    }

    // Metode helper yang tadi hilang
    private function formatJam($jam, $default)
    {
        try {
            return Carbon::parse($jam)->format('H:i:s');
        } catch (\Exception $e) {
            return $default;
        }
    }
}
