<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

@php
    $user = auth()->user();
@endphp

<div class="max-w-4xl mx-auto py-10 px-4">

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-gray-800">
            Pengaturan Akun
        </h1>

       <button
    onclick="window.history.back()"
    class="px-4 py-2 rounded-xl border border-gray-300 text-sm font-medium text-gray-700 hover:bg-black hover:text-white active:bg-black active:text-white transition-all duration-200">
    Kembali
</button>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 bg-red-50 p-4 rounded-xl border border-red-200 text-red-600 text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FOTO / INISIAL -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
        <div class="flex flex-col items-center">

            <div class="h-24 w-24 rounded-full bg-emerald-500 flex items-center justify-center overflow-hidden border-4 border-emerald-100">

                @if(!empty($user->profile_photo_path))
                    <img
                        src="{{ asset($user->profile_photo_path) }}"
                        alt="Foto Profil"
                        class="w-full h-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    <span
                        style="display:none"
                        class="w-full h-full flex items-center justify-center text-white text-4xl font-bold">
                        {{ strtoupper(substr($user->name ?? 'U',0,1)) }}
                    </span>

                @else

                    <span class="text-white text-4xl font-bold">
                        {{ strtoupper(substr($user->name ?? 'U',0,1)) }}
                    </span>

                @endif

            </div>

            <h2 class="mt-4 text-lg font-semibold text-gray-800">
                {{ $user->name }}
            </h2>

            <p class="text-sm text-gray-500">
                {{ $user->email }}
            </p>

        </div>
    </div>

    <!-- INFORMASI PRIBADI -->
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">

            <h3 class="text-lg font-bold text-gray-800 mb-4">
                Informasi Pribadi
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase mb-2">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name',$user->name) }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-emerald-500/10 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-black text-gray-400 uppercase mb-2">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email',$user->email) }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-4 focus:ring-emerald-500/10 outline-none">
                </div>

            </div>

            <div class="mt-6 flex justify-end">
                <button
                    type="submit"
                    class="bg-emerald-500 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-emerald-600 transition">
                    Simpan Perubahan
                </button>
            </div>

        </div>

    </form>

    <!-- PASSWORD -->
    <div class="mt-6 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">

        <h3 class="text-lg font-bold text-gray-800 mb-4">
            Keamanan Akun
        </h3>

        <form method="POST" action="{{ route('profile.update') }}">

            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 gap-4">

                <input
                    type="password"
                    name="current_password"
                    placeholder="Password Saat Ini"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none">

                <input
                    type="password"
                    name="password"
                    placeholder="Password Baru"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none">

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Konfirmasi Password Baru"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none">

            </div>

            <div class="mt-4 flex justify-end">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition">

                    Perbarui Password

                </button>

            </div>

        </form>

    </div>

    <!-- HAPUS AKUN -->
    <div class="mt-6 bg-red-50 p-6 rounded-2xl border border-red-100">

        <h3 class="text-lg font-bold text-red-800 mb-2">
            Hapus Akun
        </h3>

        <p class="text-sm text-red-600 mb-4">
            Setelah akun dihapus, semua data akan hilang permanen.
        </p>

        <form method="POST" action="{{ route('profile.destroy') }}">

            @csrf
            @method('DELETE')

            <input
                type="password"
                name="password"
                placeholder="Konfirmasi Password untuk Hapus"
                class="w-full px-4 py-3 rounded-xl border border-red-200 mb-4 outline-none">

            <button
                type="submit"
                onclick="return confirm('Apakah Anda yakin?')"
                class="bg-red-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-red-700 transition">

                Hapus Akun Permanen

            </button>

        </form>

    </div>

</div>

</body>
</html>