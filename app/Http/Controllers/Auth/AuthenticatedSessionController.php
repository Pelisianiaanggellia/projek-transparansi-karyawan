<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
{
    $credentials = $request->validate([
        'nik' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    if (! Auth::attempt($credentials, $request->boolean('remember'))) {
        throw ValidationException::withMessages([
            'nik' => __('auth.failed'),
        ]);
    }

    $request->session()->regenerate();
    $user = Auth::user();

    // Paksa jadi huruf kecil semua untuk pengecekan
    $role = strtolower($user->role);

    if ($role === 'super_admin' || $role === 'admin' || $role === 'superadmin') {
        return redirect()->intended(route('admin.dashboard'));
    }

    return redirect()->intended(route('dashboard'));
}

    public function destroy(Request $request): RedirectResponse
{
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // UBAH KE SINI agar langsung ke halaman login
    return redirect()->route('login');
}
}
