@extends('layouts.full')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 uppercase">Edit Pengguna</h2>
        @if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-xl text-sm">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <p class="text-sm text-gray-500">Update informasi untuk user: <b>{{ $user->name }}</b></p>
    </div>

    <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Nama Lengkap</label>
                <input type="text" name="name" value="{{ $user->name }}" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
            </div>

            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">NIK</label>
                <input type="text" name="nik" value="{{ $user->nik }}" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
            </div>

            <div>
                <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Email</label>
                <input type="email" name="email" value="{{ $user->email }}" class="w-full mt-1 px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
            </div>

           <div class="form-group">
    <label for="role">Role / Peran</label>
    <select name="role" class="form-control" id="role" required>
        <option value="karyawan" {{ old('role', $user->role) == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
    </select>
</div>

            <div class="mb-3">
    <label for="jabatan" class="form-label">Jabatan</label>
    <select name="jabatan" class="form-control" required>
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



        <div class="flex gap-3 mt-8">
            <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition">SIMPAN PERUBAHAN</button>
            <a href="{{ route('admin.manajemen.user') }}" class="px-8 py-3 bg-gray-100 text-gray-500 rounded-xl font-bold hover:bg-gray-200 transition text-center">KEMBALI</a>
        </div>
    </form>
</div>
@endsection
