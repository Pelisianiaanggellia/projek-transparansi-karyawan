<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .kop-surat { text-align: center; border-bottom: 2px solid #000; margin-bottom: 10px; }
        .logo { width: 80px; height: auto; margin-bottom: 5px; }

        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }

        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f2f2f2; font-weight: bold; }
    </style>
</head>
<body>
    <div class="kop-surat">
        @php
            $path = public_path('images/logo.jpeg');
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data_img = file_get_contents($path);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data_img);
                echo '<img src="'.$base64.'" class="logo">';
            }
        @endphp
        <h2>PT. MUKTI AGUNG SENTOSA</h2>
        <p>Sekucing Labai, Simpang Hulu Ketapang, Kabupaten Ketapang, Kalimantan Barat, 78854 Indonesia</p>
    </div>

    <h3>Laporan Rekap Absensi</h3>
    <p>Periode: {{ date('d F Y', strtotime($dari)) }} s/d {{ date('d F Y', strtotime($sampai)) }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Karyawan</th>
                <th>Hadir</th>
                <th>Sakit</th>
                <th>Cuti</th>
                <th>Mangkir</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $user)
            @php
                $h = $user->absensis->where('status', 'Hadir')->count();
                $s = $user->absensis->where('status', 'Sakit')->count();
                $c = $user->absensis->where('status', 'Cuti')->count();
                $m = $user->absensis->where('status', 'Mangkir')->count();
                $total = $h + $s + $c + $m;
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td style="text-align: left;">{{ $user->name }}</td>
                <td>{{ $h }}</td>
                <td>{{ $s }}</td>
                <td>{{ $c }}</td>
                <td>{{ $m }}</td>
                <td><strong>{{ $total }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
