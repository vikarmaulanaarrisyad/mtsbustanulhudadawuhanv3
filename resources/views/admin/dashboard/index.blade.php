@extends($layout)

@section('title', 'Dashboard Admin')

@include('includes.datatable')

@section('content')
    @php
        $teacherRate = $teachersCount > 0 ? min(100, round(($teacherAttendanceCount / $teachersCount) * 100)) : 0;
        $studentRate = $studentsCount > 0 ? min(100, round(($studentAttendanceCount / $studentsCount) * 100)) : 0;
    @endphp

    {{-- 1. EXECUTIVE HERO BANNER --}}
    <div class="adm-hero-banner">
        <div class="adm-hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 8px;">
                        <span class="adm-hero-pill">
                            <i class="fas fa-calendar-check"></i>
                            TP {{ $academicYear->academic_year ?? '-' }}
                        </span>
                        <span class="adm-hero-pill" style="color: #ffffff;">
                            <i class="fas fa-layer-group text-warning"></i>
                            Semester {{ $academicYear->semester->semester_name ?? '-' }}
                        </span>
                    </div>

                    <h2 class="font-weight-bold text-white mb-2" style="font-size: clamp(1.4rem, 2.5vw, 1.95rem);">
                        Selamat Datang, {{ auth()->user()->name }}
                    </h2>
                    <p class="mb-0" style="color: rgba(255,255,255,0.82); max-width: 640px; font-size: 0.94rem;">
                        Pusat kendali operasional madrasah. Pantau tren kehadiran, data ribuan siswa, dan pendaftaran PPDB secara real-time dengan pemrosesan server-side yang ringan.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-right">
                    <div class="d-flex flex-wrap justify-content-lg-end" style="gap: 8px;">
                        <a href="{{ route('students.index') }}" class="adm-hero-action is-gold">
                            <i class="fas fa-user-graduate"></i> Kelola Siswa
                        </a>
                        <a href="{{ route('student-attendances.index') }}" class="adm-hero-action is-glass">
                            <i class="fas fa-clipboard-check"></i> Presensi
                        </a>
                        <a href="{{ route('posts.index') }}" class="adm-hero-action is-glass">
                            <i class="fas fa-newspaper"></i> Berita
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. KPI OVERVIEW CARDS --}}
    <div class="row mb-2">
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top">
                    <div>
                        <div class="adm-kpi-label">Siswa Aktif</div>
                        <div class="adm-kpi-value">{{ number_format($studentsCount) }}</div>
                    </div>
                    <div class="adm-kpi-icon tone-emerald">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                </div>
                <div class="adm-kpi-footer">
                    <span class="text-muted">Peserta didik terdaftar</span>
                    <a href="{{ route('students.index') }}" class="adm-kpi-link">Kelola <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top">
                    <div>
                        <div class="adm-kpi-label">Guru &amp; Staf</div>
                        <div class="adm-kpi-value">{{ number_format($teachersCount) }}</div>
                    </div>
                    <div class="adm-kpi-icon tone-gold">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                </div>
                <div class="adm-kpi-footer">
                    <span class="text-muted">Pendidik &amp; tendik</span>
                    <a href="{{ route('teachers.index') }}" class="adm-kpi-link">Kelola <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top">
                    <div>
                        <div class="adm-kpi-label">Rombel Kelas</div>
                        <div class="adm-kpi-value">{{ number_format($classesCount) }}</div>
                    </div>
                    <div class="adm-kpi-icon tone-blue">
                        <i class="fas fa-school"></i>
                    </div>
                </div>
                <div class="adm-kpi-footer">
                    <span class="text-muted">Kelompok belajar aktif</span>
                    <a href="{{ route('class-groups.index') }}" class="adm-kpi-link">Kelola <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top">
                    <div>
                        <div class="adm-kpi-label">Mata Pelajaran</div>
                        <div class="adm-kpi-value">{{ number_format($subjectsCount) }}</div>
                    </div>
                    <div class="adm-kpi-icon tone-violet">
                        <i class="fas fa-book-open"></i>
                    </div>
                </div>
                <div class="adm-kpi-footer">
                    <span class="text-muted">Kurikulum madrasah</span>
                    <a href="{{ route('subjects.index') }}" class="adm-kpi-link">Kelola <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. ANALYTICS CHART + DAILY SUMMARY --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="adm-panel">
                <div class="adm-panel-header">
                    <h5 class="adm-panel-title">
                        <i class="fas fa-chart-area"></i> Tren Kehadiran 7 Hari Terakhir
                    </h5>
                    <span class="badge px-3 py-1" style="background: var(--adm-soft); color: var(--adm-primary); font-weight: 700;">
                        Real-Time Database
                    </span>
                </div>
                <div class="p-4">
                    <div style="height: 290px;">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            {{-- Daily Attendance Rates --}}
            <div class="adm-panel">
                <div class="adm-panel-header">
                    <h5 class="adm-panel-title">
                        <i class="fas fa-user-check"></i> Presensi Hari Ini
                    </h5>
                    <small class="text-muted font-weight-bold">{{ \Carbon\Carbon::parse($today)->format('d M Y') }}</small>
                </div>
                <div class="p-3">
                    <div class="adm-progress-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-dark small">Kehadiran Siswa</span>
                            <span class="font-weight-bold" style="color: var(--adm-primary); font-size: 0.9rem;">
                                {{ number_format($studentAttendanceCount) }} / {{ number_format($studentsCount) }} ({{ $studentRate }}%)
                            </span>
                        </div>
                        <div class="adm-progress-bar-track">
                            <div class="adm-progress-bar-fill" style="width: {{ $studentRate }}%; background: linear-gradient(90deg, #0b6e5e, #14b8a6);"></div>
                        </div>
                        <small class="text-muted">Tercatat melalui sistem presensi harian &amp; QR</small>
                    </div>

                    <div class="adm-progress-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-dark small">Kehadiran Guru &amp; Staf</span>
                            <span class="font-weight-bold" style="color: var(--adm-gold); font-size: 0.9rem;">
                                {{ number_format($teacherAttendanceCount) }} / {{ number_format($teachersCount) }} ({{ $teacherRate }}%)
                            </span>
                        </div>
                        <div class="adm-progress-bar-track">
                            <div class="adm-progress-bar-fill" style="width: {{ $teacherRate }}%; background: linear-gradient(90deg, #d97706, #f59e0b);"></div>
                        </div>
                        <small class="text-muted">Rekap harian pendidik &amp; tenaga kependidikan</small>
                    </div>
                </div>
            </div>

            {{-- Compact Operational Summary --}}
            <div class="adm-panel">
                <div class="adm-panel-header">
                    <h5 class="adm-panel-title">
                        <i class="fas fa-info-circle"></i> Ringkasan Portal &amp; PPDB
                    </h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                        <span class="small text-muted"><i class="fas fa-user-plus mr-2 text-success"></i> Total Pendaftar PPDB</span>
                        <span class="badge badge-pill px-3 py-1" style="background: var(--adm-soft); color: var(--adm-primary); font-weight: 700;">
                            {{ number_format($ppdbCount) }} Siswa
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                        <span class="small text-muted"><i class="fas fa-hourglass-half mr-2 text-warning"></i> PPDB Menunggu Verifikasi</span>
                        <span class="badge badge-pill px-3 py-1" style="background: var(--adm-gold-soft); color: #92400e; font-weight: 700;">
                            {{ number_format($ppdbPendingCount) }}
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                        <span class="small text-muted"><i class="fas fa-newspaper mr-2 text-info"></i> Berita &amp; Artikel</span>
                        <span class="font-weight-bold text-dark small">{{ number_format($postsCount) }} Post</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                        <span class="small text-muted"><i class="far fa-calendar-alt mr-2 text-primary"></i> Halaman &amp; Agenda</span>
                        <span class="font-weight-bold text-dark small">{{ number_format($pageCount) }} Hal &bull; {{ number_format($agendaCount) }} Agenda</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- 4. HIGH-PERFORMANCE SERVER-SIDE DATATABLES HUB --}}
    <div class="adm-panel">
        <div class="adm-panel-header">
            <div>
                <h5 class="adm-panel-title">
                    <i class="fas fa-database"></i> Pusat Data Operasional (Server-Side)
                </h5>
                <small class="text-muted">Dirancang dengan paginasi SQL server-side agar tetap cepat untuk ribuan hingga puluhan ribu data.</small>
            </div>

            <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                <div class="adm-dt-tabs" role="tablist">
                    <button type="button" class="adm-dt-tab is-active" data-tab="attendances">
                        <i class="fas fa-clipboard-list"></i> Presensi Siswa
                    </button>
                    <button type="button" class="adm-dt-tab" data-tab="students">
                        <i class="fas fa-user-graduate"></i> Data Siswa
                    </button>
                    <button type="button" class="adm-dt-tab" data-tab="ppdb">
                        <i class="fas fa-user-plus"></i> Pendaftar PPDB
                    </button>
                </div>
                <button type="button" id="refreshActiveTable" class="btn btn-sm btn-light border rounded-lg font-weight-bold" title="Muat Ulang Data">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>

        {{-- TAB 1: SERVER-SIDE PRESENSI SISWA --}}
        <div id="tabPanelAttendances" class="dt-tab-panel">
            <div class="adm-filter-strip">
                <div class="d-flex align-items-center" style="gap: 6px;">
                    <label for="filterAttDate" class="small font-weight-bold text-muted mb-0">Tanggal:</label>
                    <input type="date" id="filterAttDate" class="form-control form-control-sm" value="{{ $today }}">
                </div>
                <select id="filterAttClass" class="form-control form-control-sm" style="width: auto; min-width: 150px;">
                    <option value="">Semua Kelas</option>
                    @foreach ($classGroups as $cg)
                        <option value="{{ $cg->id }}">{{ $cg->kelas_lengkap ?? $cg->group_name }}</option>
                    @endforeach
                </select>
                <select id="filterAttStatus" class="form-control form-control-sm" style="width: auto; min-width: 140px;">
                    <option value="">Semua Status</option>
                    <option value="present">Hadir</option>
                    <option value="late">Terlambat</option>
                    <option value="permit">Izin</option>
                    <option value="sick">Sakit</option>
                    <option value="absent">Alpa</option>
                </select>
                <button type="button" id="btnAllAttDates" class="btn btn-sm btn-outline-secondary rounded-lg font-weight-bold">
                    Semua Tanggal
                </button>
                <a href="{{ route('student-attendances.index') }}" class="btn btn-sm btn-outline-success rounded-lg font-weight-bold ml-auto">
                    Buka Halaman Presensi <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-modern w-100 mb-0" id="dtAttendances">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Waktu &amp; Tanggal</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        {{-- TAB 2: SERVER-SIDE DATA SISWA --}}
        <div id="tabPanelStudents" class="dt-tab-panel" style="display: none;">
            <div class="adm-filter-strip">
                <select id="filterStuClass" class="form-control form-control-sm" style="width: auto; min-width: 150px;">
                    <option value="">Semua Kelas</option>
                    @foreach ($classGroups as $cg)
                        <option value="{{ $cg->id }}">{{ $cg->kelas_lengkap ?? $cg->group_name }}</option>
                    @endforeach
                </select>
                <select id="filterStuGender" class="form-control form-control-sm" style="width: auto; min-width: 140px;">
                    <option value="">Semua Gender</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
                <select id="filterStuActive" class="form-control form-control-sm" style="width: auto; min-width: 140px;">
                    <option value="1" selected>Siswa Aktif</option>
                    <option value="0">Non-Aktif / Alumni</option>
                    <option value="all">Semua Status</option>
                </select>
                <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-success rounded-lg font-weight-bold ml-auto">
                    Manajemen Siswa Lengkap <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-modern w-100 mb-0" id="dtStudents">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama &amp; Identitas</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        {{-- TAB 3: SERVER-SIDE PENDAFTAR PPDB --}}
        <div id="tabPanelPpdb" class="dt-tab-panel" style="display: none;">
            <div class="adm-filter-strip">
                <select id="filterPpdbStatus" class="form-control form-control-sm" style="width: auto; min-width: 180px;">
                    <option value="">Semua Status PPDB</option>
                    <option value="pending">Pending / Menunggu</option>
                    <option value="berkas_lengkap">Berkas Lengkap</option>
                    <option value="diterima">Diterima</option>
                    <option value="daftar_ulang">Daftar Ulang</option>
                    <option value="cadangan">Cadangan</option>
                    <option value="ditolak">Ditolak</option>
                </select>
                <a href="{{ route('front.ppdb_monitoring') }}" target="_blank" class="btn btn-sm btn-outline-success rounded-lg font-weight-bold ml-auto">
                    Lihat Monitoring Publik <i class="fas fa-external-link-alt ml-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-modern w-100 mb-0" id="dtPpdb">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>No. Pendaftaran</th>
                            <th>Calon Peserta Didik</th>
                            <th>Jalur</th>
                            <th class="text-center">Skor</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        $(function () {
            // 1. Chart.js 7-Day Attendance Trend
            const canvas = document.getElementById('attendanceChart');
            if (canvas && typeof Chart !== 'undefined') {
                const ctx = canvas.getContext('2d');

                const gradStudent = ctx.createLinearGradient(0, 0, 0, 290);
                gradStudent.addColorStop(0, 'rgba(11, 110, 94, 0.28)');
                gradStudent.addColorStop(1, 'rgba(11, 110, 94, 0.01)');

                const gradTeacher = ctx.createLinearGradient(0, 0, 0, 290);
                gradTeacher.addColorStop(0, 'rgba(245, 158, 11, 0.25)');
                gradTeacher.addColorStop(1, 'rgba(245, 158, 11, 0.01)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($attendanceTrend['labels']) !!},
                        datasets: [
                            {
                                label: 'Siswa Hadir',
                                data: {!! json_encode($attendanceTrend['students']) !!},
                                borderColor: '#0b6e5e',
                                backgroundColor: gradStudent,
                                borderWidth: 2.5,
                                pointBackgroundColor: '#ffffff',
                                pointBorderColor: '#0b6e5e',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                fill: true,
                                tension: 0.35
                            },
                            {
                                label: 'Guru & Staf Hadir',
                                data: {!! json_encode($attendanceTrend['teachers']) !!},
                                borderColor: '#f59e0b',
                                backgroundColor: gradTeacher,
                                borderWidth: 2.5,
                                pointBackgroundColor: '#ffffff',
                                pointBorderColor: '#f59e0b',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                fill: true,
                                tension: 0.35
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'end',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    font: { family: 'Plus Jakarta Sans', size: 12, weight: '600' },
                                    color: '#334155'
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                padding: 12,
                                cornerRadius: 10,
                                titleFont: { family: 'Plus Jakarta Sans', weight: '700' },
                                bodyFont: { family: 'Plus Jakarta Sans' }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: '#64748b', font: { size: 11, weight: '600' } }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, color: '#64748b', font: { size: 11 } },
                                grid: { borderDash: [4, 4], color: '#e2e8f0' }
                            }
                        }
                    }
                });
            }

            // 2. Shared Server-Side DataTables Indonesian Language & Performance Defaults
            const dtLang = {
                processing: '<i class="fas fa-spinner fa-spin mr-2"></i> Memuat data...',
                search: 'Cari:',
                searchPlaceholder: 'Ketik kata kunci...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data tersedia',
                infoFiltered: '(disaring dari _MAX_ total data)',
                zeroRecords: 'Tidak ada data yang cocok',
                paginate: { first: 'Awal', last: 'Akhir', next: '&raquo;', previous: '&laquo;' }
            };

            let activeTab = 'attendances';
            let dtAttendances = null;
            let dtStudents = null;
            let dtPpdb = null;

            function initAttendancesTable() {
                if (dtAttendances) return;
                dtAttendances = $('#dtAttendances').DataTable({
                    processing: true,
                    serverSide: true,
                    deferRender: true,
                    autoWidth: false,
                    searchDelay: 450,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    language: dtLang,
                    ajax: {
                        url: '{{ route('admin.dashboard.data.attendances') }}',
                        data: function (d) {
                            d.date = $('#filterAttDate').val();
                            d.class_group_id = $('#filterAttClass').val();
                            d.status = $('#filterAttStatus').val();
                        }
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'date', name: 'student_attendances.date' },
                        { data: 'student_name', name: 'student_name', orderable: false },
                        { data: 'kelas', name: 'kelas', orderable: false, searchable: false },
                        { data: 'status', name: 'student_attendances.status', className: 'text-center' }
                    ],
                    order: [[1, 'desc']]
                });
            }

            function initStudentsTable() {
                if (dtStudents) return;
                dtStudents = $('#dtStudents').DataTable({
                    processing: true,
                    serverSide: true,
                    deferRender: true,
                    autoWidth: false,
                    searchDelay: 450,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    language: dtLang,
                    ajax: {
                        url: '{{ route('admin.dashboard.data.students') }}',
                        data: function (d) {
                            d.class_group_id = $('#filterStuClass').val();
                            d.gender = $('#filterStuGender').val();
                            d.active_filter = $('#filterStuActive').val();
                        }
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'nama_lengkap', name: 'students.nama_lengkap' },
                        { data: 'kelas', name: 'kelas', orderable: false, searchable: false },
                        { data: 'jenis_kelamin', name: 'students.jenis_kelamin' },
                        { data: 'status_badge', name: 'status_badge', orderable: false, searchable: false },
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' }
                    ],
                    order: [[1, 'asc']]
                });
            }

            function initPpdbTable() {
                if (dtPpdb) return;
                dtPpdb = $('#dtPpdb').DataTable({
                    processing: true,
                    serverSide: true,
                    deferRender: true,
                    autoWidth: false,
                    searchDelay: 450,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    language: dtLang,
                    ajax: {
                        url: '{{ route('admin.dashboard.data.ppdb') }}',
                        data: function (d) {
                            d.status = $('#filterPpdbStatus').val();
                        }
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'registration_number', name: 'ppdb_registrants.registration_number' },
                        { data: 'nama_lengkap', name: 'ppdb_registrants.nama_lengkap' },
                        { data: 'jalur', name: 'jalur', orderable: false, searchable: false },
                        { data: 'selection_score', name: 'ppdb_registrants.selection_score', className: 'text-center' },
                        { data: 'status', name: 'ppdb_registrants.status', className: 'text-center' }
                    ],
                    order: [[1, 'desc']]
                });
            }

            // Load default active tab immediately
            initAttendancesTable();

            // Lazy-init tabs on click (avoids extra server load until needed)
            $('.adm-dt-tab').on('click', function () {
                const target = $(this).data('tab');
                activeTab = target;

                $('.adm-dt-tab').removeClass('is-active');
                $(this).addClass('is-active');

                $('.dt-tab-panel').hide();
                if (target === 'attendances') {
                    $('#tabPanelAttendances').show();
                    initAttendancesTable();
                    dtAttendances.columns.adjust();
                } else if (target === 'students') {
                    $('#tabPanelStudents').show();
                    initStudentsTable();
                    dtStudents.columns.adjust();
                } else if (target === 'ppdb') {
                    $('#tabPanelPpdb').show();
                    initPpdbTable();
                    dtPpdb.columns.adjust();
                }
            });

            // Filter listeners
            $('#filterAttDate, #filterAttClass, #filterAttStatus').on('change', function () {
                if (dtAttendances) dtAttendances.ajax.reload();
            });

            $('#btnAllAttDates').on('click', function () {
                $('#filterAttDate').val('');
                if (dtAttendances) dtAttendances.ajax.reload();
            });

            $('#filterStuClass, #filterStuGender, #filterStuActive').on('change', function () {
                if (dtStudents) dtStudents.ajax.reload();
            });

            $('#filterPpdbStatus').on('change', function () {
                if (dtPpdb) dtPpdb.ajax.reload();
            });

            $('#refreshActiveTable').on('click', function () {
                if (activeTab === 'attendances' && dtAttendances) dtAttendances.ajax.reload(null, false);
                if (activeTab === 'students' && dtStudents) dtStudents.ajax.reload(null, false);
                if (activeTab === 'ppdb' && dtPpdb) dtPpdb.ajax.reload(null, false);
            });
        });
    </script>
@endpush
