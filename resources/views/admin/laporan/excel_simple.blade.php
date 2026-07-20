<!-- 1. DATA ABSENSI -->
<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th colspan="6" style="text-align: center; font-weight: bold;">DATA ABSENSI {{ $bulan }}/{{ $tahun }}</th>
        </tr>
        <tr><th>Nama</th><th>Jabatan</th><th>Hadir</th><th>Sakit</th><th>Cuti</th><th>Mangkir</th></tr>
    </thead>
    <tbody>
        @php
            $libur = ['2026-01-01', '2026-02-17', '2026-03-31', '2026-04-10', '2026-05-01', '2026-05-14', '2026-05-24', '2026-06-01', '2026-07-31', '2026-08-17', '2026-12-25'];
        @endphp
        @foreach($data as $u)
            @php
                // Menghitung status absensi dengan filter libur
                $h = $u->absensis ? $u->absensis->filter(function($a) use ($libur) {
                    $tgl = date('Y-m-d', strtotime($a->tanggal));
                    return strtolower(trim($a->status)) == 'hadir' && date('w', strtotime($tgl)) != 0 && !in_array($tgl, $libur);
                })->count() : 0;
                $s = $u->absensis ? $u->absensis->where('status', 'Sakit')->count() : 0;
                $c = $u->absensis ? $u->absensis->where('status', 'Cuti')->count() : 0;
                $m = $u->absensis ? $u->absensis->where('status', 'Mangkir')->count() : 0;
            @endphp
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->jabatan ?? '-' }}</td>
                <td>{{ $h }}</td>
                <td>{{ $s }}</td>
                <td>{{ $c }}</td>
                <td>{{ $m }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<br>

<!-- 2. DATA PENILAIAN KINERJA -->
<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th colspan="3" style="text-align: center; font-weight: bold;">DATA PENILAIAN KINERJA</th>
        </tr>
        <tr><th>Nama</th><th>Jabatan</th><th>Skor Rata-rata</th></tr>
    </thead>
    <tbody>
        @foreach($data as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->jabatan ?? '-' }}</td>
            <td>{{ $u->hasilSpk->count() > 0 ? number_format($u->hasilSpk->avg('skor_akhir'), 2) : '0.00' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

<!-- 3. DATA IZIN (SURAT TUGAS) -->
<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th colspan="4" style="text-align: center; font-weight: bold;">DATA IZIN / SURAT TUGAS</th>
        </tr>
        <tr><th>Nama</th><th>Nomor Surat</th><th>Tujuan</th><th>Periode Tugas</th></tr>
    </thead>
    <tbody>
        @foreach($data as $u)
            @forelse($u->suratTugas as $surat)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $surat->nomor_surat }}</td>
                <td>{{ $surat->tujuan_kota }}</td>
                <td>{{ \Carbon\Carbon::parse($surat->periode_tugas)->format('d-m-Y') }}</td>
            </tr>
            @empty
            <tr>
                <td>{{ $u->name }}</td>
                <td colspan="3" style="text-align: center; color: #999;">Tidak ada izin</td>
            </tr>
            @endforelse
        @endforeach
    </tbody>
</table>

<br>

<!-- 4. DATA GAJI (ESTIMASI) -->
<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th colspan="5" style="text-align: center; font-weight: bold;">DATA GAJI (ESTIMASI)</th>
        </tr>
        <tr><th>Nama</th><th>Jabatan</th><th>Gaji/Hari</th><th>Total Hadir</th><th>Total Gaji</th></tr>
    </thead>
    <tbody>
        @foreach($data as $u)
        @php
            // Menggunakan filter yang sama agar sinkron
            $totalHadir = $u->absensis ? $u->absensis->filter(function($a) use ($libur) {
                $tgl = date('Y-m-d', strtotime($a->tanggal));
                return strtolower(trim($a->status)) == 'hadir' && date('w', strtotime($tgl)) != 0 && !in_array($tgl, $libur);
            })->count() : 0;
            $gaji = $u->gaji_per_hari ?? 0;
        @endphp
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->jabatan ?? '-' }}</td>
            <td>{{ number_format($gaji, 0, ',', '.') }}</td>
            <td>{{ $totalHadir }}</td>
            <td>{{ number_format($gaji * $totalHadir, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
