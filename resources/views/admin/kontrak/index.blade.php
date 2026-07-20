<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Kontrak Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">

        <div class="mb-3">
            <a href="/admin/dashboard" class="btn btn-sm btn-outline-secondary fw-bold px-3 py-2">
                <i class="bi bi-arrow-left-circle-fill me-2"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-file-earmark-text-fill text-primary me-2"></i> Kelola Kontrak Kerja Karyawan</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-circle me-2"></i>Tambah Kontrak</button>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Nama Karyawan</th>
                                <th>Status Karyawan</th>
                                <th>Jenis Kontrak</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dataKaryawan as $item)
                            <tr>
                                <td class="fw-bold">{{ $item['user']->name }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $item['user']->status_karyawan ?? 'Belum Ada' }}
                                    </span>
                                </td>
                                <td>
                                    {{ ucwords(str_replace('_', ' ', $item['kontrak']->kontrak_karyawan ?? $item['kontrak']->jenis_kontrak ?? '-')) }}
                                </td>
                                <td>{{ $item['kontrak']->tanggal_mulai ?? '-' }}</td>
                                <td>{{ $item['kontrak']->tanggal_selesai ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ isset($item['kontrak']->status) && $item['kontrak']->status == 'aktif' ? 'bg-success' : 'bg-danger' }}">
                                        {{ strtoupper($item['kontrak']->status ?? 'TIDAK AKTIF') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item['user']->id }}">
                                            <i class="bi bi-pencil-square"></i> Ubah
                                        </button>
                                        @if(isset($item['kontrak']->id) && $item['kontrak']->id != 0)
                                            <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $item['kontrak']->id }}">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Edit (Dipindahkan ke dalam forelse) --}}
                            <div class="modal fade" id="modalEdit{{ $item['user']->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kontrak.update', $item['kontrak']->id ?? 0) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Kontrak: {{ $item['user']->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Jenis Kontrak</label>
                                                    <select name="jenis_kontrak" class="form-select" required>
                                                        <option value="training" {{ ($item['kontrak']->jenis_kontrak ?? '') == 'training' ? 'selected' : '' }}>Masa Training</option>
                                                        <option value="1_tahun" {{ ($item['kontrak']->jenis_kontrak ?? '') == '1_tahun' ? 'selected' : '' }}>Kontrak Kerja 1 Tahun</option>
                                                        <option value="karyawan_tetap" {{ ($item['kontrak']->jenis_kontrak ?? '') == 'karyawan_tetap' ? 'selected' : '' }}>Karyawan Tetap</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal Mulai</label>
                                                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ $item['kontrak']->tanggal_mulai ?? '' }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal Selesai</label>
                                                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ $item['kontrak']->tanggal_selesai ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal Hapus (Dipindahkan ke dalam forelse) --}}
                            @if(isset($item['kontrak']->id) && $item['kontrak']->id != 0)
                            <div class="modal fade" id="modalHapus{{ $item['kontrak']->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kontrak.destroy', $item['kontrak']->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Apakah Anda yakin ingin menghapus data kontrak untuk <strong>{{ $item['user']->name }}</strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @empty
                            <tr>
                                <td colspan="7" class="text-center p-4">Belum ada data kontrak kerja.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah (Tetap di luar loop) --}}
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Ubah action menjadi satu route saja yang menangani penambahan -->
<form action="{{ route('admin.kontrak.perpanjang') }}" method="POST">
    @csrf
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Pilih Karyawan</label>
            <select name="user_id" class="form-select" required>
                <option value="">-- Pilih Karyawan --</option>
                @foreach($dataKaryawan as $item)
                    <option value="{{ $item['user']->id }}">{{ $item['user']->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Kontrak</label>
            <select name="tipe_baru" class="form-select" required>
                <option value="training">Masa Training</option>
                <option value="1_tahun">Kontrak Kerja 1 Tahun</option>
                <option value="karyawan_tetap">Karyawan Tetap</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Aktifkan</button>
    </div>
</form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>