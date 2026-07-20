<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8 font-sans">

    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8 bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 uppercase tracking-tight">Data Karyawan</h1>
                <p class="text-sm text-gray-500 font-medium">Manajemen akun karyawan</p>
            </div>

            <div class="flex-1 w-full max-w-md">
                <form action="{{ route('admin.karyawan') }}" method="GET" class="relative group">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, NIK, atau email..."
                           class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition-all group-hover:border-gray-300">
                    <div class="absolute left-4 top-3 text-gray-400 group-focus-within:text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    @if(request('search'))
                        <a href="{{ route('admin.karyawan') }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500 transition">
                            ✕
                        </a>
                    @endif
                </form>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-2xl font-bold text-xs shadow-sm hover:bg-gray-200 transition uppercase">← Dasbor</a>
                <a href="{{ route('admin.user.create', 'karyawan') }}" class="px-5 py-2.5 bg-emerald-600 text-white rounded-2xl font-bold text-xs shadow-md hover:bg-emerald-700 transition uppercase">
                    + TAMBAH BARU
                </a>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 font-bold rounded-xl shadow-sm">
            {{ session('success') }}
        </div>
        @endif

        <div class="flex flex-wrap gap-2 mb-6">
            <a href="{{ route('admin.karyawan') }}"
               class="px-4 py-2 {{ !request('jabatan') ? 'bg-emerald-600 text-white' : 'bg-white text-gray-600' }} rounded-xl text-[10px] font-black uppercase shadow-sm border border-gray-100 transition hover:bg-emerald-600 hover:text-white">
               SEMUA
            </a>
            @php
                $semuaJabatan = \App\Models\User::where('role', 'karyawan')->whereNotNull('jabatan')->distinct()->pluck('jabatan');
            @endphp
            @foreach($semuaJabatan as $j)
                <a href="{{ route('admin.karyawan', ['jabatan' => $j]) }}"
                   class="px-4 py-2 {{ request('jabatan') == $j ? 'bg-emerald-600 text-white' : 'bg-white text-gray-600' }} rounded-xl text-[10px] font-black uppercase shadow-sm border border-gray-100 transition hover:bg-emerald-600 hover:text-white">
                   {{ $j }}
                </a>
            @endforeach
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse table-fixed">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-100">
                        <th class="px-6 py-4 w-1/3">User</th>
                        <th class="px-6 py-4 w-1/3">Email</th>
                        <th class="px-6 py-4 w-1/6">Jabatan</th>
                        <th class="px-6 py-4 text-center w-1/6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-5">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center font-black mr-4 shadow-sm flex-shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-gray-800 truncate">{{ $user->name }}</p>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">NIK: {{ $user->nik ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-sm font-medium text-gray-600 break-all">
                            {{ $user->email }}
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black rounded-lg border border-emerald-100 uppercase">
                                {{ $user->jabatan ?? 'Tidak ada' }}
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex justify-center gap-4 whitespace-nowrap">
                                <a href="{{ route('admin.user.edit', $user->id) }}" class="flex items-center text-orange-500 hover:text-orange-700 font-bold text-xs transition">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus karyawan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex items-center text-red-500 hover:text-red-700 font-bold text-xs transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-3xl mb-2">🔍</span>
                                <p class="text-gray-400 font-medium italic">Karyawan tidak ditemukan</p>
                                @if(request('search'))
                                    <a href="{{ route('admin.karyawan') }}" class="mt-2 text-emerald-600 text-xs font-bold underline">Tampilkan semua karyawan</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
