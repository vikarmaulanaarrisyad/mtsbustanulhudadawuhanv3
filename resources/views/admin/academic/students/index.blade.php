@extends($layout)

@section('title', 'Data Siswa Aktif')
@section('subtitle', 'Akademik')

@section('content')
<div class="adm-hero-banner mb-4">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between" style="gap: 1rem;">
        <div>
            <div class="adm-hero-pill">
                <i class="fas fa-user-friends"></i> Data Induk Peserta Didik &bull; Server-Side
            </div>
            <h1 class="adm-hero-title">Manajemen Data Siswa</h1>
            <p class="adm-hero-sub">
                Kelola biodata lengkap peserta didik, rombongan belajar, kartu NISN, dan ekspor-impor massal secara cepat.
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 0.55rem;">
            <button type="button" onclick="addForm(`{{ route('students.store') }}`)" class="adm-hero-action primary">
                <i class="fas fa-user-plus"></i> Tambah Siswa
            </button>
            <div class="dropdown">
                <button class="adm-hero-action dropdown-toggle" type="button" data-toggle="dropdown">
                    <i class="fas fa-file-export"></i> Ekspor / Impor
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow-lg border-0 mt-2" style="border-radius: 12px;">
                    <a class="dropdown-item py-2" href="#" data-toggle="modal" data-target="#importExcelModal">
                        <i class="fas fa-file-import mr-2 text-primary"></i> Import dari Excel
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item py-2" href="javascript:void(0)" onclick="exportExcel()">
                        <i class="fas fa-file-excel mr-2 text-success"></i> Export ke Excel
                    </a>
                    <a class="dropdown-item py-2" href="javascript:void(0)" onclick="exportPDF()">
                        <i class="fas fa-file-pdf mr-2 text-danger"></i> Export ke PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- EXECUTIVE KPI CARDS --}}
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 col-6 mb-3 mb-xl-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Siswa Aktif</div>
                    <div class="adm-kpi-value" id="kpiActive">{{ number_format($activeStudents) }}</div>
                    <div class="adm-kpi-sub">Terdaftar aktif</div>
                </div>
                <div class="adm-kpi-icon emerald">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-6 mb-3 mb-xl-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Laki-laki</div>
                    <div class="adm-kpi-value" id="kpiMale">{{ number_format($male) }}</div>
                    <div class="adm-kpi-sub">Siswa aktif putra</div>
                </div>
                <div class="adm-kpi-icon blue">
                    <i class="fas fa-mars"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-6">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Perempuan</div>
                    <div class="adm-kpi-value" id="kpiFemale">{{ number_format($female) }}</div>
                    <div class="adm-kpi-sub">Siswa aktif putri</div>
                </div>
                <div class="adm-kpi-icon rose">
                    <i class="fas fa-venus"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-6">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Lulus (Alumni)</div>
                    <div class="adm-kpi-value" id="kpiAlumni">{{ number_format($alumniCount) }}</div>
                    <div class="adm-kpi-sub">Total lulusan tercatat</div>
                </div>
                <div class="adm-kpi-icon amber">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MAIN DATA PANEL --}}
