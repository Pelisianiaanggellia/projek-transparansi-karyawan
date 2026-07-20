<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use App\Services\HolidayService; // Import Service
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function rekapAbsensi(Request $request)
    {
        $bulanSelected = $request->query('bulan', date('m'));
        $tahunSelected = $request->query('tahun', date('Y'));
        $search = $request->query('search');
        $jabatanFilter = $request->query('jabatan');

        $users = User::where('role', 'karyawan')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('nik', 'LIKE', "%{$search}%");
                });
            })
            ->when($jabatanFilter, function ($query) use ($jabatanFilter) {
                $query->where('jabatan', $jabatanFilter);
            })
            ->orderBy('name', 'asc')
            ->get();

        $absensis = Absensi::whereMonth('tanggal', $bulanSelected)
            ->whereYear('tanggal', $tahunSelected)
            ->get();

        $rekap = [];

        foreach ($absensis as $absen) {
            // Gunakan HolidayService untuk mengecek libur
            if (HolidayService::isHoliday($absen->tanggal)) {
                continue;
            }

            $hari = (int) date('d', strtotime($absen->tanggal));
            $rekap[$absen->user_id][$hari] = $absen;
        }

        $totalHariBulanIni = cal_days_in_month(
    CAL_GREGORIAN,
    (int)$bulanSelected,
    (int)$tahunSelected
);

        $daftarJabatan = User::where('role', 'karyawan')
            ->whereNotNull('jabatan')
            ->distinct()
            ->pluck('jabatan');

       return view('admin.rekap_absensi', compact(
    'users',
    'rekap',
    'totalHariBulanIni', // Ubah di sini juga
    'bulanSelected',
    'tahunSelected',
    'daftarJabatan'
));
    }

    // Fungsi update tetap sama
    public function updateAbsensi(Request $request, $id)
    {
        $request->validate(['status' => 'required']);
        $absensi = Absensi::findOrFail($id);
        $absensi->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status absensi diperbarui!');
    }
}