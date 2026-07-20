<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex font-sans">

    <aside class="w-64 bg-slate-900 min-h-screen text-white fixed shadow-xl flex flex-col z-50">
        <div class="p-6 border-b border-slate-800">
            <h1 class="text-xl font-bold tracking-widest text-emerald-500">ADMIN PANEL</h1>
            <p class="text-xs text-slate-400 font-bold uppercase">Manajemen Karyawan</p>
        </div>

        <nav class="mt-4 flex-1 overflow-y-auto px-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 rounded-lg' : 'hover:bg-slate-800' }} transition">
                <span class="mr-3">📊</span> Dashboard
            </a>

            <a href="{{ route('admin.karyawan') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.karyawan') ? 'bg-emerald-600 rounded-lg' : 'hover:bg-slate-800' }} transition">
                <span class="mr-3">👥</span> Data Karyawan
            </a>

            <a href="{{ route('admin.manajemen.user') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.manajemen.user') ? 'bg-emerald-600 rounded-lg' : 'hover:bg-slate-800' }} transition">
                <span class="mr-3">💻</span> Manajemen User
            </a>

            <a href="{{ route('admin.absensi') }}" class="flex items-center px-4 py-3 hover:bg-slate-800 transition">
                <span class="mr-3">📝</span> Rekap Absensi
            </a>

            <a href="{{ route('admin.izin') }}" class="flex items-center px-4 py-3 hover:bg-slate-800 transition">
                <span class="mr-3">✉️</span> Manajemen Izin
            </a>

            <a href="{{ route('admin.riwayat') }}" class="flex items-center px-4 py-3 hover:bg-slate-800 transition">
                <span class="mr-3">🕒</span> Riwayat
            </a>
        </nav>

        <div class="p-4 bg-slate-950/50 border-t border-slate-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2 bg-red-500/10 text-red-500 rounded-xl hover:bg-red-600 hover:text-white transition font-bold text-xs">
                    LOGOUT
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-64 p-8">
        @yield('content')
    </main>

</body>
</html>
