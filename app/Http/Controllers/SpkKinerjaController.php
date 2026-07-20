<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use App\Models\Kontrak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class SpkKinerjaController extends Controller
{
  public function index()
    {
        $users = User::with('kontrak')->where('role', 'karyawan')->get();
        return view('admin.spk.index', compact('users'));
    }

   public function hitungSaw($userId)
{
    // Hitung bulanan (default)
    $dataSaw = $this->logikaIntiSaw($userId, 'bulanan');

    // Simpan ke database menggunakan updateOrCreate agar tidak duplikat
    \App\Models\HasilSpk::updateOrCreate(
        [
            'user_id' => $userId,
            'created_at' => \Carbon\Carbon::now()->format('Y-m-d') // Simpan per tanggal ini
        ],
        [
            'skor_akhir'  => $dataSaw['v'],
            'rekomendasi' => $dataSaw['rekomendasi'],
            'data_mentah' => json_encode($dataSaw),
        ]
    );

    return $this->tampilkanHasil($userId, 'admin.hasil_spk');
}

    public function kinerjaKaryawan()
    {
        return $this->tampilkanHasil(Auth::id(), 'karyawan.kinerja');
    }

 private function tampilkanHasil($userId, $viewName)
{
    $user = User::with('kontrak')->findOrFail($userId);

    // 1. Hitung SAW secara otomatis
    $dataSaw = $this->logikaIntiSaw($userId, 'bulanan');

    // 2. Langsung simpan ke database (Update jika sudah ada, buat baru jika belum)
    \App\Models\HasilSpk::updateOrCreate(
        [
            'user_id' => $userId,
            'created_at' => \Carbon\Carbon::now()->format('Y-m-d')
        ],
        [
            'skor_akhir'  => $dataSaw['v'],
            'rekomendasi' => $dataSaw['rekomendasi'],
            'data_mentah' => json_encode($dataSaw),
        ]
    );

    // 3. Tampilkan halaman dengan data yang baru dihitung
    return view($viewName, array_merge(['user' => $user], $dataSaw));
}

 private function logikaIntiSaw($userId, $mode = 'bulanan')
{
    // Jika mode 'promosi', hitung 6 bulan. Jika 'bulanan', hitung 1 bulan saja.
    if ($mode == 'promosi') {
        $tanggalMulai = Carbon::now()->subMonths(6)->startOfMonth();
    } else {
        $tanggalMulai = Carbon::now()->startOfMonth(); // Hanya bulan ini
    }

    $tanggalSelesai = Carbon::now()->endOfMonth();

    // Sisa kode di bawah sini tetap sama persis seperti yang Anda buat...
    $absensi = Absensi::where('user_id', $userId)
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->get();

        $totalData = $absensi->count() > 0 ? $absensi->count() : 1;
        $totalHadir = $absensi->where('status', 'Hadir')->count();
        $jumlahMangkir = $absensi->where('status', 'Mangkir')->count();
        $jumlahCuti = $absensi->where('status', 'Cuti')->count();
        $jumlahSakit = $absensi->where('status', 'Sakit')->count();

        // 1. Skor Kehadiran (Bobot 50%)
        $skorKehadiran = ($totalHadir / $totalData) * 100;

        // 2. Skor Disiplin (Bobot 50%)
        $penalti = ($jumlahMangkir * 5) + ($jumlahSakit * 3) + ($jumlahCuti * 1);
$skorDisiplin = max(0, 100 - $penalti);

        // 3. Skor Akhir (SAW)
        $v = ($skorKehadiran * 0.5) + ($skorDisiplin * 0.5);

        // 4. Bonus per Jabatan
      // AMBIL DATA DARI TABEL USERS, BUKAN KONTRAKS
    $user = User::find($userId);
    $jabatan = $user ? $user->jabatan : 'Karyawan';

    // Bonus Dasar berdasarkan jabatan
    $bonusDasar = match($jabatan) {
        'Mandor Panen', 'Mandor', 'Mandor Rawat' => 700000,
        'Kerani Devisi'                         => 600000,
        'Operator Quick'                        => 500000,
        'Pemanen', 'Pemuat Buah', 'Karyawan Pemupuk' => 300000,
        default                                 => 200000,
    };

        $bonus = ($v >= 70) ? $bonusDasar : ($bonusDasar * ($v / 100));

        return [
            'v'                => round($v, 1),
            'kehadiran'        => round($skorKehadiran, 1),
            'disiplin'         => round($skorDisiplin, 1),
            'totalPelanggaran' => ($jumlahMangkir + $jumlahSakit + $jumlahCuti),
            'rekomendasi'      => ($v >= 90) ? "Sangat Layak (Promosi)" : (($v >= 70) ? "Layak" : "Perlu Peningkatan"),
            'bonus'            => round($bonus, 0),
            'namaJabatan'      => $jabatan,
        ];
    }

public function lihatRiwayat(Request $request, $userId)
{
    $bulan = $request->input('bulan', date('m')); // Default bulan ini
    $tahun = $request->input('tahun', date('Y')); // Default tahun ini

    $data = \App\Models\HasilSpk::where('user_id', $userId)
                ->whereMonth('created_at', $bulan)
                ->whereYear('created_at', $tahun)
                ->first();

    if (!$data) {
        return redirect()->back()->with('error', 'Data tidak ditemukan untuk periode tersebut.');
    }

    $dataSaw = json_decode($data->data_mentah, true);
    $user = \App\Models\User::findOrFail($userId);

    // Kirim data ke view yang sama, namun dengan tambahan informasi periode
    return view('admin.hasil_spk', array_merge(['user' => $user, 'periode' => "$bulan-$tahun"], $dataSaw));
}



    public function cetakPdf()
    {
        $user = Auth::user();
        if (!$user) return redirect()->route('login');

        $data = array_merge(['user' => $user], $this->logikaIntiSaw($user->id));
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('karyawan.laporan_kinerja_pdf', $data);
        return $pdf->download('Laporan_Kinerja_'. $user->name .'.pdf');
    }
}
