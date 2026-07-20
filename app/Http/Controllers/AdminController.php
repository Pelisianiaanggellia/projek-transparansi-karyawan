<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Imports\AbsensiImport;
use Carbon\Carbon;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
class AdminController extends Controller
{
    public function index()
    {
        $hariIni = date('Y-m-d');

        $hadirHariIni = Absensi::where('tanggal', $hariIni)
                                ->whereIn('status', ['hadir', 'Hadir', 'tugas luar', 'Tugas Luar'])
                                ->count();

        $totalKaryawan = User::where('role', 'karyawan')->count();

        $menungguIzin = 0;
        if (class_exists('\App\Models\Izin')) {
            $modelIzin = new \App\Models\Izin();
            $tabelIzin = $modelIzin->getTable();

            if (\Illuminate\Support\Facades\Schema::hasColumn($tabelIzin, 'status')) {
                $menungguIzin = \App\Models\Izin::where('status', 'pending')
                                    ->orWhere('status', 'Menunggu')
                                    ->orWhere('status', 'tertunda')
                                    ->count();
            } else {
                $menungguIzin = \App\Models\Izin::count();
            }
        }

        $persentase = ($totalKaryawan > 0)
            ? ($hadirHariIni / $totalKaryawan) * 100
            : 0;

        return view('admin.dashboard', compact(
            'hadirHariIni',
            'totalKaryawan',
            'menungguIzin',
            'persentase'
        ));
    }
    
 

public function createKaryawan() {
    // Kita paksa role-nya jadi 'karyawan' agar admin tidak perlu pilih lagi
    $defaultRole = 'karyawan';
    return view('admin.user_form', compact('defaultRole'));
}
public function getEvents()
{
    // Mengambil data dari Model Event (pastikan namespace \App\Models\Event sudah benar)
    $events = \App\Models\Event::all();

    // Pastikan struktur JSON sesuai dengan yang diharapkan oleh JavaScript Anda
    // Jika JavaScript mengharapkan 'start_date', pastikan di sini namanya 'start_date'
    return response()->json($events->map(function($item) {
        return [
            'title' => $item->title,
            'category' => $item->category,
            'start_date' => $item->start_date // Sesuaikan jika di DB nama kolomnya berbeda
        ];
    }));
}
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
    foreach ($absensis as $absensi) {
        $hari = (int) date('d', strtotime($absensi->tanggal));
        $rekap[$absensi->user_id][$hari] = $absensi;
    }

    $totalHariBulanIni = cal_days_in_month(CAL_GREGORIAN, (int)$bulanSelected, (int)$tahunSelected);

    $daftarJabatan = User::where('role', 'karyawan')
        ->whereNotNull('jabatan')
        ->distinct()
        ->pluck('jabatan');

    // Kita tidak lagi menarik data $daftarLibur dari sini secara manual,
    // karena pengecekan akan dilakukan melalui \App\Services\HolidayService::isHoliday() di view.

