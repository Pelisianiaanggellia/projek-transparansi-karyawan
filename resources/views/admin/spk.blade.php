<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Kinerja - PT Mukti Plantation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 p-6 md:p-12">

    <div class="max-w-6xl mx-auto">
      <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">

    <a href="{{ route('admin.dashboard') }}" class="relative z-[9999] flex items-center text-sm font-bold text-gray-500 hover:text-gray-800 transition group">
        <div class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center mr-2 group-hover:bg-gray-200 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </div>
        KEMBALI
    </a>

    <div class="text-center md:text-right">
        <h1 class="text-2xl font-extrabold text-gray-800 uppercase tracking-widest">Penilaian Kinerja</h1>
        <p class="text-green-600 font-bold text-sm">PT MUKTI PLANTATION</p>
    </div>

        </div>

        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-200">
            <div class="p-6 bg-white border-b border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-2 h-6 bg-green-500 rounded-full mr-3"></div>
                    <h2 class="text-lg font-bold text-gray-700">Daftar Karyawan Aktif</h2>
                </div>
                <span class="text-[10px] bg-blue-100 text-blue-700 font-extrabold px-3 py-1 rounded-full uppercase tracking-tighter">Pantau Kinerja Anda</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-widest">
                            <th class="px-6 py-5 font-semibold">Profil Karyawan</th>
                            <th class="px-6 py-5 font-semibold text-center">Nomor ID</th>
                            <th class="px-6 py-5 font-semibold">Status Karyawan</th>
                            <th class="px-6 py-5 text-center font-semibold">Aksi Penilaian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-green-50/50 transition-all group">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-green-600 to-green-400 flex items-center justify-center text-white text-sm font-bold shadow-lg group-hover:rotate-6 transition-transform">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-bold text-gray-800 leading-none">{{ $user->name }}</p>
                                        <span class="text-[10px] text-gray-400">Karyawan</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-xs font-mono font-bold bg-gray-100 text-gray-600 px-2 py-1 rounded border">
                                    ID-{{ $user->id }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 font-medium">
                                {{ $user->status_karyawan ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.spk.hasil', $user->id) }}" class="bg-gray-900 text-white px-6 py-2.5 rounded-full text-[11px] font-bold hover:bg-green-600 transition shadow-md hover:shadow-green-200 inline-flex items-center uppercase tracking-widest">
                                    <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                    Perhitungan SAW
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-10 flex flex-col md:flex-row justify-between items-center text-[10px] text-gray-400 tracking-widest uppercase font-bold px-4">
            <p>&copy; 2026 PT MUKTI PLANTATION</p>
            <p>Sistem Pendukung Keputusan Penentuan Bonus</p>
        </div>
    </div>
</body>
</html>
