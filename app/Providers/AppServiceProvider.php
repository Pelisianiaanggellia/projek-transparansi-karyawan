<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // WAJIB TAMBAH INI
use App\Models\User; // WAJIB TAMBAH INI

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
      // Definisikan izin khusus Super Admin
    Gate::define('access-superadmin', function (User $user) {
        // Cek apakah role user adalah super_admin (paksa huruf kecil agar aman)
        return strtolower($user->role) === 'super_admin';

    });
}
}
