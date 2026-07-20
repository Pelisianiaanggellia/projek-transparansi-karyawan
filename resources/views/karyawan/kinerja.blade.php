<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kinerja Semester - {{ $user->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; color: #333; }
        .card-main { border-radius: 25px; border: none; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05); background: #fff; overflow: hidden; }
        .header-gradient { background: linear-gradient(135deg, #198754 0%, #146c43 100%); color: white; padding: 40px 30px; }
        .stat-card { background: #f8f9fa; border-radius: 20px; padding: 20px; border-left: 6px solid #198754; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .badge-ontime { background-color: #d1e7dd; color: #0f5132; font-size: 11px; font-weight: bold; }
        .badge-late { background-color: #fff3cd; color: #664d03; font-size: 11px; font-weight: bold; }
        .ai-glow { background: #fdfdfd; border-radius: 20px; border: 1px solid rgba(25, 135, 84, 0.2); box-shadow: 0 0 20px rgba(25, 135, 84, 0.05); }

        .promo-banner {
            background: linear-gradient(90deg, #ffc107, #ff9800);
            border-radius: 20px;
            color: #000;
            animation: pulse-gold 2s infinite;
        }
        @keyframes pulse-gold {
            0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(255, 193, 7, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="container py-5">
        @if($v >= 85 && $totalPelanggaran <= 3)
        <div class="promo-banner p-4 mb-4 d-flex align-items-center justify-content-between shadow-sm">
            <div class="d-flex align-items-center">
                <div class="display-6 me-3">🏆</div>
                <div>
                    <h5 class="fw-bold mb-0">Selamat! Anda Direkomendasikan Promosi Jabatan</h5>
                    <p class="mb-0 small opacity-75">Skor kinerja akumulatif Anda ({{ number_format($v, 1) }}%) melampaui target evaluasi perusahaan.</p>
                </div>
            </div>
            <div class="text-end">
                <span class="d-block small fw-bold uppercase">Estimasi Bonus Semesteran</span>
                <h3 class="fw-black mb-0">Rp {{ number_format($bonus, 0, ',', '.') }}</h3>
            </div>
        </div>
        @elseif($bonus > 0)
        <div class="bg-success text-white p-3 mb-4 rounded-4 shadow-sm d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="bi bi-cash-stack fs-3 me-3"></i>
                <div>
                    <p class="mb-0 small">Bonus Rekomendasi Kinerja</p>
                    <h6 class="mb-0 fw-bold">Layak Menerima Insentif Hasil Evaluasi Berkala</h6>
                </div>
            </div>
            <h4 class="mb-0 fw-bold">Rp {{ number_format($bonus, 0, ',', '.') }}</h4>
        </div>
        @endif

        <div class="card card-main">
            <div class="header-gradient d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="fw-black mb-1">{{ $user->name }}</h1>
                    <p class="mb-0 opacity-75"><i class="bi bi-person-badge me-2"></i>ID: #{{ $user->id }} • Periode: Evaluasi Semester I (Jan - Jun 2026)</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-white text-success px-4 py-2 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-robot me-2"></i> MUKTI AI VERIFIED
                    </span>
                </div>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="row g-5">
                    <div class="col-lg-4">
                        <div class="text-center mb-4">
                            <h6 class="fw-bold text-uppercase tracking-widest text-muted small mb-4">Radar Kompetensi SAW</h6>
                            <canvas id="performanceChart"></canvas>
                        </div>

                        <div class="stat-card mb-3">
                            <p class="small text-muted mb-1 uppercase fw-bold">Total Jam Kerja (Akumulasi)</p>
                            <h3 class="fw-bold mb-0 text-success">{{ $kehadiran }} <small class="fs-6 text-muted">%</small></h3>
                        </div>

                        <div class="stat-card mb-3" style="border-left-color: #0d6efd;">
                            <p class="small text-muted mb-1 uppercase fw-bold">Skor Akhir SAW</p>
                            <h3 class="fw-bold mb-0 text-primary">{{ number_format($v, 1) }}%</h3>
                        </div>

                        <div class="stat-card mb-3" style="border-left-color: {{ $totalPelanggaran > 3 ? '#dc3545' : '#6c757d' }};">
                            <p class="small text-muted mb-1 uppercase fw-bold">Pelanggaran Absensi</p>
                            <h3 class="fw-bold mb-0 {{ $totalPelanggaran > 3 ? 'text-danger' : '' }}">{{ $totalPelanggaran }} <small class="fs-6 text-muted">Hari</small></h3>
                        </div>

                        <div class="stat-card" style="border-left-color: #ff9800; background-color: #fffaf0;">
                            <p class="small text-muted mb-1 uppercase fw-bold">Status Kontrak Kerja</p>
                            @if(isset($kontrakAktif) && $kontrakAktif)
                                <h4 class="fw-bold mb-1 text-dark uppercase">{{ $kontrakAktif->jenis_kontrak }}</h4>
                                <span class="text-muted d-block" style="font-size: 11px;">Berlaku s/d: <strong class="text-danger">{{ $kontrakAktif->tanggal_selesai ? \Carbon\Carbon::parse($kontrakAktif->tanggal_selesai)->format('d M Y') : 'Karyawan Tetap' }}</strong></span>
                            @else
                                <h4 class="fw-bold mb-1 text-warning uppercase">Belum Terdaftar</h4>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold m-0"><i class="bi bi-calendar-check me-2 text-success"></i>Log Absensi Terakhir</h5>
                        </div>

                        <div class="table-responsive mb-5">
                            <table class="table table-hover align-middle">
                                <thead class="table-light"><tr class="small uppercase text-muted"><th>Tanggal</th><th>Jam Masuk</th><th class="text-center">Status</th></tr></thead>
                                <tbody>
                                    @forelse(\App\Models\Absensi::where('user_id', $user->id)->orderBy('tanggal', 'desc')->take(5)->get() as $absen)
                                        <tr>
                                            <td class="fw-bold text-secondary">{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d F Y') }}</td>
                                            <td>{{ $absen->jam_masuk ?? '--:--' }}</td>
                                            <td class="text-center"><span class="badge {{ in_array(strtolower($absen->status), ['hadir', 'tepat waktu']) ? 'badge-ontime' : 'badge-late' }} rounded-pill px-3">{{ strtoupper($absen->status) }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data absensi.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('kinerja.cetakPdf') }}" class="btn btn-outline-dark px-5 py-2 fw-bold rounded-pill text-uppercase">
                <i class="bi bi-file-earmark-pdf me-2"></i> Download Laporan PDF
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('performanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'radar',
            data: {
               labels: ['Kehadiran', 'Disiplin', 'Skor Akhir', 'Target', 'Nilai Maksimal'],
                datasets: [{
                  data: [
    {{ $kehadiran }},
    {{ $disiplin }},
    {{ $v }},
    100,
    100
],
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    borderColor: '#198754',
                    borderWidth: 3
                }]
            },
            options: { scales: { r: { suggestMin: 0, suggestMax: 100 } } }
        });
    </script>
</body>
</html>
