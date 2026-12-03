@extends('layouts.app')

@section('title', 'E-Kinerja & PKG')

@section('breadcrumb')
    <li class="breadcrumb-item active">Penilaian Kinerja Guru (PKG)</li>
@endsection

@include('includes.datatable')
@include('includes.select2')

@push('css')
    <style>
        .pkg-rank-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 800;
        }
        .pkg-rank-badge.is-gold   { background: linear-gradient(135deg, #f59e0b, #d97706); color: #ffffff; box-shadow: 0 4px 12px rgba(217,119,6,0.3); }
        .pkg-rank-badge.is-silver { background: #e2e8f0; color: #334155; }
        .pkg-rank-badge.is-bronze { background: #fed7aa; color: #9a3412; }
        .pkg-rank-badge.is-default { background: #f1f5f9; color: #64748b; }

        .pkg-teacher-list {
            max-height: 360px;
            overflow-y: auto;
        }
        .pkg-teacher-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 18px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none !important;
            transition: background-color 0.2s ease;
        }
        .pkg-teacher-row:hover {
            background: #f8fafc;
        }
        .pkg-teacher-row:last-child {
            border-bottom: none;
        }
    </style>
@endpush

@section('content')
    {{-- 1. EXECUTIVE HERO BANNER --}}
    <div class="adm-hero-banner">
        <div class="adm-hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-3 mb-lg-0">
                    <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 8px;">
                        <span class="adm-hero-pill">
                            <i class="fas fa-award"></i> E-Kinerja &amp; PKG
                        </span>
                        <span class="adm-hero-pill" style="color: #ffffff;">
                            <i class="fas fa-calendar-alt text-warning"></i>
                            <span id="heroAyLabel">TA {{ $currentAY->academic_year ?? '-' }}</span>
                        </span>
                    </div>
                    <h2 class="font-weight-bold text-white mb-2" style="font-size: clamp(1.35rem, 2.4vw, 1.85rem);">
                        Penilaian Kinerja Guru (PKG)
                    </h2>
                    <p class="mb-0" style="color: rgba(255,255,255,0.82); max-width: 600px; font-size: 0.92rem;">
                        Pantau capaian kompetensi, peringkat kinerja, dan rekomendasi pengembangan keprofesian guru secara objektif dan terukur.
                    </p>
                </div>

                <div class="col-lg-5 text-lg-right">
                    <div class="d-flex flex-wrap justify-content-lg-end" style="gap: 8px;">
                        <a href="{{ route('performance.indicators.manage') }}" class="adm-hero-action is-gold">
                            <i class="fas fa-tasks"></i> Kelola Indikator
                        </a>
                        <a href="{{ route('performance.export-excel') }}" class="adm-hero-action is-glass">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                        <a href="{{ route('performance.export-pdf') }}" class="adm-hero-action is-glass">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. KPI SUMMARY CARDS --}}
    <div class="row mb-2">
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Total Guru</div>
                        <div class="adm-kpi-value" id="statTotalTeachers">{{ number_format($stats['total_teachers'] ?? 0) }}</div>
                        <small class="text-muted">Pendidik terdaftar</small>
                    </div>
                    <div class="adm-kpi-icon tone-emerald">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Sudah Dinilai</div>
                        <div class="adm-kpi-value" id="statAssessed">{{ number_format($stats['assessed_count'] ?? 0) }}</div>
                        <small class="text-muted"><span id="statCompletion">{{ $stats['completion_rate'] ?? 0 }}</span>% capaian evaluasi</small>
                    </div>
                    <div class="adm-kpi-icon tone-blue">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Rata-rata Skor</div>
                        <div class="adm-kpi-value"><span id="statAvgScore">{{ $stats['avg_score'] ?? 0 }}</span>%</div>
                        <small class="text-muted">Skor keseluruhan PKG</small>
                    </div>
                    <div class="adm-kpi-icon tone-gold">
                        <i class="fas fa-trophy"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Indikator PKG</div>
                        <div class="adm-kpi-value">{{ number_format($stats['total_indicators'] ?? 0) }}</div>
                        <a href="{{ route('performance.indicators.manage') }}" class="adm-kpi-link small mt-1">Atur Indikator <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="adm-kpi-icon tone-violet">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. MAIN CONTENT ROW --}}
    <div class="row">
        {{-- Left Column: Assessment Launcher & Quick Teacher Picker --}}
        <div class="col-xl-4 col-lg-5">
            <div class="adm-panel">
                <div class="adm-panel-header">
                    <h5 class="adm-panel-title">
                        <i class="fas fa-clipboard-check"></i> Mulai Penilaian Baru
                    </h5>
                </div>
                <div class="p-4">
                    <div class="form-group mb-3">
                        <label for="selectTeacher" class="small font-weight-bold text-dark">Pilih Guru yang Akan Dinilai</label>
                        <select id="selectTeacher" class="form-control select2" style="width: 100%;">
                            <option value="">-- Pilih Guru --</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }} {{ $teacher->nip ? '(' . $teacher->nip . ')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" id="btnGoToForm" class="btn btn-block text-white font-weight-bold py-2" style="background: var(--adm-primary); border-radius: 11px;">
                        <i class="fas fa-pen-alt mr-2"></i> Buka Form Penilaian
                    </button>
                </div>
            </div>

            <div class="adm-panel">
                <div class="adm-panel-header">
                    <h5 class="adm-panel-title">
                        <i class="fas fa-users"></i> Daftar Cepat Guru
                    </h5>
                    <span class="badge badge-light border">{{ $teachers->count() }}</span>
                </div>
                <div class="p-3 bg-light border-bottom">
                    <input type="text" id="quickTeacherSearch" class="form-control form-control-sm" style="border-radius: 9px;" placeholder="Filter cepat nama atau NIP guru...">
                </div>
                <div class="pkg-teacher-list" id="quickTeacherList">
                    @forelse ($teachers as $teacher)
                        <a href="{{ route('performance.create', ['teacher_id' => $teacher->id]) }}"
                           class="pkg-teacher-row"
                           data-search="{{ strtolower($teacher->name . ' ' . ($teacher->nip ?? '')) }}">
                            <div class="d-flex align-items-center" style="gap: 10px; min-width: 0;">
                                <span class="adm-avatar-chip">{{ strtoupper(substr($teacher->name, 0, 1)) }}</span>
                                <div style="min-width: 0;">
                                    <div class="font-weight-bold text-dark small text-truncate">{{ $teacher->name }}</div>
                                    <small class="text-muted d-block text-truncate">{{ $teacher->nip ?: 'NIP: -' }}</small>
                                </div>
                            </div>
                            <span class="badge badge-light border text-muted"><i class="fas fa-chevron-right"></i></span>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted small">Belum ada data guru terdaftar.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Server-Side Ranking DataTable --}}
        <div class="col-xl-8 col-lg-7">
            <div class="adm-panel">
                <div class="adm-panel-header">
                    <div>
                        <h5 class="adm-panel-title">
                            <i class="fas fa-trophy"></i> Peringkat Kinerja Guru (Server-Side)
                        </h5>
                        <small class="text-muted">Agregasi skor &amp; peringkat dihitung langsung di database SQL.</small>
                    </div>
                    <button type="button" id="btnRefreshRankings" class="btn btn-sm btn-light border rounded-lg font-weight-bold" title="Muat Ulang">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>

                {{-- Filter Strip --}}
                <div class="adm-filter-strip">
                    <div class="d-flex align-items-center" style="gap: 6px;">
                        <label for="filterAcademicYear" class="small font-weight-bold text-muted mb-0">TA:</label>
                        <select id="filterAcademicYear" class="form-control form-control-sm" style="width: auto; min-width: 190px;">
                            @foreach ($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ ($currentAY && $ay->id == $currentAY->id) ? 'selected' : '' }}>
                                    {{ $ay->academic_year }} ({{ $ay->semester->semester_name ?? 'Semester' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <select id="filterPredikat" class="form-control form-control-sm" style="width: auto; min-width: 155px;">
                        <option value="">Semua Predikat</option>
                        <option value="amat_baik">Amat Baik (&ge; 90%)</option>
                        <option value="baik">Baik (75% - 89%)</option>
                        <option value="cukup">Cukup (60% - 74%)</option>
                        <option value="kurang">Kurang (&lt; 60%)</option>
                    </select>

                    <button type="button" id="btnResetPkgFilter" class="btn btn-sm btn-outline-secondary rounded-lg font-weight-bold">
                        <i class="fas fa-undo mr-1"></i> Reset
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-modern w-100 mb-0" id="rankingTable">
                        <thead>
                            <tr>
                                <th width="65" class="text-center">Rank</th>
                                <th>Guru / Tenaga Pendidik</th>
                                <th width="130" class="text-center">Skor Akhir</th>
                                <th width="130" class="text-center">Predikat</th>
                                <th width="110" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL PERFORMANCE & RADAR CHART --}}
    <div class="modal fade" id="modalDetailPerformance" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,23,42,0.22);">
                <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(135deg, var(--adm-darker), var(--adm-primary));">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="fas fa-chart-pie mr-2 text-warning"></i> Detail Capaian Kinerja Guru
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4" id="detailContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-success" role="status"></div>
                        <p class="mt-2 text-muted small">Mengambil rincian kinerja...</p>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top py-3 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 font-weight-bold" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        let rankingTable;
        let radarChartInstance = null;

        function updatePkgStats(stats) {
            if (!stats) return;
            $('#statTotalTeachers').text(Number(stats.total_teachers || 0).toLocaleString('id-ID'));
            $('#statAssessed').text(Number(stats.assessed_count || 0).toLocaleString('id-ID'));
            $('#statCompletion').text(stats.completion_rate || 0);
            $('#statAvgScore').text(stats.avg_score || 0);
            if (stats.academic_year_label) {
                $('#heroAyLabel').text('TA ' + stats.academic_year_label);
            }
        }

        $(function () {
            if ($.fn.select2) {
                $('#selectTeacher').select2({ theme: 'bootstrap4', placeholder: '-- Pilih Guru --', allowClear: true });
            }

            // Server-Side Ranking DataTable
            rankingTable = $('#rankingTable').DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                autoWidth: false,
                searchDelay: 450,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    processing: '<i class="fas fa-spinner fa-spin mr-2"></i> Memuat peringkat...',
                    search: 'Cari:',
                    searchPlaceholder: 'Nama, NIP, jabatan...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ guru dinilai',
                    infoEmpty: 'Belum ada data penilaian pada periode ini',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada data penilaian yang cocok',
                    paginate: { first: 'Awal', last: 'Akhir', next: '&raquo;', previous: '&laquo;' }
                },
                ajax: {
                    url: '{{ route('performance.data') }}',
                    data: function (d) {
                        d.academic_year_id = $('#filterAcademicYear').val();
                        d.predikat = $('#filterPredikat').val();
                    },
                    dataSrc: function (json) {
                        if (json.stats) updatePkgStats(json.stats);
                        return json.data;
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'teacher_name', name: 'teacher_name' },
                    { data: 'final_score', name: 'final_score', searchable: false, className: 'text-center' },
                    { data: 'predikat', name: 'predikat', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[2, 'desc']]
            });

            $('#filterAcademicYear, #filterPredikat').on('change', function () {
                rankingTable.ajax.reload();
            });

            $('#btnResetPkgFilter').on('click', function () {
                $('#filterPredikat').val('');
                rankingTable.search('').ajax.reload();
            });

            $('#btnRefreshRankings').on('click', function () {
                rankingTable.ajax.reload(null, false);
            });

            // Quick filter for left teacher list
            $('#quickTeacherSearch').on('input', function () {
                const q = $(this).val().toLowerCase().trim();
                $('#quickTeacherList .pkg-teacher-row').each(function () {
                    const text = $(this).data('search') || '';
                    $(this).toggle(text.indexOf(q) !== -1);
                });
            });

            // Launch assessment form
            $('#btnGoToForm').on('click', function () {
                const id = $('#selectTeacher').val();
                if (!id) {
                    Swal.fire('Peringatan', 'Silakan pilih guru terlebih dahulu.', 'warning');
                    return;
                }
                window.location.href = '{{ route('performance.create') }}?teacher_id=' + id;
            });

            // View detail modal & Radar Chart
            $(document).on('click', '.btn-view-detail', function () {
                const teacherId = $(this).data('id');
                const ayId = $(this).data('ay') || $('#filterAcademicYear').val();
                const btn = $(this);
                const origHtml = btn.html();

                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
                $('#modalDetailPerformance').modal('show');
                $('#detailContent').html('<div class="text-center py-5"><div class="spinner-border text-success" role="status"></div><p class="mt-2 text-muted small">Mengambil rincian kinerja...</p></div>');

                $.get('{{ url('admin/performance') }}/' + teacherId + '/show', { academic_year_id: ayId })
                    .done(function (res) {
                        let summaryHtml = '';
                        const roleMap = { headmaster: 'Kepala Madrasah', peer: 'Sejawat', student: 'Siswa' };

                        Object.keys(res.summary || {}).forEach(function (key) {
                            const data = res.summary[key];
                            const icon = key === 'headmaster' ? 'user-tie' : (key === 'peer' ? 'users' : 'user-graduate');
                            summaryHtml += `
                                <div class="col-md-4 mb-3">
                                    <div class="p-3 rounded-lg h-100" style="background: var(--adm-soft); border: 1px solid var(--adm-soft-border);">
                                        <div class="small font-weight-bold text-uppercase mb-1" style="color: var(--adm-primary);">
                                            <i class="fas fa-${icon} mr-1"></i> ${roleMap[key] || key}
                                        </div>
                                        <h4 class="font-weight-bold mb-0 text-dark">${data.avg_score}%</h4>
                                        <small class="text-muted">${data.count} Penilaian</small>
                                    </div>
                                </div>`;
                        });

                        let detailsHtml = '';
                        (res.details || []).forEach(function (item) {
                            const avgScore = parseFloat(item.avg_score) || 0;
                            const pct = Math.min(100, (avgScore / 5) * 100);
                            const barColor = avgScore >= 4 ? '#0b6e5e' : (avgScore >= 3 ? '#0284c7' : (avgScore >= 2 ? '#d97706' : '#dc2626'));
                            detailsHtml += `
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small font-weight-bold text-dark">${item.category}</span>
                                        <span class="badge badge-light border font-weight-bold">${avgScore.toFixed(1)} / 5.0</span>
                                    </div>
                                    <div class="adm-progress-bar-track my-0">
                                        <div class="adm-progress-bar-fill" style="width: ${pct}%; background: ${barColor};"></div>
                                    </div>
                                </div>`;
                        });

                        const recommendations = {
                            'Pedagogik': 'Direkomendasikan mengikuti Workshop Strategi Pembelajaran Aktif & Inovatif.',
                            'Profesional': 'Direkomendasikan mengikuti Pelatihan Penguasaan Materi Bidang Studi & Literasi Digital.',
                            'Kepribadian': 'Direkomendasikan mengikuti Seminar Pengembangan Etika & Kepribadian Pendidik.',
                            'Sosial': 'Direkomendasikan mengikuti Workshop Komunikasi Efektif & Pengelolaan Humas.',
                            'Perencanaan': 'Direkomendasikan mengikuti Bimtek Penyusunan Perangkat Pembelajaran (Modul Ajar).',
                            'Pelaksanaan': 'Direkomendasikan mengikuti Observasi Pembelajaran Sejawat (Peer Observation).',
                            'Penilaian': 'Direkomendasikan mengikuti Pelatihan Teknik Evaluasi & Analisis Hasil Belajar.'
                        };

                        const lowScores = (res.details || []).filter(d => parseFloat(d.avg_score) < 4);
                        let recHtml = '<ul class="pl-3 mb-0 small text-dark" style="line-height:1.65;">';
                        if (lowScores.length > 0) {
                            lowScores.forEach(function (d) {
                                recHtml += `<li class="mb-2"><strong>${d.category}</strong>: ${recommendations[d.category] || 'Direkomendasikan mengikuti diklat fungsional atau workshop relevan.'}</li>`;
                            });
                        } else {
                            recHtml += '<li>Sangat baik! Seluruh aspek kompetensi telah melampaui standar. Pertahankan kinerja dan terus berbagi praktik baik bersama rekan sejawat.</li>';
                        }
                        recHtml += '</ul>';

                        const initial = (res.teacher.name || 'G').substring(0, 1).toUpperCase();
                        const html = `
                            <div class="d-flex align-items-center mb-4 pb-3 border-bottom" style="gap: 14px;">
                                <div class="adm-avatar-chip" style="width: 54px; height: 54px; border-radius: 15px; font-size: 1.3rem;">${initial}</div>
                                <div>
                                    <h5 class="font-weight-bold text-dark mb-0">${res.teacher.name}</h5>
                                    <small class="text-muted">NIP: ${res.teacher.nip || '-'} &bull; ${res.teacher.position || '-'}</small>
                                    <div><span class="badge badge-pill mt-1 px-2 py-1" style="background: var(--adm-soft); color: var(--adm-primary);">TA ${res.academic_year}</span></div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="small font-weight-bold text-uppercase text-muted mb-2">Radar Kompetensi</div>
                                    <div style="height: 240px;"><canvas id="radarChart"></canvas></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="small font-weight-bold text-uppercase text-muted mb-2">Rekomendasi PKB</div>
                                    <div class="p-3 rounded-lg h-100" style="background: #f8fafc; border: 1px solid #e2e8f0; min-height: 240px;">
                                        ${recHtml}
                                    </div>
                                </div>
                            </div>

                            ${summaryHtml ? '<div class="small font-weight-bold text-uppercase text-muted mb-2">Rangkuman Penilai</div><div class="row mb-3">' + summaryHtml + '</div>' : ''}

                            <div class="small font-weight-bold text-uppercase text-muted mb-2">Capaian per Kategori Indikator</div>
                            <div class="p-3 rounded-lg" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                ${detailsHtml || '<p class="text-muted small mb-0">Belum ada detail capaian kategori.</p>'}
                            </div>
                        `;

                        $('#detailContent').html(html);

                        const radarEl = document.getElementById('radarChart');
                        if (radarEl && (res.details || []).length > 0) {
                            if (radarChartInstance) radarChartInstance.destroy();
                            radarChartInstance = new Chart(radarEl, {
                                type: 'radar',
                                data: {
                                    labels: res.details.map(d => d.category),
                                    datasets: [{
                                        label: 'Skor Kompetensi',
                                        data: res.details.map(d => parseFloat(d.avg_score) || 0),
                                        fill: true,
                                        backgroundColor: 'rgba(11, 110, 94, 0.2)',
                                        borderColor: '#0b6e5e',
                                        pointBackgroundColor: '#0b6e5e',
                                        pointBorderColor: '#ffffff',
                                        borderWidth: 2.5
                                    }]
                                },
                                options: {
                                    maintainAspectRatio: false,
                                    scales: { r: { suggestedMin: 0, suggestedMax: 5, ticks: { stepSize: 1 } } },
                                    plugins: { legend: { display: false } }
                                }
                            });
                        }
                    })
                    .fail(function () {
                        $('#detailContent').html('<div class="alert alert-danger mb-0">Gagal memuat detail kinerja. Silakan coba lagi.</div>');
                    })
                    .always(function () {
                        btn.prop('disabled', false).html(origHtml);
                    });
            });
        });
    </script>
@endpush
