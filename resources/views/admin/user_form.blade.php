@extends('layouts.full')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <div class="mb-6">
       <h2 class="text-xl font-bold">
        {{ request()->is('*/tambah/admin') ? 'TAMBAH ADMIN' : 'TAMBAH KARYAWAN' }}
       </h2>
        <p class="text-sm text-gray-500">Silakan isi data untuk mendaftarkan user baru ke sistem.</p>
    </div>

    <form action="{{ route('admin.user.store') }}" method="POST">
        @if ($errors->any())
    <div class="bg-red-100 p-4 mb-4 text-red-700">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        @csrf
        <input type="hidden" name="redirect_to" value="{{ request()->is('*/tambah/karyawan') ? 'admin.karyawan' : 'admin.manajemen.user' }}">

        <div class="space-y-5">
            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Nama Lengkap</label>
                <input type="text" name="name" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="Masukkan nama..." required>
            </div>

            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">NIK</label>
                <input type="text" name="nik" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="Contoh: 12345678" required>
            </div>

            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Email (Opsional)</label>
                <input type="email" name="email" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="email@contoh.com">
            </div>

            <!-- Role Section -->
            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Hak Akses (Role)</label>
                <select name="role" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
                    @if(request()->is('*/tambah/karyawan'))
                        <option value="karyawan" selected>Karyawan</option>
                    @else
                        <option value="" disabled selected>Pilih Hak Akses...</option>
                        <option value="admin">Admin</option>
                        <option value="karyawan">Karyawan</option>
                    @endif
                </select>
            </div>

            <!-- Jabatan Section -->
            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Jabatan</label>
                <select name="jabatan" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
                    <option value="" disabled selected>Pilih Jabatan...</option>
                    <option value="Mandor Panen">Mandor Panen</option>
                    <option value="Kerani Devisi">Kerani Devisi</option>
                    <option value="Mandor">Mandor</option>
                    <option value="Mandor Rawat">Mandor Rawat</option>
                    <option value="Karyawan Pemupuk">Karyawan Pemupuk</option>
                    <option value="Pemanen">Pemanen</option>
                    <option value="Pemuat Buah">Pemuat Buah</option>
                    <option value="Operator Quick">Operator Quick</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Password</label>
                <input type="password" name="password" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="Minimal 8 karakter" required>
            </div>
        </div>

     <div class="flex gap-3 mt-8">
    <button type="submit"
        class="flex-1 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition">
        SIMPAN USER
    </button>

    <a href="{{ url()->previous() }}"
        class="flex-1 py-3 text-center bg-gray-200 text-gray-700 rounded-xl font-bold hover:bg-gray-300 transition">
        BATAL
    </a>
</div>

</form>


@endsection
