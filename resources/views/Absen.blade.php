<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    #calendar {
        background: #fff;
        padding: 15px;
        border-radius: 15px;
    }

    /* EVENT CONTAINER */
    .fc-daygrid-event {
        border: none !important;
        border-radius: 8px !important;
        overflow: hidden !important;
        margin: 2px 2px !important;
        min-height: 45px !important; /* Dipertinggi sedikit agar muat format detik */
    }

    .fc-event-main {
        padding: 0 !important;
    }

    /* CUSTOM EVENT STYLE */
    .custom-event {
        width: 100%;
        height: 100%;
        padding: 4px 6px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-radius: 8px;
    }

    .event-status {
        font-size: 9px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .event-time {
        font-size: 8px; /* Dikecilkan sedikit agar format HH:MM:SS tidak terpotong */
        font-weight: 500;
        opacity: 0.9;
    }
</style>

<div class="container py-4" style="background-color:#f1f4f4; min-height:100vh;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Detail Kehadiran</h4>
            <small class="text-muted">
                Pantau jadwal dan riwayat absensi karyawan
            </small>
        </div>

        <a href="{{ url('/') }}"
           class="btn btn-light shadow-sm rounded-pill px-4">
            <i class="bi bi-house-door me-2"></i>Beranda
        </a>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-2">
                <div id="calendar"></div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">

                    <h6 class="fw-bold mb-4" id="ringkasan-title">
                        Ringkasan
                    </h6>

                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-success-subtle p-2 me-3">
                            <i class="bi bi-check-circle text-success"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Hadir</p>
                            <h6 class="fw-bold mb-0" id="total-hadir">
                                0 Hari
                            </h6>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-danger-subtle p-2 me-3">
                            <i class="bi bi-x-circle text-danger"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Alpa</p>
                            <h6 class="fw-bold mb-0" id="total-alpa">
                                0 Hari
                            </h6>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary-subtle p-2 me-3">
                            <i class="bi bi-envelope text-primary"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Izin/Sakit</p>
                            <h6 class="fw-bold mb-0" id="total-izin">
                                0 Hari
                            </h6>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    let calendarEl = document.getElementById('calendar');

    /* =========================
        DATA DARI DATABASE
    ========================== */
    let rawData = [
        @foreach($absensis as $absen)

        @php
            $status = strtolower(trim($absen->status));

            // SEKARANG MENGAMBIL 8 KARAKTER (HH:MM:SS) AGAR DETIKNYA IKUT TERHITUNG
            $jamMasuk = $absen->jam_masuk ? substr($absen->jam_masuk, 0, 8) : '--:--:--';
            $jamPulang = $absen->jam_pulang ? substr($absen->jam_pulang, 0, 8) : '--:--:--';

            $displayTitle = strtoupper($status);
            $bgColor = '#6c757d';
            $textColor = '#ffffff';

            if($status == 'hadir'){
                // LOGIKA DETIK: Jika masuk jam 07:00:01 ke atas, otomatis dihitung TERLAMBAT (Merah)
                if($jamMasuk !== '--:--:--' && $jamMasuk > '07:00:00') {
                    $displayTitle = 'TERLAMBAT';
                    $bgColor = '#dc3545'; // Kotak jadi MERAH
                    $textColor = '#ffffff';
                    $status = 'terlambat';
                } else {
                    $displayTitle = 'HADIR';
                    $bgColor = '#198754'; // Kotak tetap HIJAU
                    $textColor = '#ffffff';
                }
            }
            elseif($status == 'alpa'){
                $bgColor = '#dc3545';
                $textColor = '#ffffff';
            }
            elseif($status == 'izin' || $status == 'sakit'){
                $bgColor = '#0d6efd';
                $textColor = '#ffffff';
            }
        @endphp

        {
            title: '{{ $displayTitle }}',
            start: '{{ $absen->tanggal }}',
            backgroundColor: '{{ $bgColor }}',
            borderColor: '{{ $bgColor }}',
            textColor: '{{ $textColor }}',
            extendedProps: {
                status: '{{ $status }}',
                jamMasuk: '{{ $jamMasuk }}',
                jamPulang: '{{ $jamPulang }}'
            }
        },

        @endforeach
    ];

    /* ==================================================
       FILTER DATA: HANYA HARI MINGGU YANG DIABAIKAN
    ==================================================== */
    let filteredData = rawData.filter(function(ev) {
        let d = new Date(ev.start);
        return d.getDay() !== 0;
    });

    /* =========================
        FULLCALENDAR
    ========================== */
    let calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',
        locale: 'id',
        height: 'auto',
        displayEventTime: false,
        hiddenDays: [0],

        events: filteredData,

        /* ========================================================
            CUSTOM TAMPILAN EVENT (Format Jam Menjadi HH:MM:SS)
        ========================================================= */
        eventContent: function(info) {
            let statusText = info.event.title;
            let bgColor = info.event.backgroundColor;
            let textColor = info.event.textColor;

            let jamMasuk = info.event.extendedProps.jamMasuk;
            let jamPulang = info.event.extendedProps.jamPulang;

            return {
                html: `
                    <div class="custom-event" style="background: ${bgColor} !important; color: ${textColor} !important;">
                        <div class="event-status">${statusText}</div>
                        <div class="event-time">
                            <i class="bi bi-clock-fill" style="font-size: 7px;"></i> ${jamMasuk} - ${jamPulang}
                        </div>
                    </div>
                `
            };
        },

        /* =========================
            UPDATE SIDEBAR
        ========================== */
        datesSet: function(dateInfo){

            document.getElementById('ringkasan-title').innerHTML =
                'Ringkasan ' + calendar.view.title;

            let counts = {
                hadir: 0,
                alpa: 0,
                izin: 0
            };

            let currentMonth = dateInfo.view.currentStart.getMonth();
            let currentYear = dateInfo.view.currentStart.getFullYear();

            filteredData.forEach(function(ev){
                let d = new Date(ev.start);

                if ( d.getMonth() === currentMonth && d.getFullYear() === currentYear ) {
                    let s = ev.extendedProps.status;

                    if (s === 'hadir') {
                        counts.hadir++;
                    } else if (s === 'alpa') {
                        counts.alpa++;
                    } else if (s === 'izin' || s === 'sakit') {
                        counts.izin++;
                    }
                }
            });

            /* UPDATE DATA RINGKASAN */
            document.getElementById('total-hadir').innerText = counts.hadir + ' Hari';
            document.getElementById('total-alpa').innerText = counts.alpa + ' Hari';
            document.getElementById('total-izin').innerText = counts.izin + ' Hari';
        }
    });

    calendar.render();

});
</script>
