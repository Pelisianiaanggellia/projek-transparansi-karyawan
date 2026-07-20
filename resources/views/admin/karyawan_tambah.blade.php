<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah {{ $roleTarget == 'admin' ? 'Admin' : 'Karyawan' }} - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-2xl bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">

            <!-- Header Form -->
            <div class="bg-slate-900 p-8 text-white flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">
                        Tambah {{ $roleTarget == 'admin' ? '🛡️ Admin Baru' : '👥 Karyawan Baru' }}
                    </h1>
                    <p class="text-slate-400 text-sm mt-1">Lengkapi formulir di bawah untuk mendaftarkan user baru.</p>
                </div>
                <a href="{{ route('admin.karyawan') }}" class="text-slate-400 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            </div>

            <!-- Body Form -->
            <form action="{{ route('admin.karyawan.store') }}" method="POST" class="p-8 space-y-6">
                @csrf

                <!-- PENTING: Menampilkan Error dari Laravel jika simpan gagal -->
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                        <div class="flex">
                            <div class="ml-3">
                                <p class="text-sm text-red-700 font-bold">Terjadi kesalahan:</p>
                                <ul class="mt-1 list-disc list-inside text-xs text-red-600">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Hidden input untuk menangkap role -->
                <input type="hidden" name="role" value="{{ $roleTarget }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Lengkap -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition outline-none placeholder:text-gray-400"
                               placeholder="Contoh: Budi Santoso">
                    </div>

                    <!-- NIK -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Nomor Induk (NIK)</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition outline-none placeholder:text-gray-400"
                               placeholder="Contoh: 1000001">
                    </div>

                    <!-- Password -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Password</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition outline-none placeholder:text-gray-400"
                               placeholder="••••••••">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700 uppercase tracking-wider">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition outline-none placeholder:text-gray-400"
                               placeholder="••••••••">
                    </div>
                </div>

                <hr class="border-gray-100 my-4">

                <!-- Tombol Action -->
                <div class="flex flex-col md:flex-row items-center justify-end space-y-3 md:space-y-0 md:space-x-4">
                    <a href="{{ route('admin.karyawan') }}"
                       class="w-full md:w-auto px-6 py-3 text-sm font-bold text-gray-500 hover:text-gray-700 transition text-center">
                        Batal
                    </a>
                    <button type="submit"
                            class="w-full md:w-auto px-8 py-3 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-bold shadow-lg shadow-emerald-500/30 transition-all active:scale-95">
                        Simpan Data
                    </button>
                </div>
            </form>

        </div>
    </div>

</body>
</html>
