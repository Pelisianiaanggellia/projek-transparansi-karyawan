<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;
use Illuminate\Support\Facades\Auth;
use File;

class IzinController extends Controller
{
    /**
     * TAMPILAN KARYAWAN
     */
    public function indexKaryawan()
    {
        $riwayatIzin = Izin::where('user_id', Auth::id())->latest()->get();
        return view('PengajuanSurat', compact('riwayatIzin'));
    }

    /**
     * PROSES SIMPAN (KARYAWAN)
     * Sudah disempurnakan: Logika upload dibuang agar lebih ringan.
     */
    public function store(Request $request)
    {
        // 1. Validasi (Hanya data teks yang divalidasi)
        $request->validate([
            'tgl_tugas' => 'required|date',
            'uang_muka' => 'required',
            'tujuan'    => 'required',
        ]);

        // 2. Bersihkan format Uang Muka agar bisa masuk ke DB (integer/decimal)
        $cleanUangMuka = str_replace(['.', ','], '', $request->uang_muka);

        // 3. Simpan ke Database
        Izin::create([
            'user_id'         => Auth::id(),
            'nomor_surat'     => 'ST-' . date('YmdHis'),
            'tujuan_kota'     => $request->tujuan,
            'periode_tugas'   => $request->tgl_tugas,
            'jam_berangkat'   => $request->jam,
            'transportasi'    => $request->transportasi,
            'jabatan' => $request->jabatan,
            'departmen' => $request->departmen,
            'penginapan'      => $request->penginapan,
            'uang_muka'       => $cleanUangMuka,
            'tugas_detail'    => $request->tugas,
            'lampiran'        => null, // Di-set null karena input file sudah dibuang
            'status_approval' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan berhasil dikirim!');
    }

    /**
     * TAMPILAN ADMIN
     */
    public function indexAdmin()
    {
        $semuaIzin = Izin::with('user')->latest()->get();
        return view('admin.manajemen-izin', compact('semuaIzin'));
    }

    /**
     * PROSES UPDATE STATUS (ADMIN)
     */
    public function updateStatus(Request $request, $id)
    {
        $izin = Izin::findOrFail($id);
        $izin->update([
            'status_approval' => $request->status
        ]);

        return back()->with('success', 'Status berhasil diperbarui!');
    }

    public function downloadPDF($id)
{
    $izin = Izin::with('user')->findOrFail($id);

    if ($izin->status_approval !== 'disetujui') {
        return redirect()->back()->with('error', 'Surat Tugas belum disetujui oleh Admin.');
    }

    $pdf = \Pdf::loadView('admin.pdf_izin', compact('izin'));

    return $pdf->setPaper('a4', 'portrait')->download('Surat_Tugas_'.$izin->id.'.pdf');
}


    public function show($id)
{
    // Cari data izin berdasarkan ID, kalau ga ada bakal error 404
    $izin = Izin::with('user')->findOrFail($id);

    // Kirim data ke view detail
    return view('admin.detail_izin', compact('izin'));
}

    /**
     * PROSES HAPUS (ADMIN)
     */
    public function destroy($id)
    {
        $izin = Izin::findOrFail($id);

        // Tetap biarkan logika hapus file (untuk jaga-jaga jika ada data lama yang punya file)
        if ($izin->lampiran) {
            $fullPath = public_path('storage/' . $izin->lampiran);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }

        $izin->delete();
        return back()->with('success', 'Pengajuan berhasil dihapus!');
    }
}
