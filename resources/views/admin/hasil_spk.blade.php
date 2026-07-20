<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penilaian SAW - {{ $user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 p-4 md:p-12">

    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="javascript:history.back()" class="inline-flex items-center text-sm font-bold text-gray-500 hover:text-green-600 transition group">
                <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                KEMBALI
            </a>
        </div>

        <div class="bg-white shadow-2xl rounded-[2rem] overflow-hidden border border-gray-200">
            <div class="p-10 text-center bg-gradient-to-b from-white to-gray-50">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-[0.2em] mb-2">Skor Akhir SAW</p>
                <h1 class="text-6xl font-black text-green-600 mb-4">{{ number_format($v, 1) }}%</h1>
                <div class="inline-block px-4 py-1.5 rounded-full {{ $bonus > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} text-xs font-bold uppercase tracking-wider">
                    {{ $rekomendasi }}
                </div>
            </div>

            <div class="mx-8 mb-8 p-8 rounded-3xl border-2 border-dashed {{ $bonus > 0 ? 'border-green-200 bg-green-50/30' : 'border-yellow-200 bg-yellow-50/30' }} text-center">
                <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Estimasi Bonus Kinerja</p>
                <h2 class="text-5xl font-bold text-gray-800">
                    <span class="text-2xl">Rp</span> {{ number_format($bonus, 0, ',', '.') }}
                </h2>
                <p class="text-[10px] text-gray-400 mt-3">
                    *Perhitungan otomatis periode {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                </p>
            </div>

            <div class="px-8 pb-10">
                <div class="mt-4">
                    <div class="flex justify-between text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3 px-2">
                        <p>Kriteria Penilaian</p>
                        <p>Nilai Kinerja</p>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between py-3 border-b border-gray-50 text-sm">
                            <span class="text-gray-600">Kehadiran (50%)</span>
                            <span class="text-blue-600 font-bold">{{ $kehadiran }}%</span>
                        </div>

                        <div class="flex justify-between py-3 border-b border-gray-50 text-sm">
                            <span class="text-gray-600">Disiplin (50%)</span>
                            <span class="text-blue-600 font-bold">{{ $disiplin }}%</span>
                        </div>

                        <div class="flex justify-between py-3 text-sm">
                            <span class="text-gray-600 font-bold">Total Pelanggaran</span>
                            <span class="text-gray-800 font-bold">{{ $totalPelanggaran }} Hari</span>
                        </div>

                        <div class="flex justify-between py-3 border-t border-gray-50 text-sm">
                            <span class="text-gray-600 italic">Jabatan</span>
                            <span class="text-gray-800 font-bold">{{ $namaJabatan ?? 'Tidak Ada Jabatan' }}</span>
                        </div>
                    </div>



            <div class="bg-gray-900 p-6 text-white flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center font-bold text-lg mr-3 uppercase">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-[9px] text-gray-400 leading-none uppercase">Nama Karyawan</p>
                        <p class="font-bold text-sm">{{ $user->name }}</p>
                    </div>
                </div>
                <p class="text-[10px] text-gray-500 uppercase tracking-widest">PT MUKTI PLANTATION</p>
            </div>
        </div>
    </div>
</body>
</html>
