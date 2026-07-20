<!DOCTYPE html>
<html lang="id">
<head>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        .kop { text-align: center; border-bottom: 2px solid #000; margin-bottom: 15px; }
        .logo { width: 60px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: center; }
        th { background-color: #f2f2f2; }
        h4 { margin-bottom: 5px; background: #eee; padding: 5px; }
    </style>
</head>
<body>
    @php
        $libur = ['2026-01-01', '2026-02-17', '2026-03-31', '2026-04-10', '2026-05-01', '2026-05-14', '2026-05-24', '2026-06-01', '2026-07-31', '2026-08-17', '2026-12-25'];
    @endphp
<div class="kop" style="text-align: center; border-bottom: 2px solid #000; margin-bottom: 15px;">

    <h2>PT. MUKTI AGUNG SENTOSA</h2>

    <p><strong>Alamat:</strong> Sekucing Labai, Simpang Hulu, Kabupaten Ketapang, Kalimantan Barat, 78854, Indonesia.</p>

    <p>Laporan Rekapitulasi Bulanan: {{ \Carbon\Carbon::create($tahun, $bulan)->format('F Y') }}</p>

</div>
    <h4>1. Data Absensi</h4>
    <table>
        <thead>
            <tr><th>Nama</th><th>Jabatan</th><th>Hadir</th><th>Sakit</th><th>Cuti</th><th>Mangkir</th></tr>
        </thead>
        <tbody>
            @php $grandTotalHadir = 0; $grandTotalSakit = 0; $grandTotalCuti = 0; $grandTotalMangkir = 0; @endphp
            @foreach($data as $u)
                @php
                    $countHadir = optional($u->absensis)->filter(function($absen) use ($libur) {
                        $tgl = date('Y-m-d', strtotime($absen->tanggal));
                        return strtolower(trim($absen->status)) == 'hadir' && date('w', strtotime($tgl)) != 0 && !in_array($tgl, $libur);
                    })->count() ?? 0;
                    $countSakit = optional($u->absensis)->where('status', 'Sakit')->count() ?? 0;
                    $countCuti = optional($u->absensis)->where('status', 'Cuti')->count() ?? 0;
                    $countMangkir = optional($u->absensis)->where('status', 'Mangkir')->count() ?? 0;
                    $grandTotalHadir += $countHadir; $grandTotalSakit += $countSakit; $grandTotalCuti += $countCuti; $grandTotalMangkir += $countMangkir;
                @endphp
                <tr>
                    <td style="text-align:left">{{ $u->name }}</td>
                    <td>{{ $u->jabatan ?? '-' }}</td>
                    <td>{{ $countHadir }}</td>
                    <td>{{ $countSakit }}</td>
                    <td>{{ $countCuti }}</td>
                    <td>{{ $countMangkir }}</td>
                </tr>
            @endforeach
            <tr style="background-color: #eee; font-weight: bold;">
                <td colspan="2" style="text-align: right;">TOTAL KESELURUHAN</td>
                <td>{{ $grandTotalHadir }}</td>
                <td>{{ $grandTotalSakit }}</td>
                <td>{{ $grandTotalCuti }}</td>
                <td>{{ $grandTotalMangkir }}</td>
            </tr>
        </tbody>
    </table>

    <h4>2. Data Izin (Tugas)</h4>
    <table>
        <thead><tr><th>Nama</th><th>Jabatan</th><th>Jumlah Izin</th></tr></thead>
        <tbody>
            @foreach($data as $u)
            <tr>
                <td style="text-align:left">{{ $u->name }}</td>
                <td>{{ $u->jabatan ?? '-' }}</td>
                <td>{{ $u->suratTugas ? $u->suratTugas->count() : 0 }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>3. Data Penilaian Kinerja</h4>
    <table>
        <thead><tr><th>Nama</th><th>Jabatan</th><th>Skor Rata-rata</th></tr></thead>
        <tbody>
            @foreach($data as $u)
            <tr>
                <td style="text-align:left">{{ $u->name }}</td>
                <td>{{ $u->jabatan ?? '-' }}</td>
                <td>{{ number_format($u->hasilSpk ? $u->hasilSpk->avg('skor_akhir') : 0, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>4. Data Gaji (Estimasi)</h4>
    <table>
        <thead><tr><th>Nama</th><th>Jabatan</th><th>Gaji Per Hari</th><th>Total Hadir</th><th>Total Gaji</th></tr></thead>
        <tbody>
            @foreach($data as $u)
            @php
                $totalHadirKaryawan = optional($u->absensis)->filter(function($absen) use ($libur) {
                    $tgl = date('Y-m-d', strtotime($absen->tanggal));
                    return strtolower(trim($absen->status)) == 'hadir' && date('w', strtotime($tgl)) != 0 && !in_array($tgl, $libur);
                })->count() ?? 0;
            @endphp
            <tr>
                <td style="text-align:left">{{ $u->name }}</td>
                <td>{{ $u->jabatan ?? '-' }}</td>
                <td>Rp {{ number_format($u->gaji_per_hari ?? 0, 0, ',', '.') }}</td>
                <td>{{ $totalHadirKaryawan }}</td>
                <td>Rp {{ number_format($totalHadirKaryawan * ($u->gaji_per_hari ?? 0), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
