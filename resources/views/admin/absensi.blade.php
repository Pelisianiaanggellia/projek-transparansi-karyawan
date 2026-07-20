<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="p-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-emerald-100 border border-emerald-400 text-emerald-700 rounded-xl font-bold text-sm">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl font-bold text-sm">
                ❌ {{ session('error') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-2 uppercase">🎯 Integrasi Data Absensi Fingerprint</h3>
                <p class="text-gray-400 text-sm mb-4">Unduh template Excel yang disediakan, isi data kehadiran karyawan dari mesin finger, lalu unggah kembali untuk diproses oleh sistem SPK.</p>

                <a href="{{ asset('templates/template_absensi.xlsx') }}" download
                   class="inline-flex items-center space-x-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl transition shadow-sm">
                    <span>📥</span> <span>Download Template Excel</span>
                </a>
            </div>

            <div class="border-t md:border-t-0 md:border-l border-gray-100 md:pl-6 flex flex-col justify-center">
                <form action="{{ route('admin.absensi.import') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Pilih File Excel (.xlsx)</label>
                    <div class="flex items-center space-x-3">
                        <input type="file" name="file_excel" required
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:uppercase file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-gray-200 rounded-xl p-1 bg-gray-50">

                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm px-5 py-2.5 rounded-xl transition shadow-md whitespace-nowrap">
                            📤 Unggah
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800 uppercase">📊 Data Riwayat Absensi Hasil Import</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-400 text-xs font-bold uppercase tracking-wider border-b border-gray-100">
                            <th class="p-4">No</th>
                            <th class="p-4">NIK Karyawan</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-600 divide-y divide-gray-50">
                        @forelse($data_absensi as $key => $absen)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="p-4 font-medium text-gray-800">{{ $key + 1 }}</td>
                                <td class="p-4">{{ $absen->nik }}</td>
                                <td class="p-4">{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d F Y') }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase
                                        {{ $absen->status == 'Hadir' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                        {{ $absen->status == 'Izin' ? 'bg-blue-50 text-blue-600' : '' }}
                                        {{ $absen->status == 'Alpa' ? 'bg-red-50 text-red-600' : '' }}
                                        {{ $absen->status == 'Telat' ? 'bg-yellow-50 text-yellow-600' : '' }}
                                    ">
                                        {{ $absen->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-400">{{ $absen->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-gray-400 font-medium">Belum ada data absensi. Silakan unggah file Excel di atas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
