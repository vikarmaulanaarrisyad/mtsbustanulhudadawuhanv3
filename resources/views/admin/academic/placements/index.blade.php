@extends($layout)

@section('title', 'Penempatan Rombel')
@section('subtitle', 'Akademik')

@section('content')
<div class="adm-hero-banner mb-4">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between" style="gap: 1rem;">
        <div>
            <div class="adm-hero-pill">
                <i class="fas fa-layer-group"></i> Plotting &amp; Promosi Berjenjang &bull; Server-Side
            </div>
            <h1 class="adm-hero-title">Manajemen Penempatan Rombel</h1>
            <p class="adm-hero-sub">
                Kelola alokasi siswa ke rombongan belajar secara manual maupun otomatis seimbang gender dengan paginasi server-side.
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 0.55rem;">
            <a href="{{ route('students.index') }}" class="adm-hero-action">
                <i class="fas fa-user-friends"></i> Data Induk Siswa
            </a>
        </div>
    </div>
</div>

{{-- EXECUTIVE KPI CARDS --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <div class="adm-kpi-label">Belum Ada Kelas</div>
                    <div class="adm-kpi-value" id="stat_unassigned">0</div>
                    <div class="adm-kpi-sub">Menunggu plotting rombel</div>
                </div>
                <div class="adm-kpi-icon amber">
                    <i class="fas fa-user-clock"></i>
                </div>
            </div>
            <div class="adm-progress-bar-track" style="height: 6px;">
                <div class="adm-progress-bar-fill" id="bar_unassigned" style="width: 0%; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <div class="adm-kpi-label">Sudah Berkelas</div>
                    <div class="adm-kpi-value" id="stat_assigned">0</div>
                    <div class="adm-kpi-sub">Sudah teralokasi ke rombel</div>
                </div>
                <div class="adm-kpi-icon emerald">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
            <div class="adm-progress-bar-track" style="height: 6px;">
                <div class="adm-progress-bar-fill" id="bar_assigned" style="width: 0%;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <div class="adm-kpi-label">Total Siswa Terfilter</div>
                    <div class="adm-kpi-value" id="stat_total">0</div>
                    <div class="adm-kpi-sub">Sesuai filter TA &amp; tingkat aktif</div>
                </div>
                <div class="adm-kpi-icon blue">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="adm-progress-bar-track" style="height: 6px;">
                <div class="adm-progress-bar-fill" style="width: 100%; background: linear-gradient(90deg, #2563eb, #3b82f6);"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- LEFT SIDEBAR: 3-STEP CONTROLS --}}
    <div class="col-xl-4 col-lg-5 mb-4">
        {{-- STEP 1: FILTER --}}
        <div class="adm-panel mb-3">
            <div class="adm-panel-header py-3">
                <div class="d-flex align-items-center" style="gap: 0.65rem;">
                    <span class="pl-step-badge">1</span>
                    <div>
                        <h5 class="adm-panel-title">Konfigurasi Filter</h5>
                        <p class="adm-panel-sub">Saring daftar siswa yang akan di-plotting</p>
                    </div>
                </div>
            </div>
            <div class="adm-panel-body">
                <div class="form-group mb-3">
                    <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Tahun Pelajaran Target</label>
                    <select id="filter_academic_year" class="form-control select2">
                        @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ $loop->first ? 'selected' : '' }} data-text="{{ $ay->academic_year }}">
                                {{ $ay->academic_year }} ({{ $ay->semester->semester_name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="form-group mb-3">
                            <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Tingkat Kelas</label>
                            <select id="filter_class_level" class="form-control select2">
                                <option value="">Semua</option>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" data-text="Kelas {{ $i }}">Kelas {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group mb-3">
                            <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Status Plotting</label>
                            <select id="filter_placement" class="form-control select2">
                                <option value="unassigned" selected>Belum Plotting</option>
                                <option value="assigned">Sudah Plotting</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="refreshTable()" class="btn btn-adm-primary btn-block btn-sm py-2">
                    <i class="fas fa-search mr-1"></i> Terapkan Filter Siswa
                </button>
            </div>
        </div>

        {{-- STEP 2: MANUAL PLACEMENT --}}
        <div class="adm-panel mb-3">
            <div class="adm-panel-header py-3">
                <div class="d-flex align-items-center" style="gap: 0.65rem;">
                    <span class="pl-step-badge emerald">2</span>
                    <div>
                        <h5 class="adm-panel-title">Penempatan Manual</h5>
                        <p class="adm-panel-sub">Tempatkan siswa yang dicentang ke 1 rombel</p>
                    </div>
                </div>
            </div>
            <div class="adm-panel-body">
                <form id="placementForm">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Tahun Pelajaran Tujuan</label>
                        <select name="target_academic_year_id" id="target_academic_year" class="form-control select2">
                            @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $ay->academic_year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Rombel Tujuan</label>
                        <select name="target_class_group_id" id="target_class" class="form-control select2">
                            <option value="">-- Pilih Rombel --</option>
                            @foreach($classGroups as $cg)
                                <option value="{{ $cg->id }}" data-year="{{ $cg->academic_year_id }}" data-level="{{ $cg->class_level }}">
                                    {{ $cg->class_group }} - {{ $cg->sub_class_group }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" id="btnSubmit" onclick="submitPlacement()" class="btn btn-adm-primary btn-block btn-sm py-2">
                        <i class="fas fa-check-double mr-1"></i> Simpan Penempatan
                    </button>
                </form>
            </div>
        </div>

        {{-- STEP 3: AUTO PLOTTING --}}
        <div class="adm-panel">
            <div class="adm-panel-header py-3">
                <div class="d-flex align-items-center" style="gap: 0.65rem;">
                    <span class="pl-step-badge gold">3</span>
                    <div>
                        <h5 class="adm-panel-title">Plotting Otomatis</h5>
                        <p class="adm-panel-sub">Distribusi merata ke beberapa rombel sekaligus</p>
                    </div>
                </div>
            </div>
            <div class="adm-panel-body">
                <form id="autoPlacementForm">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Tahun Pelajaran Tujuan</label>
                        <select name="academic_year_id" id="auto_target_academic_year" class="form-control select2">
                            @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $ay->academic_year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Multi Rombel Target</label>
                        <select name="class_group_ids[]" id="auto_target_classes" class="form-control select2" multiple data-placeholder="Pilih beberapa rombel...">
                            @foreach($classGroups as $cg)
                                <option value="{{ $cg->id }}" data-year="{{ $cg->academic_year_id }}" data-level="{{ $cg->class_level }}">
                                    {{ $cg->class_group }} - {{ $cg->sub_class_group }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Maks. Siswa / Kelas</label>
                        <input type="number" name="max_capacity" class="form-control form-control-sm" style="border-radius: 10px;" value="32" min="1">
                    </div>
                    <div class="custom-control custom-switch mb-3">
                        <input type="checkbox" class="custom-control-input" id="gender_balanced" name="gender_balanced" value="1" checked>
                        <label class="custom-control-label text-muted" style="font-size: 0.82rem;" for="gender_balanced">
                            Seimbangkan Laki-laki &amp; Perempuan
                        </label>
                    </div>
                    <button type="button" id="btnAutoSubmit" onclick="submitAutoPlacement()" class="btn btn-adm-gold btn-block btn-sm py-2">
                        <i class="fas fa-bolt mr-1"></i> Jalankan Plotting Otomatis
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- MAIN DATA TABLE --}}
    <div class="col-xl-8 col-lg-7">
        <div class="adm-panel">
            <div class="adm-panel-header">
                <div>
                    <h5 class="adm-panel-title" id="table_title">Daftar Siswa</h5>
                    <p class="adm-panel-sub" id="table_subtitle">Memuat data siswa...</p>
                </div>
                <div class="d-flex align-items-center flex-wrap" style="gap: 0.5rem;">
                    <span class="badge badge-soft-emerald d-none" id="selectedPlacementBadge">0 dipilih</span>
                    <button type="button" class="btn btn-adm-outline btn-sm" id="btnCheckAll">
                        <i class="far fa-check-square mr-1"></i> Pilih Halaman Ini
                    </button>
                </div>
            </div>
            <div class="adm-panel-body">
                <div class="table-responsive">
                    <table class="table table-modern mb-0" id="studentTable" style="width: 100%;">
                        <thead>
                            <tr>
                                <th width="42" class="text-center">
                                    <input type="checkbox" id="checkAll" aria-label="Pilih semua siswa di halaman ini">
                                </th>
                                <th width="130">NIS / NISN</th>
                                <th>Peserta Didik</th>
                                <th width="145">Tingkat &amp; Riwayat</th>
                                <th width="160">Status Plotting</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .pl-step-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: #0f172a;
        color: #fff;
        font-weight: 800;
        font-size: 0.82rem;
        flex-shrink: 0;
    }
    .pl-step-badge.emerald {
        background: linear-gradient(135deg, var(--adm-primary), var(--adm-primary-dark));
    }
    .pl-step-badge.gold {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }
</style>
@endsection

@include('includes.datatable')
@include('includes.select2')

@push('scripts')
<script>
    let table;
    const allTargetOptions = $('#target_class').html();
    const allAutoOptions = $('#auto_target_classes').html();

    function updateSelectedPlacementBadge() {
        const count = $('.student-checkbox:checked').length;
        const $badge = $('#selectedPlacementBadge');
        if (count > 0) {
            $badge.text(count + ' dipilih').removeClass('d-none');
        } else {
            $badge.addClass('d-none');
        }
    }

    $(function() {
        table = $('#studentTable').DataTable({
            processing: true,
            serverSide: true,
            deferRender: true,
            searchDelay: 450,
            autoWidth: false,
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[2, 'asc']],
            language: {
                search: '',
                searchPlaceholder: 'Cari nama, NIS, atau NISN...',
                lengthMenu: 'Tampilkan _MENU_ siswa',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ siswa',
                infoEmpty: 'Tidak ada data siswa',
                infoFiltered: '(difilter dari _MAX_ total)',
                zeroRecords: 'Tidak ada siswa yang sesuai filter',
                processing: '<span class="text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data...</span>',
                paginate: { previous: '&laquo;', next: '&raquo;' }
            },
            ajax: {
                url: '{{ route("student-placements.data") }}',
                data: function(d) {
                    d.academic_year_id = $('#filter_academic_year').val();
                    d.class_level = $('#filter_class_level').val();
                    d.placement_status = $('#filter_placement').val();
                }
            },
            columns: [
                { data: 'checkbox', name: 'id', searchable: false, orderable: false, className: 'text-center' },
                { data: 'nis_display', name: 'nis', orderable: true, searchable: false },
                { data: 'student_display', name: 'nama_lengkap' },
                { data: 'kelas_info', name: 'current_class_level', searchable: false },
                { data: 'placement_status', name: 'student_class_group_id', searchable: false }
            ],
            drawCallback: function() {
                $('#checkAll').prop('checked', false);
                updateSelectedPlacementBadge();

                const yearText = $('#filter_academic_year option:selected').data('text') || 'Semua Tahun';
                const levelText = $('#filter_class_level option:selected').val() ? ' — ' + $('#filter_class_level option:selected').data('text') : '';
                const statusText = $('#filter_placement option:selected').text();

                $('#table_title').text('Data Siswa TA ' + yearText + levelText);
                $('#table_subtitle').text('Status Filter: ' + statusText);
            }
        });

        table.on('xhr.dt', function(e, settings, json) {
            if (json && json.stats) {
                const total = Number(json.stats.total || 0);
                const assigned = Number(json.stats.assigned || 0);
                const unassigned = Number(json.stats.unassigned || 0);

                $('#stat_total').text(total.toLocaleString('id-ID'));
                $('#stat_assigned').text(assigned.toLocaleString('id-ID'));
                $('#stat_unassigned').text(unassigned.toLocaleString('id-ID'));

                const assignedPct = total > 0 ? Math.round((assigned / total) * 100) : 0;
                const unassignedPct = total > 0 ? Math.round((unassigned / total) * 100) : 0;
                $('#bar_assigned').css('width', assignedPct + '%');
                $('#bar_unassigned').css('width', unassignedPct + '%');
            }
        });

        $('#checkAll').on('change', function() {
            $('.student-checkbox').prop('checked', this.checked);
            updateSelectedPlacementBadge();
        });

        $(document).on('change', '.student-checkbox', function() {
            const totalVisible = $('.student-checkbox').length;
            const totalChecked = $('.student-checkbox:checked').length;
            $('#checkAll').prop('checked', totalVisible > 0 && totalChecked === totalVisible);
            updateSelectedPlacementBadge();
        });

        $('#btnCheckAll').on('click', function() {
            const nextState = !$('#checkAll').prop('checked');
            $('#checkAll').prop('checked', nextState).trigger('change');
        });

        // PROMOTION LOGIC FILTERS
        function updateTargetClasses() {
            const targetYearId = $('#target_academic_year').val();
            const filterLevel = $('#filter_class_level').val();
            const $targetSelect = $('#target_class');
            const currentVal = $targetSelect.val();
            const targetLevel = filterLevel ? parseInt(filterLevel, 10) + 1 : null;

            $targetSelect.html(allTargetOptions);
            let count = 0;
            $targetSelect.find('option').each(function() {
                let isVisible = true;
                if (targetYearId && $(this).data('year') != targetYearId) isVisible = false;
                if (isVisible && targetLevel && $(this).data('level') != targetLevel) isVisible = false;

                if (!isVisible && $(this).val()) $(this).remove();
                else if ($(this).val()) count++;
            });

            if (currentVal && !$targetSelect.find('option[value="' + currentVal + '"]').length) {
                $targetSelect.val('').trigger('change.select2');
            }
            if (count === 0 && targetLevel) {
                $targetSelect.append('<option value="" disabled>-- Tidak ada kelas Tingkat ' + targetLevel + ' --</option>');
            }
            $targetSelect.trigger('change.select2');
        }

        function updateAutoTargetClasses() {
            const targetYearId = $('#auto_target_academic_year').val();
            const filterLevel = $('#filter_class_level').val();
            const $targetSelect = $('#auto_target_classes');
            const targetLevel = filterLevel ? parseInt(filterLevel, 10) + 1 : null;

            $targetSelect.html(allAutoOptions);
            $targetSelect.find('option').each(function() {
                let isVisible = true;
                if (targetYearId && $(this).data('year') != targetYearId) isVisible = false;
                if (isVisible && targetLevel && $(this).data('level') != targetLevel) isVisible = false;
                if (!isVisible && $(this).val()) $(this).remove();
            });
            $targetSelect.trigger('change.select2');
        }

        $('#target_academic_year, #filter_class_level').on('change', updateTargetClasses);
        $('#auto_target_academic_year, #filter_class_level').on('change', updateAutoTargetClasses);
        $('#filter_placement').on('change', refreshTable);

        $('#filter_academic_year').on('change', function() {
            const val = $(this).val();
            if (val) {
                $('#target_academic_year, #auto_target_academic_year').val(val).trigger('change.select2');
                updateTargetClasses();
                updateAutoTargetClasses();
                refreshTable();
            }
        });

        updateTargetClasses();
        updateAutoTargetClasses();
    });

    function refreshTable() {
        table.ajax.reload();
    }

    function submitPlacement() {
        const studentIds = [];
        $('.student-checkbox:checked').each(function() { studentIds.push($(this).val()); });

        if (studentIds.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Pilih Siswa', text: 'Silakan centang minimal satu siswa dari tabel.' });
            return;
        }

        if (!$('#target_class').val()) {
            Swal.fire({ icon: 'warning', title: 'Pilih Rombel', text: 'Silakan pilih Rombongan Belajar tujuan.' });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Penempatan',
            text: 'Anda akan menempatkan ' + studentIds.length + ' siswa ke rombel terpilih.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0b6e5e',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Proses!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (!result.isConfirmed) return;

            $('#btnSubmit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
            $.post('{{ route("student-placements.store") }}', $('#placementForm').serialize() + '&' + $.param({ student_ids: studentIds }))
                .done(res => {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1800, showConfirmButton: false });
                    table.ajax.reload(null, false);
                })
                .fail(err => {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: err.responseJSON?.message || 'Terjadi kesalahan.' });
                })
                .always(() => {
                    $('#btnSubmit').prop('disabled', false).html('<i class="fas fa-check-double mr-1"></i> Simpan Penempatan');
                });
        });
    }

    function submitAutoPlacement() {
        const selectedClasses = $('#auto_target_classes').val();
        if (!selectedClasses || selectedClasses.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Pilih Rombel', text: 'Pilih minimal satu rombel tujuan untuk plotting otomatis.' });
            return;
        }

        Swal.fire({
            title: 'Jalankan Plotting Otomatis?',
            text: 'Sistem akan mendistribusikan siswa tanpa rombel secara merata ke ' + selectedClasses.length + ' rombel terpilih.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#d97706',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Jalankan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (!result.isConfirmed) return;

            $('#btnAutoSubmit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');
            const fullData = $('#autoPlacementForm').serialize() + '&' + $.param({
                filter_academic_year_id: $('#filter_academic_year').val(),
                filter_class_level: $('#filter_class_level').val()
            });

            $.post('{{ route("student-placements.auto") }}', fullData)
                .done(res => {
                    Swal.fire({ icon: 'success', title: 'Plotting Berhasil', text: res.message });
                    table.ajax.reload(null, false);
                })
                .fail(err => {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: err.responseJSON?.message || 'Terjadi kesalahan.' });
                })
                .always(() => {
                    $('#btnAutoSubmit').prop('disabled', false).html('<i class="fas fa-bolt mr-1"></i> Jalankan Plotting Otomatis');
                });
        });
    }
</script>
@endpush
