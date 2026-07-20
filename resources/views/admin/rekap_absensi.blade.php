@extends('layouts.full')

@section('content')

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Rekap Absensi Bulanan</h2>
            <p class="text-sm text-gray-500">Status: K=Hadir, S=Sakit, M=Mangkir, P1=Izin Tidak Dibayar, C=Cuti</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-[#1a1c2e] text-white text-sm font-bold rounded-lg hover:bg-slate-700">Kembali</a>
    </div>

    <div class="flex flex-wrap gap-4 mb-6 bg-white p-4 rounded-xl border border-gray-100 items-end">
        <form action="{{ route('admin.rekap_absensi') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase">Bulan</label>
                <select name="bulan" class="border p-2 rounded text-xs w-24">
                    @for ($m=1; $m<=12; $m++)
                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}"
                            {{ request('bulan', date('m')) == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase">Tahun</label>
                <select name="tahun" class="border p-2 rounded text-xs w-24">
                    @for ($y=date('Y')-1; $y<=date('Y')+1; $y++)
                        <option value="{{ $y }}" {{ request('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase">Jabatan</label>
                <select name="jabatan" class="border p-2 rounded text-xs w-32">
                    <option value="">Semua</option>
                    @foreach($daftarJabatan as $j)
                        <option value="{{ $j }}" {{ request('jabatan') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-500 uppercase">Cari Nama</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." class="border p-2 rounded text-xs w-40">
            </div>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded text-xs font-bold">FILTER</button>
            <a href="{{ route('admin.rekap_absensi') }}" class="bg-gray-400 text-white px-4 py-2 rounded text-xs font-bold">RESET</a>
        </form>

        <div class="ml-auto flex items-end">
            <form action="{{ route('admin.absensi.import') }}" method="POST" enctype="multipart/form-data" class="flex gap-2">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase">Import Excel</label>
                    <input type="file" name="file_excel" class="text-xs border p-1 rounded" required>
                </div>
                <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded text-xs font-bold self-end">UPLOAD</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full min-w-[1500px] text-left border-collapse text-xs">
            <thead class="bg-slate-100 border-b border-gray-200">
                <tr>
                    <th class="p-3 border-r w-10 text-center">No</th>
                    <th class="p-3 border-r w-24">NIK Karyawan</th>
                    <th class="p-3 border-r w-40">Nama</th>
                    <th class="p-3 border-r w-32">Jabatan</th>
                    <th class="p-3 border-r w-24">Status Karyawan</th>
                    @for($h = 1; $h <= $totalHariBulanIni; $h++)
                        @php
                            $tglFmt = request('tahun', date('Y')) . '-' . request('bulan', date('m')) . '-' . str_pad($h, 2, '0', STR_PAD_LEFT);
                            $isOff = \App\Services\HolidayService::isHoliday($tglFmt);
                        @endphp
                        <th class="p-2 border-r text-center w-8 {{ $isOff ? 'bg-red-100 text-red-600' : '' }}">{{ $h }}</th>
                    @endfor
                    <th class="p-3 border-l text-center font-bold bg-slate-200 text-gray-800">Total Gaji</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $index => $user)
                @php
                    $totalHadir = 0;
                    $jabatan = strtolower($user->jabatan ?? '');
                    $gajiPerHari = match(true) {
                        str_contains($jabatan, 'mandor') => 180350,
                        str_contains($jabatan, 'kerani') => 160350,
                        str_contains($jabatan, 'operator quick') => 154800,
                        default => 142805,
                    };
                    if ($user->gaji_per_hari > 0) { $gajiPerHari = $user->gaji_per_hari; }
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border-r text-center">{{ $index + 1 }}</td>
                    <td class="p-3 border-r">{{ $user->nik ?? '-' }}</td>
                    <td class="p-3 border-r font-bold text-gray-800">{{ $user->name }}</td>
                    <td class="p-3 border-r text-gray-600">{{ $user->jabatan ?? '-' }}</td>
                    <td class="p-3 border-r text-gray-600">{{ $user->status_karyawan ?? '-' }}</td>

                    @for($h = 1; $h <= $totalHariBulanIni; $h++)
                        @php
                            $tglFmt = request('tahun', date('Y')) . '-' . request('bulan', date('m')) . '-' . str_pad($h, 2, '0', STR_PAD_LEFT);
                            $isOff = \App\Services\HolidayService::isHoliday($tglFmt);
                            $absen = $rekap[$user->id][$h] ?? null;
                            if (!$isOff && $absen && strtolower(trim($absen->status)) == 'hadir') { $totalHadir++; }

                            $status = $absen ? strtolower(trim($absen->status)) : '';
                            $simbol = match($status) { 'hadir' => 'K', 'sakit' => 'S', 'mangkir' => 'M', 'izin tidak dibayar' => 'P1', 'cuti' => 'C', default => '-' };
                            $color = match($status) { 'hadir' => 'bg-emerald-500', 'sakit' => 'bg-blue-500', 'mangkir' => 'bg-red-600', 'izin tidak dibayar' => 'bg-purple-500', 'cuti' => 'bg-amber-500', default => 'bg-gray-200 text-gray-400' };
                        @endphp
                        <td class="p-1 border-r text-center {{ $isOff ? 'bg-red-50' : '' }}">
                            @if(!$isOff)
                                <button onclick="showDetail({{ json_encode($absen) }}, '{{ $user->name }}', {{ $h }})"
                                        class="w-6 h-6 rounded-full font-bold text-[10px] text-white flex items-center justify-center {{ $color }}">
                                    {{ $simbol }}
                                </button>
                            @else
                                <span class="text-red-300 font-bold text-[10px]">X</span>
                            @endif
                        </td>
                    @endfor
                    <td class="p-3 border-l text-center font-bold text-emerald-600 bg-slate-50">
                        {{ number_format($totalHadir * $gajiPerHari, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $totalHariBulanIni + 6 }}" class="p-4 text-center text-gray-400">Data tidak ditemukan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal tetap sama --}}
<div id="modalDetail" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl w-80 p-6 shadow-xl">
        <h3 class="font-bold text-lg mb-1" id="modalNama"></h3>
        <p class="text-sm text-gray-400 mb-4" id="modalTanggal"></p>
        <form id="formAbsen" method="POST">
            @csrf @method('PUT')
            <div class="space-y-3">
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-500">Jam Masuk</label>
                    <input type="text" name="jam_masuk" id="inJamMasuk" class="w-full border p-2 rounded text-sm">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-500">Jam Pulang</label>
                    <input type="text" name="jam_pulang" id="inJamPulang" class="w-full border p-2 rounded text-sm">
                </div>
                <div>
                    <label class="text-[10px] font-bold uppercase text-gray-500">Status Kehadiran</label>
                    <select name="status" id="inStatus" class="w-full border p-2 rounded text-sm">
                        <option value="hadir">K - Hadir</option>
                        <option value="sakit">S - Sakit</option>
                        <option value="mangkir">M - Mangkir (Bolos)</option>
                        <option value="cuti">C - Cuti</option>
                    </select>
                </div>
            </div>
            <div class="flex gap-2 mt-6">
                <button type="button" onclick="closeModal()" class="flex-1 py-2 text-sm bg-gray-100 rounded">Batal</button>
                <button type="submit" class="flex-1 py-2 text-sm bg-emerald-600 text-white rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showDetail(absen, nama, tgl) {
        if(!absen) return alert('Data belum tersedia untuk tanggal ini');
        document.getElementById('modalNama').innerText = nama;
        document.getElementById('modalTanggal').innerText = 'Tanggal: ' + tgl;
        document.getElementById('inJamMasuk').value = absen.jam_masuk || '-';
        document.getElementById('inJamPulang').value = absen.jam_pulang || '-';
        document.getElementById('inStatus').value = (absen.status || '').toLowerCase();
        document.getElementById('formAbsen').action = '/admin/rekap_absensi/' + absen.id;

        const modal = document.getElementById('modalDetail');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeModal() {
        const modal = document.getElementById('modalDetail');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection