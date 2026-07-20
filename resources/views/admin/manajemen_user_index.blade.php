@extends('layouts.full')

@section('content')
<div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 uppercase tracking-tight">Manajemen User</h2>
            <p class="text-sm text-gray-500 font-medium">Kelola semua akun akses sistem</p>
        </div>

        <div class="flex-1 w-full max-w-md">
            <form action="{{ route('admin.manajemen.user') }}" method="GET" class="relative group">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama, NIK, atau email..."
                       class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all group-hover:border-gray-300">
                <div class="absolute left-4 top-3 text-gray-400 group-focus-within:text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                @if(request('search'))
                    <a href="{{ route('admin.manajemen.user') }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500 transition">✕</a>
                @endif
            </form>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-2xl font-bold text-xs shadow-sm hover:bg-gray-200 transition uppercase">←Kembali</a>
            <a href="{{ route('admin.user.create', 'admin') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-2xl font-bold text-xs shadow-md hover:bg-indigo-700 transition">+ TAMBAH USER</a>

        </div>
    </div>

    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('admin.manajemen.user') }}"
           class="px-4 py-2 {{ !request('jabatan') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600' }} rounded-xl text-[10px] font-black uppercase shadow-sm border border-gray-100 transition hover:bg-indigo-600 hover:text-white">
           SEMUA
        </a>
        @php
            $semuaJabatan = \App\Models\User::whereNotNull('jabatan')->distinct()->pluck('jabatan');
        @endphp
        @foreach($semuaJabatan as $j)
            <a href="{{ route('admin.manajemen.user', ['jabatan' => $j]) }}"
               class="px-4 py-2 {{ request('jabatan') == $j ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600' }} rounded-xl text-[10px] font-black uppercase shadow-sm border border-gray-100 transition hover:bg-indigo-600 hover:text-white">
               {{ $j }}
            </a>
        @endforeach
    </div>

    <div class="overflow-x-auto rounded-2xl border border-gray-50">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-100">
                    <th class="px-6 py-4">Pengguna / NIK</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">Jabatan</th>
                    <th class="px-6 py-4">Role</th>

                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>

    @forelse ($users as $user)
    <tr class="hover:bg-gray-50/30 transition">
        {{-- Diubah dari py-5 menjadi py-3 --}}
        <td class="px-6 py-3">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center font-black mr-4 shadow-sm">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800">{{ $user->name }}</p>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">NIK: {{ $user->nik ?? '-' }}</p>
                </div>
            </div>
        </td>

        {{-- Diubah dari py-5 menjadi py-3 --}}
        <td class="px-6 py-3 text-sm font-medium text-gray-600">{{ $user->email }}</td>

        {{-- Diubah dari py-5 menjadi py-3 --}}
        <td class="px-6 py-3">
            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-black rounded-lg border border-indigo-100 uppercase">
                {{ $user->jabatan ?? '-' }}
            </span>
        </td>

        {{-- Diubah dari py-5 menjadi py-3 --}}
        <td class="px-6 py-3">
            <span class="px-3 py-1 {{ $user->role == 'admin' ? 'bg-amber-50 text-amber-600 border-amber-100' : 'bg-gray-100 text-gray-600 border-gray-200' }} text-[10px] font-black rounded-lg border uppercase">
                {{ $user->role ?? 'Karyawan' }}
            </span>
        </td>

        {{-- Diubah dari py-5 menjadi py-3 --}}
        <td class="px-6 py-3">
            <div class="flex justify-center gap-4">
                <a href="{{ route('admin.user.edit', $user->id) }}" class="flex items-center text-orange-500 hover:text-orange-700 font-bold text-xs transition">✏️ Edit</a>
                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus user ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center text-red-500 hover:text-red-700 font-bold text-xs transition">🗑️ Hapus</button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="px-6 py-12 text-center">
            <div class="flex flex-col items-center">
                <span class="text-3xl mb-2">🔍</span>
                <p class="text-gray-400 font-medium italic">User tidak ditemukan</p>
            </div>
        </td>
    </tr>
    @endforelse
</tbody>
        </table>
    </div>
</div>
@endsection
