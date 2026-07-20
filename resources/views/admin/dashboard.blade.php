<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ Auth::user()->role == 'super_admin' ? 'Super Admin' : 'Admin' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #079442; border-radius: 10px; }
    </style>
</head>
<body class="bg-gray-100 font-sans" x-data="{ sidebarOpen: false }">

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 w-64 bg-white h-screen text-gray-700 border-r border-gray-200 flex flex-col z-50 transition-transform duration-300 md:translate-x-0">

        <div class="p-6 border-b border-gray-100 flex flex-col items-center flex-shrink-0">
            <div class="mb-4 bg-gray-50 p-3 rounded-2xl border border-gray-200 shadow-sm">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-20 h-20 object-contain">
            </div>
            <div class="text-center">
                <h1 class="text-xl font-bold tracking-widest text-emerald-600 uppercase">
                    {{ Auth::user()->role == 'super_admin' ? 'Super Admin' : 'Admin Panel' }}
                </h1>
                <p class="text-[10px] font-bold text-green-600 uppercase tracking-widest leading-tight">Manajemen Karyawan</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 custom-scrollbar">
            <div class="space-y-1 pb-20">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-600 text-gray-600 hover:text-white' }} rounded-lg transition">
                    <span class="mr-3">📊</span> <span class="text-sm font-medium">Dashboard</span>
                </a>
                <a href="{{ route('admin.karyawan') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.karyawan') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-600 text-gray-600 hover:text-white' }} rounded-lg transition">
                    <span class="mr-3">👥</span> <span class="text-sm font-medium">Data Karyawan</span>
                </a>
                @if(Auth::user()->role == 'super_admin')
                <a href="{{ route('admin.manajemen.user') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.manajemen.user') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-600 text-gray-600 hover:text-white' }} rounded-lg transition">
                    <span class="mr-3">💻</span> <span class="text-sm font-medium">Manajemen User</span>
                </a>
                @endif
                <a href="{{ route('admin.rekap_absensi') }}" class="flex items-center px-4 py-3 {{ (request()->routeIs('admin.absensi') || request()->routeIs('admin.rekap_absensi')) ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-600 text-gray-600 hover:text-white' }} rounded-lg transition">
                    <span class="mr-3">📝</span> <span class="text-sm font-medium">Rekap Absensi</span>
                </a>
                <a href="{{ route('admin.spk') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.spk') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-600 text-gray-600 hover:text-white' }} rounded-lg transition">
                    <span class="mr-3">🏆</span> <span class="text-sm font-medium">Penilaian Kinerja</span>
                </a>
                <a href="{{ route('admin.kontrak.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.kontrak.*') ? 'bg-emerald-600 text-white' : 'text-gray-600 hover:bg-emerald-600 hover:text-white' }}">
                    <span class="mr-3">📜</span> <span class="text-sm font-medium">Kontrak</span>
                </a>
                <a href="{{ route('admin.izin') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.izin') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-600 text-gray-600 hover:text-white' }} rounded-lg transition">
                    <span class="mr-3">✉️</span> <span class="text-sm font-medium">Manajemen Izin Tugas</span>
                     <a href="{{ route('admin.laporan') }}" class="flex items-center px-4 py-3 hover:bg-emerald-600 rounded-lg transition text-gray-600 hover:text-white">
    <span class="mr-3">📚</span> <span class="text-sm font-medium">Laporan</span>
</a>
                </a>
                <a href="{{ route('admin.logactivity') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.logactivity') ? 'bg-emerald-600 text-white' : 'hover:bg-emerald-600 text-gray-600 hover:text-white' }} rounded-lg transition">
                    <span class="mr-3">🕒</span> <span class="text-sm font-medium">Log Activity</span>
                </a>
            </div>
        </nav>

        <div class="p-4 bg-gray-50 border-t border-gray-100 flex-shrink-0">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2.5 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition uppercase font-bold text-xs tracking-widest">Log out</button>
            </form>
        </div>
    </aside>

   <main class="transition-all duration-300 md:ml-64 p-4 md:p-8">
    <!-- Header -->
    <header class="flex justify-between items-center mb-8 bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
        <div>
            <button @click="sidebarOpen = !sidebarOpen" class="md:hidden mr-4 p-2 bg-emerald-700 rounded-lg text-emerald-600">☰</button>
            <h2 class="text-2xl font-bold text-gray-800">Halo, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h2>
            <p class="text-gray-400 text-sm">Selamat datang kembali di panel admin.</p>
        </div>
        <div class="flex items-center gap-4">
            <span class="hidden md:block text-sm font-bold text-emerald-600 bg-emerald-50 px-4 py-2 rounded-xl">
                📅 {{ now()->translatedFormat('d F Y') }}
            </span>
            <!-- Profile -->
           <a href="{{ route('profile.edit') }}"
   class="w-12 h-12 rounded-full bg-emerald-500 border-4 border-emerald-100 flex items-center justify-center shadow-md">

    <span class="text-white text-xl font-bold">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
    </span>

</a>
        </div>
    </header>

    <!-- Stat Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Karyawan</p>
                <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $totalKaryawan }}</h3>
            </div>
            <div class="bg-emerald-100 p-4 rounded-2xl text-2xl">👥</div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Hadir Hari Ini</p>
                <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $hadirHariIni }}</h3>
            </div>
            <div class="bg-blue-100 p-4 rounded-2xl text-2xl">✅</div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 hover:shadow-md transition flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Menunggu Izin</p>
                <h3 class="text-3xl font-black text-gray-800 mt-1">{{ $menungguIzin }}</h3>
            </div>
            <div class="bg-yellow-100 p-4 rounded-2xl text-2xl">⏳</div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Card Utama -->
        <div class="bg-gradient-to-br from-emerald-600 to-emerald-800 p-8 rounded-3xl text-white shadow-xl flex flex-col justify-center">
            <h4 class="text-2xl font-bold">Sistem Manajemen Karyawan</h4>
            <p class="mt-2 opacity-80">Pantau absensi, kinerja, dan kontrak karyawan dalam satu tempat yang efisien.</p>
            <a href="{{ route('admin.karyawan') }}" class="mt-6 inline-block bg-white text-emerald-700 px-6 py-2 rounded-xl font-bold w-max hover:bg-emerald-50 transition">Lihat Data Karyawan</a>
        </div>

        <!-- Quick Links (Akses Cepat) -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 mb-4">Akses Cepat</h4>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.laporan') }}" class="p-4 bg-gray-50 rounded-2xl hover:bg-emerald-50 hover:text-emerald-700 transition text-center font-medium">📚 Laporan</a>
                <a href="{{ route('admin.spk') }}" class="p-4 bg-gray-50 rounded-2xl hover:bg-emerald-50 hover:text-emerald-700 transition text-center font-medium">🏆 Penilaian</a>
                <a href="{{ route('admin.rekap_absensi') }}" class="p-4 bg-gray-50 rounded-2xl hover:bg-emerald-50 hover:text-emerald-700 transition text-center font-medium">📝 Rekap Absensi</a>
                <a href="{{ route('admin.kontrak.index') }}" class="p-4 bg-gray-50 rounded-2xl hover:bg-emerald-50 hover:text-emerald-700 transition text-center font-medium">📜 Kontrak</a>
            </div>
        </div>
    </div>
</main>

</body>
</html>
