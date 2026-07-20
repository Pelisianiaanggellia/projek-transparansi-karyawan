<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Izin;
use App\Models\HasilSpk;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{


   public function index(Request $request)
{
    $bulanTahun = $request->get('bulan', date('Y-m'));
    $kategori = $request->get('kategori', 'absensi');
    list($tahun, $bulan) = explode('-', $bulanTahun);

    if ($kategori == 'gaji') {
        $data = \App\Models\User::where('role', 'karyawan')
            ->with(['absensis' => function($query) use ($tahun, $bulan) {
                $query->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan);
            }])->get();
    } elseif ($kategori == 'absensi') {
        // Ambil dari model Absensi agar kolom tanggal/status tersedia
        $data = \App\Models\Absensi::with('user')
            ->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan)->get();
    } elseif ($kategori == 'izin') {
        $data = \App\Models\Izin::with('user')
            ->whereYear('periode_tugas', $tahun)->whereMonth('periode_tugas', $bulan)->get();
    } else {
        $data = \App\Models\HasilSpk::with('user')
            ->whereYear('created_at', $tahun)->whereMonth('created_at', $bulan)->get();
    }

    return view('admin.laporan.index', compact('data', 'kategori'));
}

  // Di dalam LaporanController.php
public function exportAllPdf(Request $request)
{
    $bulanTahun = $request->get('bulan', date('Y-m'));
    list($tahun, $bulan) = explode('-', $bulanTahun);
    $kategori = $request->get('kategori', 'all');

    // Mengambil semua karyawan beserta relasi yang dibutuhkan
    $data = \App\Models\User::where('role', 'karyawan')
        ->with([
            'absensis' => function($q) use ($tahun, $bulan) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            },
            'suratTugas' => function($q) use ($tahun, $bulan) {
                $q->whereMonth('periode_tugas', $bulan)->whereYear('periode_tugas', $tahun);
            },
            'hasilSpk' => function($q) use ($tahun, $bulan) {
                $q->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun);
            }
        ])
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan.all_pdf', compact('data', 'tahun', 'bulan', 'kategori'));
    return $pdf->download('Laporan_Rekapitulasi_'.$bulan.'_'.$tahun.'.pdf');
}
 public function exportExcel(Request $request)
{
    // 1. Ambil input 'bulan' dengan format 'YYYY-MM' (sama dengan PDF)
    $bulanTahun = $request->get('bulan', date('Y-m'));
    list($tahun, $bulan) = explode('-', $bulanTahun);

    // 2. Ambil data dengan filter yang sama persis dengan PDF
   $data = \App\Models\User::where('role', 'karyawan')
        ->with([
            'absensis' => function($q) use ($tahun, $bulan) {
                $q->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            },
            'suratTugas' => function($q) use ($tahun, $bulan) {
                $q->whereMonth('periode_tugas', $bulan)->whereYear('periode_tugas', $tahun);
            },
            'hasilSpk' => function($q) use ($tahun, $bulan) {
                $q->whereMonth('created_at', $bulan)->whereYear('created_at', $tahun);
            }
        ])->get();

    // 3. Render view dengan variabel yang sama
    $view = view('admin.laporan.excel_simple', compact('data', 'bulan', 'tahun'))->render();

    // 4. Nama file dinamis mengikuti bulan dan tahun yang dipilih
    $filename = "Laporan_Rekapitulasi_{$bulan}_{$tahun}.xls";

    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=$filename");
    echo $view;
    exit;
}
}
