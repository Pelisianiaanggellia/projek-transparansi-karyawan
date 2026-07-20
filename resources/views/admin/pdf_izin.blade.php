<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Tugas - {{ $izin->nomor_surat }}</title>
    <style>
        body { font-family: 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header-table { width: 100%; border: 1px solid #000; border-collapse: collapse; }
        .header-table td { padding: 10px; border: 1px solid #000; }
        .logo { width: 50px; }
        .title { text-align: center; font-size: 16px; font-weight: bold; text-decoration: underline; }
        .sub-title { text-align: center; font-size: 11px; }

        .content { margin-top: 20px; }
        .info-table { width: 100%; margin-top: 10px; border-collapse: collapse; }
        .info-table td { padding: 4px; vertical-align: top; }
        .label { width: 180px; }
        .colon { width: 10px; }

        .footer { margin-top: 30px; margin-left: 60%; text-align: center; }
        .tte-box {
            border: 1px dashed #1a5d1a;
            padding: 10px;
            margin: 10px 0;
            color: #1a5d1a;
            font-size: 10px;
            background-color: #f9fff9;
        }
        .signature-name { font-weight: bold; text-decoration: underline; }

        .bottom-table { width: 100%; border: 1px solid #000; margin-top: 40px; border-collapse: collapse; }
        .bottom-table td { border: 1px solid #000; padding: 20px; width: 50%; height: 80px; }
        .note { font-size: 10px; font-style: italic; margin-top: 10px; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td width="40%">
                <strong>Mukti Plantation</strong><br>
                KEBUN MUKTI AGRO-1<br>
                <small>Wilayah Ketapang</small>
            </td>
            <td class="title" width="60%">
                SURAT TUGAS
            </td>
        </tr>
    </table>

    <div style="text-align: center; margin-top: 5px;">
        No. {{ $izin->nomor_surat }}
    </div>

    <div class="content">
        <p>Dengan ini kami berikan tugas kepada :</p>
        <table class="info-table">
            <tr>
                <td class="label">- Nama</td><td class="colon">:</td>
                <td><strong>{{ $izin->user->name }}</strong></td>
            </tr>
            <tr>
                <td class="label">- Jabatan</td><td class="colon">:</td>
                <td>{{ $izin->jabatan }}</td>
            </tr>
            <tr>
                <td class="label">- Departmen</td><td class="colon">:</td>
                <td>{{ $izin->departmen }}</td>
            </tr>
        </table>

        <p>Untuk melaksanakan tugas-tugas perusahaan sebagai berikut :</p>
        <table class="info-table">
            <tr>
                <td class="label">- Periode Tugas</td><td class="colon">:</td>
                <td>{{ \Carbon\Carbon::parse($izin->periode_tugas)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">- Kota Tujuan</td><td class="colon">:</td>
                <td>{{ $izin->tujuan_kota }}</td>
            </tr>
            <tr>
                <td class="label">- Jam Keberangkatan</td><td class="colon">:</td>
                <td>{{ $izin->jam_berangkat }} WIB</td>
            </tr>
            <tr>
                <td class="label">- Transportasi</td><td class="colon">:</td>
                <td>{{ $izin->transportasi }}</td>
            </tr>
            <tr>
                <td class="label">- Penginapan</td><td class="colon">:</td>
                <td>{{ $izin->penginapan }}</td>
            </tr>
            <tr>
                <td class="label">- Uang Muka</td><td class="colon">:</td>
                <td>Rp {{ number_format($izin->uang_muka, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">- Tugas yang dilaksanakan</td><td class="colon">:</td>
                <td>{{ $izin->tugas_detail }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Ketapang, {{ \Carbon\Carbon::parse($izin->updated_at)->format('d F Y') }}<br>
        Pemberi Tugas,

        <div class="tte-box">
            <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" width="60" alt="QR Code"><br>
            Ditandatangani secara Elektronik oleh Sistem<br>
            <strong>MUKTI PLANTATION</strong>
        </div>

        <div class="signature-name">Yusuf R Simanjuntak</div>
        Estate Manager
    </div>

    <table class="bottom-table">
        <tr>
            <td>
                <strong>Bukti di tempat tujuan :</strong><br><br>
                <small>Tanggal & Jam Tiba : .........................</small><br>
                <small>Tanda Tangan Pimpinan Setempat :</small>
            </td>
            <td>
                <br><br>
                <small>Tanggal & Jam Kembali : .........................</small><br>
                <small>Tanda Tangan Pimpinan Setempat :</small>
            </td>
        </tr>
    </table>

    <p class="note">Catatan : Uang Muka harus dipertanggung jawabkan selama 3 hari setelah kembali dari perjalanan dinas.</p>

</body>
</html>