<div class="adm-panel">
    <div class="adm-panel-header">
        <div>
            <h5 class="adm-panel-title">Direktori Data Induk Siswa</h5>
            <p class="adm-panel-sub">Pencarian mendukung Nama Lengkap, NIS, dan NISN dengan paginasi server-side</p>
        </div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 0.5rem;">
            <span class="badge badge-soft-slate d-none" id="selectedCounterBadge">0 dipilih</span>
            <button type="button" onclick="deleteSelected()" class="btn btn-sm btn-outline-danger font-weight-bold" style="border-radius: 10px;">
                <i class="fas fa-trash-alt mr-1"></i> Hapus Terpilih
            </button>
        </div>
    </div>

    <div class="adm-filter-strip">
        <div class="row align-items-end">
            <div class="col-lg-2 col-md-4 col-sm-6 mb-2 mb-lg-0">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Tahun Pelajaran</label>
                <select id="filter_academic_year" class="form-control form-control-sm select2-no-search">
                    <option value="">Semua TA</option>
                    @foreach ($academicYears as $ay)
                        <option value="{{ $ay->id }}">{{ $ay->academic_year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-2 mb-lg-0">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Rombel / Kelas</label>
                <select id="filter_class_group" class="form-control form-control-sm select2">
                    <option value="">Semua Rombel</option>
                    <option value="none">[!] Belum Ada Rombel</option>
                    @foreach ($classGroups as $cg)
                        <option value="{{ $cg->id }}">{{ $cg->class_group }} {{ $cg->sub_class_group }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6 mb-2 mb-lg-0">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Status Siswa</label>
                <select id="filter_status" class="form-control form-control-sm select2-no-search">
                    <option value="">Aktif (Default)</option>
                    <option value="all">Semua Status</option>
                    @foreach($studentStatuses as $st)
                        <option value="{{ $st->id }}">{{ $st->student_status_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 mb-2 mb-lg-0">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Jenis Kelamin</label>
                <select id="filter_jk" class="form-control form-control-sm select2-no-search">
                    <option value="">Semua Gender</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="d-flex" style="gap: 0.45rem;">
                    <button type="button" onclick="applyFilter()" class="btn btn-adm-primary btn-sm flex-fill">
                        <i class="fas fa-filter mr-1"></i> Terapkan
                    </button>
                    <button type="button" onclick="resetFilter()" class="btn btn-adm-outline btn-sm flex-fill">
                        <i class="fas fa-undo mr-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="adm-panel-body">
        <div class="table-responsive">
            <table class="table table-modern mb-0" id="studentTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th width="42" class="text-center">
                            <input type="checkbox" id="select-all" aria-label="Pilih semua siswa">
                        </th>
                        <th width="260">Peserta Didik</th>
                        <th width="180">NISN &amp; Gender</th>
                        <th width="160">Rombel &amp; TA</th>
                        <th width="130">Jadwal CBT</th>
                        <th width="110" class="text-center">Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@include('admin.academic.students.form')
@include('admin.academic.students.detail')
@include('admin.academic.students.import-excel')
@endsection

@include('includes.datatable')
@include('includes.select2')

@push('scripts')
<script>
    let table;
    const modal = '#modal-form';
    const modalDetail = '#modal-detail';
    const button = '#submitBtn';

    function updateSelectedCounter() {
        const count = $('.select-row:checked').length;
        const $badge = $('#selectedCounterBadge');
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
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[1, 'asc']],
            language: {
                search: '',
                searchPlaceholder: 'Cari nama, NIS, atau NISN...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ siswa',
                infoEmpty: 'Tidak ada data siswa',
                infoFiltered: '(difilter dari _MAX_ total siswa)',
                zeroRecords: 'Data siswa tidak ditemukan',
                processing: '<span class="text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data...</span>',
                paginate: {
                    previous: '&laquo;',
                    next: '&raquo;'
                }
            },
            ajax: {
                url: '{{ route("students.data") }}',
                data: function(d) {
                    d.academic_year_id = $('#filter_academic_year').val();
                    d.class_group_id = $('#filter_class_group').val();
                    d.status_id = $('#filter_status').val();
                    d.jenis_kelamin = $('#filter_jk').val();
                }
            },
            columns: [
                { data: 'select_checkbox', name: 'id', orderable: false, searchable: false, className: 'text-center' },
                { data: 'student_info', name: 'nama_lengkap' },
                { data: 'identity_info', name: 'nisn', orderable: false, searchable: false },
                { data: 'kelas', name: 'student_class_group_id', orderable: false, searchable: false },
                { data: 'cbt_info', name: 'cbt_session', orderable: false, searchable: false },
                { data: 'status', name: 'student_status_id', orderable: false, searchable: false, className: 'text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ],
            drawCallback: function() {
                $('#select-all').prop('checked', false);
                updateSelectedCounter();
            }
        });

        table.on('xhr.dt', function(e, settings, json) {
            if (json && json.stats) {
                $('#kpiActive').text(Number(json.stats.active || 0).toLocaleString('id-ID'));
                $('#kpiMale').text(Number(json.stats.male || 0).toLocaleString('id-ID'));
                $('#kpiFemale').text(Number(json.stats.female || 0).toLocaleString('id-ID'));
                $('#kpiAlumni').text(Number(json.stats.alumni || 0).toLocaleString('id-ID'));
            }
        });

        $('#select-all').on('change', function() {
            $('.select-row').prop('checked', this.checked);
            updateSelectedCounter();
        });

        $(document).on('change', '.select-row', function() {
            const totalRows = $('.select-row').length;
            const checkedRows = $('.select-row:checked').length;
            $('#select-all').prop('checked', totalRows > 0 && checkedRows === totalRows);
            updateSelectedCounter();
        });
    });

    function applyFilter() {
        table.ajax.reload();
    }

    function resetFilter() {
        $('#filter_academic_year, #filter_class_group, #filter_status, #filter_jk').val('').trigger('change.select2');
        table.ajax.reload();
    }

    function addForm(url, title = 'Tambah Siswa Baru') {
        $(modal).modal('show');
        $(`${modal} .modal-title`).text(title);
        $(`${modal} form`).attr('action', url);
        $(`${modal} [name=_method]`).val('post');
        resetForm(`${modal} form`);
        $(button).prop('disabled', false);
        $(`${modal} .nav-link:first`).tab('show');
    }

    function editForm(url, title = 'Edit Data Siswa') {
        Swal.fire({ title: 'Memuat data...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.get(url).done(response => {
            Swal.close();
            $(modal).modal('show');
            $(`${modal} .modal-title`).text(title);
            $(`${modal} form`).attr('action', url);
            $(`${modal} [name=_method]`).val('put');
            resetForm(`${modal} form`);
            $(button).prop('disabled', false);
            const d = response.data;
            loopForm(d);
            if (d.profile) loopForm(d.profile);
            if (d.parents) loopForm(d.parents);
            $('#is_active').prop('checked', d.is_active);
            $(`${modal} .nav-link:first`).tab('show');
        }).fail(() => {
            Swal.close();
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data siswa.' });
        });
    }

    function showDetail(id) {
        Swal.fire({ title: 'Memuat detail...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.get(`{{ url('/academic/students') }}/${id}`).done(response => {
            Swal.close();
            const d = response.data;
            $('#det_nama').text(d.nama_lengkap || '-');
            $('#det_nis').text(d.nis || '-');
            $('#det_nisn').text(d.nisn || '-');
            $('#det_nik').text(d.nik || '-');
            $('#det_jk').text(d.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan');
            $('#det_ttl').text((d.tempat_lahir || '-') + ', ' + (d.tanggal_lahir ? new Date(d.tanggal_lahir).toLocaleDateString('id-ID') : '-'));
            $('#det_kelas').text(d.class_group ? d.class_group.class_group + ' ' + d.class_group.sub_class_group : '-');
            $('#det_tahun').text(d.academic_year ? d.academic_year.academic_year : '-');
            $('#det_status').text(d.student_status ? d.student_status.student_status_name : '-');
            $('#det_asal_sekolah').text(d.asal_sekolah || '-');
            $('#det_tgl_masuk').text(d.tanggal_masuk ? new Date(d.tanggal_masuk).toLocaleDateString('id-ID') : '-');
            if (d.profile) {
                $('#det_alamat').text(d.profile.alamat || '-');
                $('#det_no_hp').text(d.profile.no_hp || '-');
                $('#det_email').text(d.profile.email || '-');
                $('#det_foto').attr('src', d.profile.foto ? '/storage/' + d.profile.foto : '').toggle(!!d.profile.foto);
            } else {
                $('#det_alamat, #det_no_hp, #det_email').text('-');
                $('#det_foto').hide();
            }
            if (d.parents) {
                $('#det_ayah').text(d.parents.father_name || '-');
                $('#det_ibu').text(d.parents.mother_name || '-');
            } else {
                $('#det_ayah, #det_ibu').text('-');
            }
            $('#btn-print-nisn').attr('onclick', `printCard(${id})`);
            $(modalDetail).modal('show');
        }).fail(() => {
            Swal.close();
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat detail siswa.' });
        });
    }

    function submitForm(originalForm) {
        $(button).prop('disabled', true);
        Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.ajax({
            url: $(originalForm).attr('action'),
            type: 'POST',
            data: new FormData(originalForm),
            dataType: 'JSON',
            contentType: false,
            cache: false,
            processData: false,
            success: function(res) {
                Swal.close();
                $(button).prop('disabled', false);
                $(modal).modal('hide');
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 2500, showConfirmButton: false });
                table.ajax.reload(null, false);
            },
            error: function(xhr) {
                Swal.close();
                $(button).prop('disabled', false);
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data.' });
            }
        });
    }

    function deleteData(url, name) {
        Swal.fire({
            title: 'Hapus Data Siswa?',
            text: 'Yakin ingin menghapus data ' + name + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (!result.isConfirmed) return;
            $.ajax({
                type: 'DELETE',
                url: url,
                success: (res) => {
                    Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 2000, showConfirmButton: false });
                    table.ajax.reload(null, false);
                },
                error: (xhr) => {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus data.' });
                }
            });
        });
    }

    function deleteSelected() {
        const ids = [];
        $('.select-row:checked').each(function() { ids.push($(this).val()); });
        if (ids.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Belum Ada Data Dipilih', text: 'Pilih minimal satu siswa terlebih dahulu.' });
            return;
        }
        Swal.fire({
            title: 'Hapus ' + ids.length + ' Siswa Terpilih?',
            text: 'Data yang dihapus akan dipindahkan ke arsip terhapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (!result.isConfirmed) return;
            $.post('{{ route("students.deleteSelected") }}', { ids: ids })
                .done((res) => {
                    Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 2000, showConfirmButton: false });
                    $('#select-all').prop('checked', false);
                    table.ajax.reload(null, false);
                })
                .fail((xhr) => {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus data terpilih.' });
                });
        });
    }

    function exportExcel() {
        window.open('{{ route("students.export_excel") }}?' + $.param({
            academic_year_id: $('#filter_academic_year').val(),
            class_group_id: $('#filter_class_group').val(),
            jenis_kelamin: $('#filter_jk').val()
        }), '_blank');
    }

    function exportPDF() {
        window.open('{{ route("students.export_pdf") }}?' + $.param({
            academic_year_id: $('#filter_academic_year').val(),
            class_group_id: $('#filter_class_group').val(),
            jenis_kelamin: $('#filter_jk').val()
        }), '_blank');
    }

    function printCard(id) {
        window.open(`{{ url('/academic/students') }}/${id}/card-pdf`, '_blank');
    }
</script>
@endpush
