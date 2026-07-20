<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Manajemen Karyawan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-login {
            background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=2070');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-login">
    <div class="min-h-screen flex items-center justify-center bg-black/50">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden p-8 m-4">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Login Sistem</h2>
                <p class="text-gray-500 text-sm">Manajemen Karyawan</p>
            </div>

            <!-- Pesan Error/Status -->
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600 text-center">{{ session('status') }}</div>
            @endif

            <!-- Menampilkan Error Validasi -->
            @if ($errors->any())
                <div class="mb-4 text-sm text-red-600 bg-red-50 p-3 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- NIK (Input utama untuk login) -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required autofocus
                        placeholder="Masukkan NIK Anda"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                </div>

                <!-- Kata Sandi -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kata sandi</label>
                    <div class="relative flex items-center">
                        <input id="password" type="password" name="password" required
                            placeholder="••••••••"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition pr-24">

                        <button type="button" onclick="togglePassword()" id="toggle-text"
                            class="absolute right-3 text-sm font-bold text-indigo-600 hover:text-indigo-800">
                            Tampilkan
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Lupa Sandi -->
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">Lupa kata sandi?</a>
                    @endif
                </div>

                <!-- Tombol Masuk -->
                <button type="submit"
                    class="w-full bg-[#1e293b] text-white font-bold py-3 rounded-lg hover:bg-slate-800 transition shadow-lg tracking-widest">
                    MASUK
                </button>
            </form>

            <!-- Link ke Registrasi (Opsional) -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline">Daftar di sini</a></p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const toggleText = document.getElementById('toggle-text');
            if (password.type === 'password') {
                password.type = 'text';
                toggleText.innerText = 'Sembunyikan';
            } else {
                password.type = 'password';
                toggleText.innerText = 'Tampilkan';
            }
        }
    </script>
</body>
</html>
