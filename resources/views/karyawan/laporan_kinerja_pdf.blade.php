<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kinerja - {{ $user->name }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; }
        .header { border-bottom: 2px solid #198754; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; color: #198754; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .bg-gray { background-color: #f8f9fa; }
        .text-center { text-align: center; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #777; }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">LAPORAN KINERJA ANDA BULAN INI</div>
        <p>PT Mukti Plantation | ID: #{{ $user->id }} | Nama: {{ $user->name }}</p>
    </div>

  <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kinerja - {{ $user->name }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; }
        .header { border-bottom: 2px solid #198754; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; color: #198754; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .bg-gray { background-color: #f8f9fa; }
        .text-center { text-align: center; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #777; }
        .box-bonus { border: 1px solid green; padding: 10px; margin-top: 10px; background-color: #e8f5e9; }
    </style>
</head>
<body>
    <h3>Ringkasan Kinerja</h3>
    <table>
        <tr>
            <th style="background-color: #f2f2f2;">Jabatan</th>
           <td>{{ $namaJabatan }}</td>
            <th style="background-color: #f2f2f2;">Skor Akhir SAW</th>
            <td>{{ number_format($v * 100, 1) }}%</td>
        </tr>
        <th style="background-color: #f2f2f2;">Pelanggaran Absensi</th>
            <td>{{ $totalPelanggaran }} Hari</td>
            <th style="background-color: #f2f2f2;">Status Kontrak</th>
<td>Aktif</td>
        </tr>
        <tr>
            <th style="background-color: #f2f2f2;">Bonus Kinerja</th>
            <td colspan="3">Rp {{ number_format($bonus, 0, ',', '.') }}</td>
        </tr>
    </table>

    <h3>Log Absensi Terakhir</h3>
    <table>
        <thead>
            <tr class="bg-gray">
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\Absensi::where('user_id', $user->id)->orderBy('tanggal', 'desc')->take(5)->get() as $absen)
            <tr>
                <td>{{ \Carbon\Carbon::parse($absen->tanggal)->format('d F Y') }}</td>
                <td>{{ $absen->jam_masuk }}</td>
                <td>{{ $absen->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($bonus > 0)
    <div class="box-bonus">
        <strong>Informasi Insentif:</strong>
        <p>Rekomendasi: {{ $rekomendasi }}</p>
        <p>Estimasi Bonus Semester: Rp {{ number_format($bonus, 0, ',', '.') }}</p>
    </div>
    @else
    <div style="padding: 10px; margin-top: 10px;">
        <p>Status: {{ $rekomendasi }}</p>
        <p>Belum ada insentif bonus untuk periode ini.</p>
    </div>
    @endif

    <table style="width: 100%; margin-top: 175px; border: none;">
    <tr>
        <!-- Kolom Karyawan -->
        <td style="width: 50%; border: none; text-align: center; vertical-align: top;">
            <p style="margin: 0;">Karyawan</p>
            <br><br><br>
            <p style="margin: 0;"><strong>{{ $user->name }}</strong></p>
        </td>
        <!-- Kolom Manajer HRD -->
        <td style="width: 50%; border: none; text-align: center; vertical-align: top;">
            <p style="margin: 0;">HRD</p>
            <br><br><br>
            <!-- Garis dibuat dengan lebar tetap agar tidak bergeser -->
            <p style="margin: 0;"><span style="border-bottom: 1px solid #000; display: inline-block; width: 150px;"></span></p>
        </td>
    </tr>
</table>

    <div class="footer">
        Dokumen ini diterbitkan secara resmi oleh PT Mustika Agung Sentosa - {{ date('d F Y') }}
    </div>

</body>
</html>
