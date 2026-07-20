@extends('layouts.full')
@section('content')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan - Mukti Plantation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --mukti-green: #1a5d1a; }
        body { background-color: #f4f7f4; padding-top: 50px; font-family: 'Segoe UI', sans-serif; }
        .card-detail { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .label-detail { color: #888; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px; font-weight: bold; }
        .value-detail { font-weight: 600; color: #333; margin-bottom: 20px; font-size: 1.05rem; }
        .bg-mukti { background-color: var(--mukti-green); color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card card-detail">
                    <div class="card-header bg-mukti py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>RINCIAN SURAT TUGAS</h5>
                        <span class="badge bg-white text-dark">ID: #{{ $izin->id }}</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 border-end">
                                <div class="label-detail">Nama Karyawan</div>
                                <div class="value-detail">{{ $izin->user->name ?? 'N/A' }}</div>

                                <div class="label-detail">Jabatan & Departemen</div>
                                <div class="value-detail">{{ $izin->jabatan }} / {{ $izin->departmen }}</div>

                                <div class="label-detail">Tujuan Kota</div>
                                <div class="value-detail text-success"><i class="bi bi-geo-alt-fill me-1"></i>{{ $izin->tujuan_kota }}</div>
                            </div>
                            <div class="col-md-6 ps-md-4">
                                <div class="label-detail">Tanggal & Jam Berangkat</div>
                                <div class="value-detail"><i class="bi bi-calendar-check me-1"></i>{{ \Carbon\Carbon::parse($izin->periode_tugas)->format('d F Y') }} ({{ $izin->jam }})</div>

                                <div class="label-detail">Transportasi & Penginapan</div>
                                <div class="value-detail">{{ $izin->transportasi }} / {{ $izin->penginapan }}</div>

                                <div class="label-detail">Uang Muka Kerja</div>
                                <div class="value-detail text-primary">Rp {{ number_format($izin->uang_muka, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-12 mt-3 pt-3 border-top">
                                <div class="label-detail">Tugas Lengkap yang Dilaksanakan</div>
                                <div class="p-3 bg-light rounded border mt-2">
                                    {{ $izin->tugas_detail }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white py-3 border-0 shadow-none">
                        <a href="{{ route('admin.izin') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
