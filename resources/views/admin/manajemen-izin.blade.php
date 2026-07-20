<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manajemen Izin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --mukti-green: #1a5d1a;
            --mukti-dark: #0b2b0b;
        }
        body { background-color: #f4f7f4; font-family: 'Segoe UI', sans-serif; }
        .navbar-admin { background-color: var(--mukti-green); color: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card-table { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .table thead { background-color: var(--mukti-green); color: white; }
        .badge-status { padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 0.75rem; }
        .select-status { border-radius: 8px; font-size: 0.85rem; border: 1px solid #ddd; }
        .btn-action { border-radius: 8px; transition: 0.2s; min-width: 35px; }
        .btn-info { background-color: #0dcaf0; border: none; }
        .btn-info:hover { background-color: #0baccc; transform: translateY(-1px); }
    </style>
</head>
<body>

    <nav class="navbar navbar-admin mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1 text-white">
                <i class="bi bi-shield-lock me-2"></i>Admin Panel - Mukti Plantation
            </span>
            <a href="/admin/dashboard" class="btn btn-sm btn-light fw-bold shadow-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <h4 class="fw-bold text-dark mb-1 text-uppercase">Manajemen Surat Tugas</h4>
                        <p class="text-muted small mb-0">Verifikasi rincian tugas sebelum memberikan persetujuan.</p>
                    </div>
                    <span class="badge bg-dark px-3 py-2">{{ $semuaIzin->count() }} Total Data</span>
                </div>

                <div class="card card-table">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="text-nowrap">
                                    <tr>
                                        <th class="ps-4 py-3">KARYAWAN</th>
                                        <th class="py-3">TUGAS / TUJUAN</th>
                                        <th class="py-3">TANGGAL</th>
                                        <th class="py-3 text-center">LAMPIRAN</th>
                                        <th class="py-3 text-center">STATUS</th>
                                        <th class="py-3 text-center">AKSI ADMIN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($semuaIzin as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $item->user->name ?? 'User Tidak Dikenal' }}</div>
                                            <small class="text-muted">ID: #{{ $item->id }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-primary">{{ $item->tujuan_kota }}</div>
                                            <small class="text-muted d-block" style="max-width: 200px;">{{ Str::limit($item->tugas_detail, 45) }}</small>
                                        </td>
                                        <td class="text-nowrap">
                                            <i class="bi bi-calendar3 me-1 text-success"></i>
                                            {{ \Carbon\Carbon::parse($item->periode_tugas)->format('d M Y') }}
                                        </td>
                                        <td class="text-center">
                                            @if($item->lampiran)
                                                <a href="{{ asset('storage/' . $item->lampiran) }}" target="_blank" class="btn btn-sm btn-outline-secondary btn-action">
                                                    <i class="bi bi-file-earmark-text"></i>
                                                </a>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($item->status_approval == 'pending')
                                                <span class="badge bg-warning text-dark badge-status">PENDING</span>
                                            @elseif($item->status_approval == 'disetujui')
                                                <span class="badge bg-success badge-status">DISETUJUI</span>
                                            @else
                                                <span class="badge bg-danger badge-status">DITOLAK</span>
                                            @endif
                                        </td>
                                        <td class="text-center pe-4">
                                            <div class="d-flex justify-content-center gap-2">

                                                <a href="{{ route('admin.izin.show', $item->id) }}" class="btn btn-sm btn-info text-white btn-action" title="Lihat Rincian Lengkap">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <form action="{{ route('admin.izin.update', $item->id) }}" method="POST" class="d-flex gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status" class="form-select form-select-sm select-status w-auto">
                                                        <option value="pending" {{ $item->status_approval == 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="disetujui" {{ $item->status_approval == 'disetujui' ? 'selected' : '' }}>Setujui</option>
                                                        <option value="ditolak" {{ $item->status_approval == 'ditolak' ? 'selected' : '' }}>Tolak</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-dark btn-action" title="Simpan Perubahan">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.izin.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengajuan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-action" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-folder2-open display-4 text-muted"></i>
                                            <p class="mt-2 text-muted">Belum ada data pengajuan.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
