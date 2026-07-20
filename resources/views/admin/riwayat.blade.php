@extends('layouts.full')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    #calendar { background: #fff; padding: 15px; border-radius: 15px; }
    .fc-daygrid-event { border: none !important; border-radius: 6px !important; overflow: hidden !important; margin: 2px 0 !important; min-height: 24px !important; }
    .fc-event-main { padding: 0 !important; }
    .custom-event { width: 100%; height: 100%; padding: 3px 4px; display: flex; align-items: center; justify-content: center; font-size: 9px; font-weight: bold; text-transform: uppercase; border-radius: 5px; text-align: center; line-height: 1; }
    /* Header Minggu */
    .fc-col-header-cell.fc-day-sun{ background:#ff4d4d !important; }
    .fc-col-header-cell.fc-day-sun a{ color:#fff !important; font-weight:bold; }
    /* Angka tanggal Minggu */
    .fc-day-sun .fc-daygrid-day-number{ color:#fff !important; font-weight:bold; }
</style>

<div class="container py-4" style="background-color:#fff; min-height:100vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Transparansi Kehadiran Karyawan</h4>
            <small class="text-muted">Pantau data absensi anda setiap hari</small>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-light shadow-sm rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i>Kembali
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
                    <h6 class="fw-bold mb-4" id="ringkasan-title">Ringkasan</h6>
                    
                    @php
                        $stats = [
                            ['id' => 'total-hadir', 'label' => 'Hadir', 'color' => 'success', 'icon' => 'check-circle'],
                           
                            ['id' => 'total-sakit', 'label' => 'Sakit', 'color' => 'warning', 'icon' => 'thermometer-half'],
                            ['id' => 'total-mangkir', 'label' => 'Mangkir', 'color' => 'danger', 'icon' => 'x-circle'],
                            ['id' => 'total-cuti', 'label' => 'Cuti', 'color' => 'info', 'icon' => 'calendar-event'],
                        ];
                    @endphp

                    @foreach($stats as $stat)
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-{{ $stat['color'] }}-subtle p-2 me-3">
                            <i class="bi bi-{{ $stat['icon'] }} text-{{ $stat['color'] }}"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">{{ $stat['label'] }}</p>
                            <h6 class="fw-bold mb-0" id="{{ $stat['id'] }}">0 Hari</h6>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-danger">Detail Absensi</h6>
                    <div id="catatan-list">
                        <p class="text-muted small text-center">Klik pada event di kalender untuk melihat detail jam masuk/pulang.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
let daftarLibur = @json(\App\Services\HolidayService::getAllHolidays());

document.addEventListener('DOMContentLoaded', function () {
    let calendarEl = document.getElementById('calendar');
    let rawData = [
        @foreach($absensis as $absen)
            @php
                $isSunday = \Carbon\Carbon::parse($absen->tanggal)->dayOfWeek == 0;
                $isHoliday = \App\Services\HolidayService::isHoliday($absen->tanggal);
            @endphp

            @if(!$isSunday && !$isHoliday)
                @php
                    $status = strtolower(trim($absen->status));
                    $bgColor = '#6c757d';
                    $textColor = '#ffffff';
                    if($status == 'hadir'){ $bgColor = '#198754'; }
                  
                    elseif($status == 'sakit'){ $bgColor = '#ffc107'; $textColor = '#000000'; }
                    elseif($status == 'mangkir'){ $bgColor = '#dc3545'; }
                    elseif($status == 'cuti'){ $bgColor = '#0dcaf0'; $textColor = '#000000'; }
                @endphp
                {
                    title: '{{ strtoupper(str_replace("_"," ",$status)) }}',
                    start: '{{ $absen->tanggal }}',
                    backgroundColor: '{{ $bgColor }}',
                    borderColor: '{{ $bgColor }}',
                    textColor: '{{ $textColor }}',
                    extendedProps: {
                        status: '{{ $status }}',
                        jam_masuk: '{{ $absen->jam_masuk ?? "-" }}',
                        jam_pulang: '{{ $absen->jam_pulang ?? "-" }}'
                    }
                },
            @endif
        @endforeach
    ];

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        height: 'auto',
        events: rawData,
        dayCellDidMount: function(info){
            let d = info.date;
            let tgl = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
            let isSunday = d.getDay() === 0;
            let isHoliday = daftarLibur.includes(tgl);

            if(isSunday || isHoliday){
                info.el.style.backgroundColor = "#ff4d4d"; 
                let angka = info.el.querySelector(".fc-daygrid-day-number");
                if(angka){ angka.style.color = "#fff"; angka.style.fontWeight = "bold"; }
            }
        },
        eventClick: function(info) {
            let props = info.event.extendedProps;
            let tanggal = info.event.start.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            document.getElementById('catatan-list').innerHTML = `
                <div class="ps-3">
                    <p class="fw-bold mb-1">${tanggal}</p>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Jam Masuk</span>
                        <span class="fw-normal">${props.jam_masuk}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Jam Pulang</span>
                        <span class="fw-normal">${props.jam_pulang}</span>
                    </div>
                </div>
            `;
        },
        datesSet: function(dateInfo){
            document.getElementById('ringkasan-title').innerHTML = 'Ringkasan ' + calendar.view.title;
            let counts = { hadir: 0, sakit: 0, mangkir: 0, cuti: 0 };
            let currentMonth = dateInfo.view.currentStart.getMonth();
            let currentYear = dateInfo.view.currentStart.getFullYear();

            rawData.forEach(function(ev){
                let d = new Date(ev.start);
                if (d.getMonth() === currentMonth && d.getFullYear() === currentYear) {
                    if (counts.hasOwnProperty(ev.extendedProps.status)) counts[ev.extendedProps.status]++;
                }
            });

            for (let key in counts) {
                let el = document.getElementById('total-' + key);
                if (el) el.innerText = counts[key] + ' Hari';
            }
        }
    });
    calendar.render();
});
</script>
@endsection