<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan - PT MAS</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />

    <style>
        body {
            margin: 0; padding: 0; min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: linear-gradient(rgba(0,0,0,.2), rgba(0,0,0,.2)), url("{{ asset('images/bg4.jpg') }}");
            background-size: cover; background-position: center; background-attachment: fixed;
        }
        .navbar { background:#fff; border-bottom:2px solid #28a745; }
        .profile-header { background:#fff; border-radius:15px; padding:20px; box-shadow:0 4px 6px rgba(0,0,0,.05); }
        .menu-card { transition:.2s; cursor:pointer; border:none!important; }
        .menu-card:hover { transform:translateY(-5px); box-shadow:0 8px 15px rgba(0,0,0,.1)!important; }
        .avatar {
            width:40px; height:40px; background:#28a745; color:#fff; border-radius:50%;
            display:flex; align-items:center; justify-content:center; font-weight:bold;
        }
        /* FULLCALENDAR */
        .fc-theme-standard .fc-scrollgrid { border:1px solid #888 !important; }
        .fc-daygrid-day-number { text-decoration:none!important; color:#000!important; font-weight:bold; }
        .fc-col-header-cell.fc-day-sun { background:#ff4d4d !important; }
        .fc-col-header-cell.fc-day-sun a { color:#fff !important; font-weight:bold; }
        .fc-day-sun { background:#ff4d4d !important; }
        .fc-day-sun .fc-daygrid-day-number { color:#fff !important; font-weight:bold; }
        @media (max-width:768px){ .brand-text { display:none; } }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg sticky-top mb-4 py-2">
        <div class="container-fluid px-3 px-md-5">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="40" class="me-2">
                <span class="fw-bold text-success brand-text">MUKTI PLANTATION</span>
            </a>
            <div class="dropdown">
                <div class="d-flex align-items-center" id="dropdownProfile" data-bs-toggle="dropdown" style="cursor: pointer;">
                    <div class="text-end me-2 d-none d-sm-block">
                        <div class="fw-bold small">{{ Auth::user()->name }}</div>
                        <div class="text-muted" style="font-size: 10px;">NIK: {{ Auth::user()->nik ?? 'N/A' }}</div>
                    </div>
                    <div class="avatar">{{ substr(Auth::user()->name, 0, 2) }}</div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">⚙️ Pengaturan Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">🚪 Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="profile-header mb-4 p-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="mb-1 fw-bold">Selamat Datang, {{ explode(' ', Auth::user()->name)[0] }}!</h4>
                    <p class="text-muted mb-0 small">Staff Operasional - Wilayah Sekucing Labai</p>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <h6 class="mb-2 fw-bold text-dark">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</h6>
                    <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-end">
                        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#calendarModal">📅 Kalender Kerja</button>
                        <a href="{{ route('kinerja.index') }}" class="btn btn-outline-success btn-sm">📈 Penilaian Kinerja</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 text-center">
            <div class="col-12 col-md-4"><a href="{{ route('absensi.riwayat') }}" class="text-decoration-none text-dark"><div class="card p-4 menu-card shadow-sm h-100"><div class="fs-1 mb-2">⏱️</div><h5 class="fw-bold">Absensi</h5><p class="text-muted small">Catatan kehadiran harian Anda.</p><div class="btn btn-outline-success w-100 mt-3">Lihat Absen</div></div></a></div>
            <div class="col-12 col-md-4"><a href="{{ route('izin.index') }}" class="text-decoration-none text-dark"><div class="card p-4 menu-card shadow-sm h-100"><div class="fs-1 mb-2">📝</div><h5 class="fw-bold">Pengajuan Izin</h5><p class="text-muted small">Kelola izin dan cuti kerja.</p><div class="btn btn-outline-warning w-100 mt-3">Buat Pengajuan</div></div></a></div>
            <div class="col-12 col-md-4"><a href="{{ route('aturan') }}" class="text-decoration-none text-dark"><div class="card p-4 menu-card shadow-sm h-100"><div class="fs-1 mb-2">🏢</div><h5 class="fw-bold">Aturan Perusahaan</h5><p class="text-muted small">Kebijakan operasional kebun.</p><div class="btn btn-outline-secondary w-100 mt-3">Lihat Aturan</div></div></a></div>
        </div>
    </div>

    <!-- Modal Kalender -->
    <div class="modal fade" id="calendarModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 bg-light">
                    <h5 class="modal-title fw-bold">📅 Kalender Kerja PT MAS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div id='calendar'></div>
                    <div class="mt-4 px-2">
                        <h6 class="fw-bold border-bottom pb-2">AGENDA LIBUR NASIONAL</h6>
                        <div id="agenda-list-container"><p class="text-muted small py-2">Memuat agenda...</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        const agendaContainer = document.getElementById('agenda-list-container');
        let holidayData = [];
        let calendar;

        fetch('{{ url("/get-events") }}')
            .then(res => { if (!res.ok) throw new Error('Gagal memuat data'); return res.json(); })
            .then(data => {
                holidayData = data.map(item => ({
                    title: item.title,
                    category: item.category ? item.category.toLowerCase() : '',
                    start_date: new Date(item.start_date).toISOString().split('T')[0]
                }));

                calendar = new FullCalendar.Calendar(calendarEl, {
                    locale: 'id',
                    initialView: 'dayGridMonth',
                    headerToolbar: { left: 'title', center: '', right: 'today prev,next' },
                    events: holidayData,
                    dayCellDidMount: function(info) {
                        const d = info.date;
                        const dateStr = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
                        const isHoliday = holidayData.some(item => item.start_date === dateStr && item.category === "holiday");
                        if (d.getDay() === 0 || isHoliday) {
                            info.el.style.backgroundColor = "#ff4d4d";
                            const num = info.el.querySelector(".fc-daygrid-day-number");
                            if(num) { num.style.color = "#fff"; num.style.fontWeight = "bold"; }
                        }
                    },
                    datesSet: (info) => tampilAgenda(info.view.currentStart)
                });

                document.getElementById('calendarModal').addEventListener('shown.bs.modal', () => {
                    calendar.render();
                    tampilAgenda(calendar.getDate());
                });
            })
            .catch(err => {
                console.error("Error:", err);
                agendaContainer.innerHTML = '<p class="text-danger text-center">Gagal memuat kalender.</p>';
            });

        function tampilAgenda(viewDate) {
            let bulan = viewDate.getMonth();
            let tahun = viewDate.getFullYear();
            let hasil = holidayData.filter(item => {
                let d = new Date(item.start_date);
                return d.getMonth() === bulan && d.getFullYear() === tahun && item.category === "holiday";
            });
            // Hapus duplikat
            let unique = [...new Map(hasil.map(item => [item.start_date, item])).values()];
            unique.sort((a, b) => new Date(a.start_date) - new Date(b.start_date));

            agendaContainer.innerHTML = unique.length === 0 ? '<p class="text-center text-muted py-3">Tidak ada agenda libur bulan ini.</p>' : "";
            unique.forEach(item => {
                let d = new Date(item.start_date);
                agendaContainer.innerHTML += `
                    <div class="d-flex align-items-center border-bottom py-2">
                        <div class="fw-bold text-danger" style="width:120px">${d.toLocaleDateString('id-ID', {day:'2-digit', month:'long'})}</div>
                        <div class="ms-3">${item.title}</div>
                    </div>`;
            });
        }
    });
    </script>
</body>
</html>
