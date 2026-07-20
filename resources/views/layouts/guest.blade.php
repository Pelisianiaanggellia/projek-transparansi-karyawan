<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Menggunakan CDN Tailwind agar langsung berfungsi -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Wrapper utama dengan flexbox untuk memusatkan konten -->
    <div class="min-h-screen flex flex-col justify-center items-center p-6"
         style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=2070');
                background-size: cover;
                background-position: center;">

        <!-- Kotak konten putih -->
        <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-lg">
            {{ $slot }}
        </div>
    </div>
</body>
</html>