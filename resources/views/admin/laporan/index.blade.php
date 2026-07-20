@extends('layouts.full')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="mb-4">
        <!-- Tombol Kembali -->
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">
            &larr; Kembali ke Dashboard
        </a>

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-dark">Laporan Data Karyawan</h2>
                <p class="text-muted mb-0">Kelola dan unduh laporan bulanan perusahaan</p>
            </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4 rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('admin.laporan') }}" method="GET" class="row align-items-end g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-secondary">Pilih Bulan & Tahun</label>
                    <input type="month" name="bulan" class="form-control form-control-lg border-2" value="{{ request('bulan', date('Y-m')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-secondary">Kategori Laporan</label>
                    <select name="kategori" class="form-select form-select-lg border-2">
                        <option value="absensi" {{ request('kategori') == 'absensi' ? 'selected' : '' }}>Absensi</option>
                        <option value="kinerja" {{ request('kategori') == 'kinerja' ? 'selected' : '' }}>Penilaian Kinerja</option>
                        <option value="izin" {{ request('kategori') == 'izin' ? 'selected' : '' }}>Manajemen Izin</option>
                        <option value="gaji" {{ request('kategori') == 'gaji' ? 'selected' : '' }}>Gaji</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm">
                        <i class="fas fa-filter me-2"></i> Filter Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-3">
    <button type="button" onclick="downloadReport('pdf')" class="btn btn-danger">
        <i class="fas fa-file-pdf me-2"></i> Download PDF
    </button>

    <button type="button" onclick="downloadReport('excel')" class="btn btn-success">
        <i class="fas fa-file-excel me-2"></i> Download Excel
    </button>
</div>

<script>
function downloadReport(type) {
    // Ambil elemen input
    const bulanInput = document.querySelector('input[name="bulan"]');
    const kategoriSelect = document.querySelector('select[name="kategori"]');
    
    // Ambil nilai
    const bulan = bulanInput ? bulanInput.value : '';
    const kategori = kategoriSelect ? kategoriSelect.value : 'absensi';
    
    // Validasi sederhana
    if (!bulan) {
        alert('Silakan pilih bulan terlebih dahulu!');
        return;
    }
    
    // Tentukan route
    let url = (type === 'pdf') 
        ? "{{ route('admin.laporan.exportAllPdf') }}" 
        : "{{ route('admin.laporan.exportExcel') }}";
    
    // Redirect dengan parameter
    window.location.href = `${url}?bulan=${bulan}&kategori=${kategori}`;
}
</script>

    <!-- Tabel Preview -->
    <div class="card border-0 shadow-sm rounded-3 mt-3">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
            <h5 class="mb-0 text-success fw-bold">Hasil Data: {{ ucfirst($kategori) }}</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border-light" id="tabelLaporan">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">Nama Karyawan</th>
                            <th class="py-3">Jabatan</th>
                            @if($kategori == 'absensi')
                                <th>Tanggal</th><th>Status</th>
                            @elseif($kategori == 'izin')
                                <th>Tujuan</th><th>Tgl Tugas</th><th>Status</th>
                            @elseif($kategori == 'kinerja')
                                <th>Skor</th><th>Catatan</th>
                            @elseif($kategori == 'gaji')
                                <th>Total Gaji</th><th>Periode</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr class="border-light">
                            <td class="fw-bold text-secondary">{{ $loop->iteration }}</td>
                            <td class="fw-medium text-dark">{{ $kategori == 'gaji' ? $item->name : ($item->user->name ?? 'N/A') }}</td>
                            <td>{{ $kategori == 'gaji' ? $item->jabatan : ($item->user->jabatan ?? '-') }}</td>

                            @if($kategori == 'absensi')
                                <td>{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') : '-' }}</td>
                                <td>{{ $item->status ?? '-' }}</td>
                            @elseif($kategori == 'izin')
                                <td>{{ $item->tujuan_kota ?? '-' }}</td>
                                <td>{{ $item->periode_tugas ? $item->periode_tugas->format('d-m-Y') : '-' }}</td>
                                <td>{{ $item->status_approval ?? '-' }}</td>
                            @elseif($kategori == 'kinerja')
                                <td>{{ $item->skor_akhir ?? '0' }}</td>
                                <td>{{ $item->rekomendasi ?? '-' }}</td>
                            @elseif($kategori == 'gaji')
                                @php
                                    $daftarLibur = ['2026-01-01', '2026-02-17', '2026-03-31', '2026-04-10', '2026-05-01', '2026-05-14', '2026-05-24', '2026-06-01', '2026-07-31', '2026-08-17', '2026-12-25'];
                                    $totalHadir = optional($item->absensis)->filter(function($absen) use ($daftarLibur) {
                                        $tgl = date('Y-m-d', strtotime($absen->tanggal));
                                        $isMinggu = (date('w', strtotime($tgl)) == 0);
                                        $isLibur = in_array($tgl, $daftarLibur);
                                        return strtolower(trim($absen->status)) == 'hadir' && !$isMinggu && !$isLibur;
                                    })->count() ?? 0;
                                    $gaji = $totalHadir * $item->gajiPerHari;
                                @endphp
                                <td class="fw-bold text-success">
                                    Rp {{ number_format($gaji, 0, ',', '.') }}
                                    <small class="text-muted d-block">({{ $totalHadir }} hari kerja)</small>
                                </td>
                                <td>{{ date('F Y', strtotime(request('bulan', date('Y-m')))) }}</td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Data tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tabelLaporan').DataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Indonesian.json" }
        });
    });
</script>
@endsection