    return view('admin.rekap_absensi', compact(
    'users',
    'rekap',
    'totalHariBulanIni', // <--- Sekarang namanya sudah sama
    'bulanSelected',
    'tahunSelected',
    'daftarJabatan'
));
}

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:csv,txt,xlsx,xls'
        ]);

        try {
            $file = $request->file('file_excel');
            $importer = new AbsensiImport();
            $importer->importCsv($file->getRealPath());

            return redirect()->route('admin.rekap_absensi', [
                'bulan' => $request->input('bulan', date('m')),
                'tahun' => $request->input('tahun', date('Y'))
            ])->with('success', 'Data absensi sidik jari berhasil diunggah!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $filename = "template_absensi_fingerprint.csv";
        $header = ["nama", "nik", "tanggal_masuk", "jam_masuk", "jam_pulang", "status"];
        $exampleData = ["Andi Wijaya", "2024001", date('Y-m-d'), "06:50:30", "17:05:20", "Hadir"];

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        $output = fopen('php://output', 'w');
        fputcsv($output, $header);
        fputcsv($output, $exampleData);
        fclose($output);
        exit;
    }

    public function absensi(Request $request)
    {
        $absensis = \App\Models\Absensi::all();
        return view('admin.absensi', compact('absensis'));
    }

    public function updateAbsensi(Request $request, $id)
    {
        $request->validate([
            'jam_masuk' => 'required',
            'jam_pulang' => 'nullable',
            'status' => 'required'
        ]);

        $absensi = Absensi::findOrFail($id);

        $jamMasuk = ($request->jam_masuk === '-' || empty($request->jam_masuk)) ? null : $request->jam_masuk;
        $jamPulang = ($request->jam_pulang === '-' || empty($request->jam_pulang)) ? null : $request->jam_pulang;

        $absensi->update([
            'jam_masuk' => $jamMasuk,
            'jam_pulang' => $jamPulang,
            'status' => $request->status,
            'sumber' => 'Manual (Admin)'
        ]);

        return redirect()->back()->with('success', 'Data absensi berhasil diperbarui!');
    }

    public function destroyAbsensi($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->back()->with('success', 'Data absensi berhasil dihapus');
    }

    public function karyawan(Request $request)
    {
        $jabatan = $request->input('jabatan');
        $search = $request->input('search');

        $users = User::where('role', 'karyawan')
            ->when($jabatan, function ($query) use ($jabatan) {
                $query->where('jabatan', $jabatan);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('nik', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $daftarJabatan = User::where('role', 'karyawan')
                            ->whereNotNull('jabatan')
                            ->distinct()
                            ->pluck('jabatan');

        return view('admin.karyawan_index', compact('users', 'daftarJabatan'));
    }

    public function manajemenUser(Request $request)
    {
        $search = $request->input('search');
        $jabatanFilter = $request->input('jabatan');

        $users = User::whereIn('role', ['admin', 'karyawan'])
            ->when($jabatanFilter, function ($query) use ($jabatanFilter) {
                $query->where('jabatan', $jabatanFilter);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")->orWhere('nik', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.manajemen_user_index', compact('users'));
    }

    public function create($role)
    {
        return view('admin.user_form', compact('role'));
    }

  public function store(Request $request)
{
    // 1. Ubah email jadi 'nullable' agar tidak wajib sesuai UI Anda
    $request->validate([
        'name'      => 'required|string|max:255',
        'nik'       => 'required|string|max:20|unique:users,nik',
        'email'     => 'nullable|email|unique:users,email',
        'password'  => 'required|string|min:8',
        'role'      => 'required',
        'jabatan'   => 'required|string',
    ]);

    // 2. Jika email kosong, buat default agar tidak error di database
    $email = $request->email ?? ($request->nik . '@karyawan.com');

    $user = User::create([
        'name'      => $request->name,
        'nik'       => $request->nik,
        'email'     => $email,
        'password'  => Hash::make($request->password),
        'role'      => $request->role,
        'jabatan'   => $request->jabatan,
    ]);

    // 3. Tentukan arah redirect dengan aman
    $redirectTo = ($user->role === 'karyawan') ? 'admin.karyawan' : 'admin.manajemen.user';

    return redirect()->route($redirectTo)->with('success', 'User berhasil didaftarkan!');
}
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user_edit', compact('user'));
    }

  public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'    => 'required|string|max:255',
        'nik'     => 'required|string|unique:users,nik,' . $id,
        'email'   => 'required|email|unique:users,email,' . $id,
        'jabatan' => 'required|string',
        'role'    => 'required|string', // Pastikan validasi role ditambahkan
    ]);

    $user->name = $request->name;
    $user->nik = $request->nik;
    $user->email = $request->email;
    $user->jabatan = $request->jabatan;
    $user->role = $request->role; // Tambahkan ini agar role bisa diubah

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    // Sekarang, pengecekan ini akan menggunakan nilai role yang baru diupdate
    if (in_array($user->role, ['admin', 'superadmin', 'super_admin'])) {
        return redirect()->route('admin.manajemen.user')->with('success', 'Data admin berhasil diperbarui!');
    }

    return redirect()->route('admin.karyawan')->with('success', 'User berhasil diperbarui!');
}
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'User berhasil dihapus!');
    }

    public function izin()
    {
        return view('admin.izin');
    }

public function riwayat()
{
    $userId = auth()->id();

    $absensis = Absensi::where('user_id', $userId)
        ->get()
        ->filter(function ($absen) {
            $tanggal = $absen->tanggal;
            
            // Cek hari Minggu (w == 0) DAN apakah tanggal tersebut hari libur via Service
            return date('w', strtotime($tanggal)) != 0
                && !\App\Services\HolidayService::isHoliday($tanggal);
        });

    // Ubah path view menjadi 'admin.riwayat'
    return view('admin.riwayat', compact('absensis'));
}

    public function spk()
    {
        $users = \App\Models\User::where('role', 'karyawan')->get();
        return view('admin.spk', compact('users'));
    }
}
