<?php

use App\Http\Controllers\{ProfileController, AdminController, IzinController, SpkKinerjaController, AbsensiController, KontrakController, LaporanController, LogActivityController};
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// 1. Rute Beranda
Route::redirect('/', '/login');

// 2. Dashboard & Rute Karyawan
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $role = strtolower(Auth::user()->role);
        if (in_array($role, ['admin', 'super_admin', 'superadmin'])) {
            return redirect()->route('admin.dashboard');
        }
        return view('dashboard');
    })->name('dashboard');
    
    // Jangan taruh di dalam group(['middleware' => 'role:admin'])
    Route::get('/get-events', [AdminController::class, 'getEvents'])->middleware('auth');
    Route::get('/penilaian-kinerja', [SpkKinerjaController::class, 'kinerjaKaryawan'])->name('kinerja.index');
    Route::get('/absensi/riwayat', [AdminController::class, 'riwayat'])->name('absensi.riwayat');
    Route::get('/pengajuan-izin', [IzinController::class, 'indexKaryawan'])->name('izin.index');
    Route::post('/pengajuan-izin', [IzinController::class, 'store'])->name('izin.store');
    Route::get('/pengajuan-izin/download/{id}', [IzinController::class, 'downloadPDF'])->name('izin.download');
    Route::get('/kinerja/cetak-pdf', [SpkKinerjaController::class, 'cetakPdf'])->name('kinerja.cetakPdf');
});

// 3. Logout & Aturan
Route::get('/aturan', fn() => view('Aturan'))->name('aturan');
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// 4. RUTE ADMIN (Semua rute admin WAJIB di dalam kurung kurawal ini)
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
   
    Route::get('/data-karyawan', [AdminController::class, 'karyawan'])->name('karyawan');
    Route::get('/manajemen-izin', [IzinController::class, 'indexAdmin'])->name('izin');
    Route::get('/riwayat', [AdminController::class, 'riwayat'])->name('riwayat');
    Route::get('/penilaian-spk', [AdminController::class, 'spk'])->name('spk');
    Route::get('/hasil-kinerja/{id}', [SpkKinerjaController::class, 'hitungSaw'])->name('spk.hasil');
    Route::post('/simpan-spk/{userId}', [SpkKinerjaController::class, 'simpanHasil'])->name('simpan.spk');

    Route::controller(LaporanController::class)->group(function () {
        Route::get('/laporan', 'index')->name('laporan');
        Route::get('/laporan/export-pdf', 'exportAllPdf')->name('laporan.exportAllPdf');
        Route::get('/laporan/export-excel', 'exportExcel')->name('laporan.exportExcel');
    });

    Route::controller(AdminController::class)->group(function () {
        Route::get('/user/edit/{id}', 'edit')->name('user.edit');
        Route::put('/user/update/{id}', 'update')->name('user.update');
        Route::get('/user/tambah/{role}', 'create')->name('user.create');
        Route::post('/user/simpan', 'store')->name('user.store');
        Route::delete('/user/hapus/{id}', 'destroy')->name('user.destroy');
        Route::get('/rekap_absensi', 'rekapAbsensi')->name('rekap_absensi');
        Route::put('/rekap_absensi/{id}', 'updateAbsensi')->name('rekap.update');
        Route::delete('/rekap_absensi/{id}', 'destroyAbsensi')->name('rekap.destroy');
        Route::get('/rekap_absensi/download-template', 'downloadTemplate')->name('absensi.download-template');
        Route::post('/rekap_absensi/import', 'importExcel')->name('absensi.import');
    });

    Route::controller(KontrakController::class)->group(function () {
        Route::get('/kontrak', 'index')->name('kontrak.index');
        Route::post('/kontrak/perpanjang', 'perpanjang')->name('kontrak.perpanjang');
        Route::put('/kontrak/{id}', 'update')->name('kontrak.update');
        Route::delete('/kontrak/hapus/{id}', 'destroy')->name('kontrak.destroy');
    });

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');

    Route::controller(IzinController::class)->group(function () {
        Route::get('/izin/{id}/detail', 'show')->name('izin.show');
        Route::patch('/izin/{id}/update', 'updateStatus')->name('izin.update');
        Route::delete('/izin/hapus/{id}', 'destroy')->name('izin.destroy');
    });

    Route::get('/log-activity', [LogActivityController::class, 'index'])->name('logactivity');

    // Rute Khusus Superadmin
    Route::middleware(['can:access-superadmin'])->group(function () {
        Route::controller(AdminController::class)->group(function () {
            Route::get('/manajemen-user', 'manajemenUser')->name('manajemen.user');
            Route::get('/delete-database', 'destroyAll')->name('delete.all');
        });
    });
}); // <--- PENUTUP UNTUK PREFIX ADMIN

// 5. Rute Profile
Route::middleware('auth')->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::put('/profile/password', 'updatePassword')->name('password.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';