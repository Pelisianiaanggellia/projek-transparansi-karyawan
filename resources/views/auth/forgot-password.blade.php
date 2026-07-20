<x-guest-layout>
    <!-- Tombol Kembali -->
    <div class="absolute top-0 left-0 p-6">
        <a href="{{ route('login') }}" class="text-white bg-black bg-opacity-50 px-4 py-2 rounded-lg hover:bg-opacity-70 transition">
            &larr; Kembali
        </a>
    </div>

    <!-- Kotak Putih -->
    <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white bg-opacity-95 shadow-md overflow-hidden sm:rounded-lg">
        <div class="mb-4 text-sm text-gray-600">
            {{ __('Lupa kata sandi? Masukkan email Anda di bawah ini.') }}
        </div>

        <!-- Status sukses/gagal -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                <!-- PENTING: Baris ini untuk memunculkan pesan error jika ada -->
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Kirim Tautan Reset') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>