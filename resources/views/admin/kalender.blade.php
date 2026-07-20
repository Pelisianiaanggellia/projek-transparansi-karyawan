<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manajemen Kalender PT MAS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0; padding: 0; min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), url("{{ asset('images/bg4.jpg') }}");
            background-size: cover; background-position: center; background-attachment: fixed;
        }

        /* Navbar & Global Style dari Dashboard */
        .navbar { background: #ffffff; border-bottom: 2px solid #28a745; }
        .admin-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .btn-mas { background: #28a745; color: white; border-radius: 8px; font-weight: 600; transition: all 0.3s; border: none; }
        .btn-mas:hover { background: #218838; color: white; transform: translateY(-2px); }
        .table thead { background-color: #f8f9fa; color: #28a745; }
        .badge-holiday { background-color: #dc3545; }
        .badge-event { background-color: #007bff; }
    </style>
</head>

<body>
   <nav class="navbar navbar-expand-lg sticky-top mb-4 py-2">
    <div class="container-fluid px-md-5">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" width="40" height="40" class="me-2">
            <span class="fw-bold text-success">MUKTI PLANTATION - ADMIN</span>
        </a>

        <div class="ms-auto">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-success btn-sm px-4">Ke Dashboard Admin</a>
        </div>
    </div>
</nav>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card admin-card p-4">
                    <h5 class="fw-bold text-success mb-4">Tambah Agenda Baru</h5>
                    <form action="{{ route('admin.events.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nama Agenda/Libur</label>
                            <input type="text" name="title" class="form-control border-success-subtle" placeholder="Contoh: Libur Idul Adha" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Tanggal</label>
                            <input type="date" name="start_date" class="form-control border-success-subtle" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">Kategori</label>
                            <select name="category" class="form-select border-success-subtle" required>
                                <option value="holiday">Hari Libur (Merah)</option>
                                <option value="event">Kegiatan Kantor</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-mas w-100 py-2">Simpan Ke Kalender</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card admin-card p-4">
                    <h5 class="fw-bold text-success mb-4">Daftar Agenda & Hari Libur</h5>

                    @if(session('success'))
                        <div class="alert alert-success border-0 small py-2">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th class="small fw-bold">TANGGAL</th>
                                    <th class="small fw-bold">AGENDA</th>
                                    <th class="small fw-bold text-center">KATEGORI</th>
                                    <th class="small fw-bold text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($events as $event)
                                <tr>
                                    <td class="fw-bold">{{ \Carbon\Carbon::parse($event->start_date)->format('d M Y') }}</td>
                                    <td>{{ $event->title }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $event->category == 'holiday' ? 'badge-holiday' : 'badge-event' }}">
                                            {{ $event->category == 'holiday' ? 'Libur' : 'Event' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Hapus agenda ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4 small">Belum ada agenda yang terdaftar.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
