<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kontrak;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KontrakController extends Controller
{
    public function index()
    {
        $karyawan = User::where('role', 'karyawan')->get();
        $dataKaryawan = [];

        foreach ($karyawan as $user) {
            $kontrakAktif = Kontrak::where('user_id', $user->id)->latest()->first();
            $analisisSaw = $this->hitungNilaiPerformaSederhana($user->id);

            if ($kontrakAktif && isset($kontrakAktif->id)) {
                // Logika kenaikan jenjang kontrak
                if ($analisisSaw['v'] >= 0.70 && $analisisSaw['totalAlphaIzin'] == 0) {
                    // Jika kontrak sebelumnya 'tahunan_1' atau 'tahunan_2', maka lanjut ke 'tetap'
                    if (in_array($kontrakAktif->kontrak_karyawan, ['tahunan_1', 'tahunan_2'])) {
                        $rekomendasi = "KINERJA BAGUS -> Angkat Jadi Karyawan TETAP";
                        $tipeBaru = "tetap";
                        $badgeColor = "bg-purple-100 text-purple-700";
                    } else {
                        $rekomendasi = "KINERJA BAGUS -> Perpanjang Kontrak 1 Tahun";
                        $tipeBaru = "tahunan_1";
                        $badgeColor = "bg-green-100 text-green-700";
                    }
                    $bisaAksi = true;
                } else {
                    $rekomendasi = "TIDAK LAYAK (Kinerja Kurang / Ada S/M/P1)";
                    $tipeBaru = "diputus";
                    $badgeColor = "bg-red-100 text-red-700";
                    $bisaAksi = false;
                }
            } else {
                $rekomendasi = "Daftarkan Kontrak Awal (1 Tahun)";
                $tipeBaru = "tahunan_1";
                $badgeColor = "bg-blue-100 text-blue-700";
                $bisaAksi = true;
            }

            $dataKaryawan[] = [
                'user' => $user,
                'kontrak' => $kontrakAktif ?? (object)['jenis_kontrak' => 'Belum Ada'],
                'nilai_saw' => round($analisisSaw['v'] * 100, 1),
                'rekomendasi' => $rekomendasi,
                'tipe_baru' => $tipeBaru,
                'badge_color' => $badgeColor,
                'bisa_aksi' => $bisaAksi
            ];
        }

        return view('admin.kontrak.index', compact('dataKaryawan'));
    }

public function perpanjang(Request $request)
{
    // Validasi input
    $request->validate([
        'user_id' => 'required',
        'tipe_baru' => 'required'
    ]);

    $userId = $request->user_id;
    $tipeBaru = $request->tipe_baru;

    // Matikan kontrak lama
    Kontrak::where('user_id', $userId)->where('status', 'aktif')->update(['status' => 'selesai']);

    // Buat kontrak baru
    Kontrak::create([
        'user_id'          => $userId,
        'jenis_kontrak'    => $tipeBaru, 
        'kontrak_karyawan' => $tipeBaru,
        'tanggal_mulai'    => Carbon::now()->format('Y-m-d'),
        'tanggal_selesai'  => ($tipeBaru == 'karyawan_tetap') ? null : Carbon::now()->addYear()->format('Y-m-d'),
        'status'           => 'aktif',
    ]);

    return redirect()->back()->with('success', 'Status Kontrak Berhasil Diperbarui!');
}

public function update(Request $request, $id)
{
    // Mengupdate kontrak spesifik
    $kontrak = Kontrak::findOrFail($id);
    $kontrak->update([
        'jenis_kontrak'   => $request->jenis_kontrak,
        'tanggal_mulai'   => $request->tanggal_mulai,
        'tanggal_selesai' => $request->tanggal_selesai,
    ]);

    return redirect()->back()->with('success', 'Data kontrak berhasil diubah.');
}

    private function hitungNilaiPerformaSederhana($userId)
{
    // Menggunakan bulan dan tahun saat ini (Juli 2026)
    $bulanIni = Carbon::now()->month;
    $tahunIni = Carbon::now()->year;

    $totalHadir = Absensi::where('user_id', $userId)
        ->whereMonth('tanggal', $bulanIni)
        ->whereYear('tanggal', $tahunIni)
        ->whereIn('status', ['hadir', 'Hadir'])
        ->count();

    $totalAlphaIzin = Absensi::where('user_id', $userId)
        ->whereMonth('tanggal', $bulanIni)
        ->whereYear('tanggal', $tahunIni)
        ->whereIn('status', ['S', 'M', 'P1'])
        ->count();

    // Pastikan angka pembagi (25) sesuai dengan target hari kerja perusahaan Anda
    $v = $totalHadir > 0 ? ($totalHadir / 25) : 0;
    
    return [
        'v' => $v > 1 ? 1 : $v, 
        'totalAlphaIzin' => $totalAlphaIzin
    ];
}
public function destroy($id)
{
    $kontrak = \App\Models\Kontrak::findOrFail($id);
    $kontrak->delete();

    return redirect()->back()->with('success', 'Data kontrak berhasil dihapus.');
}
}
