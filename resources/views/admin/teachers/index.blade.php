@extends($layout)

@section('title', 'Data Guru & Staf')

@section('breadcrumb')
    <li class="breadcrumb-item active">Guru &amp; Staf</li>
@endsection

@include('includes.datatable')

@section('content')
    {{-- 1. EXECUTIVE HERO BANNER --}}
    <div class="adm-hero-banner">
        <div class="adm-hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-3 mb-lg-0">
                    <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 8px;">
                        <span class="adm-hero-pill">
                            <i class="fas fa-chalkboard-teacher"></i> Kepegawaian Madrasah
                        </span>
                        <span class="adm-hero-pill" style="color: #ffffff;">
                            <i class="fas fa-database text-warning"></i> Server-Side DataTables
                        </span>
                    </div>
                    <h2 class="font-weight-bold text-white mb-2" style="font-size: clamp(1.35rem, 2.4vw, 1.85rem);">
                        Direktori Guru &amp; Tenaga Kependidikan
                    </h2>
                    <p class="mb-0" style="color: rgba(255,255,255,0.82); max-width: 600px; font-size: 0.92rem;">
                        Kelola profil pendidik, jabatan struktural, status sertifikasi, dan data kepegawaian dengan filter cepat berbasis SQL server-side.
                    </p>
                </div>

                <div class="col-lg-5 text-lg-right">
                    <div class="d-flex flex-wrap justify-content-lg-end" style="gap: 8px;">
                        <button type="button" onclick="addForm('{{ route('teachers.store') }}')" class="adm-hero-action is-gold border-0" style="cursor: pointer;">
                            <i class="fas fa-plus-circle"></i> Tambah Guru
                        </button>
                        <button type="button" onclick="$('#importModal').modal('show')" class="adm-hero-action is-glass border-0" style="cursor: pointer;">
                            <i class="fas fa-file-import"></i> Import Excel
                        </button>
                        <a href="{{ route('teachers.download_template') }}" class="adm-hero-action is-glass">
                            <i class="fas fa-file-excel"></i> Template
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
                        <div class="adm-kpi-label">Total Pendidik &amp; Staf</div>
                        <div class="adm-kpi-value" id="statTotal">{{ number_format($stats['total'] ?? 0) }}</div>
                        <small class="text-muted">
                            <span id="statLaki">{{ number_format($stats['laki'] ?? 0) }}</span> L &bull;
                            <span id="statPerempuan">{{ number_format($stats['perempuan'] ?? 0) }}</span> P
                        </small>
                    </div>
                    <div class="adm-kpi-icon tone-emerald">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Guru Bersertifikasi</div>
                        <div class="adm-kpi-value" id="statCertified">{{ number_format($stats['certified'] ?? 0) }}</div>
                        <small class="text-muted">Pendidik tersertifikasi</small>
                    </div>
                    <div class="adm-kpi-icon tone-gold">
                        <i class="fas fa-certificate"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">TU &amp; Tendik</div>
                        <div class="adm-kpi-value" id="statTu">{{ number_format($stats['tu'] ?? 0) }}</div>
                        <small class="text-muted">Staf administrasi madrasah</small>
                    </div>
                    <div class="adm-kpi-icon tone-blue">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%); border-color: #fde68a;">
                <div class="adm-kpi-top mb-0">
                    <div style="min-width: 0;">
                        <div class="adm-kpi-label" style="color: #92400e;">Kepala Madrasah (TTD)</div>
                        @if (!empty($stats['kepala_madrasah']))
                            <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.96rem;" title="{{ $stats['kepala_madrasah']->name }}">
                                {{ $stats['kepala_madrasah']->name }}
                            </div>
                            <small class="text-muted">NIP. {{ $stats['kepala_madrasah']->nip ?? '-' }}</small>
                        @else
                            <div class="font-weight-bold text-danger small">Belum ditetapkan</div>
                            <small class="text-muted">Atur tugas tambahan</small>
                        @endif
                    </div>
                    <div class="adm-kpi-icon tone-gold">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. SERVER-SIDE DATATABLE PANEL --}}
    <div class="adm-panel">
        <div class="adm-panel-header">
            <div>
                <h5 class="adm-panel-title">
                    <i class="fas fa-table"></i> Daftar Guru &amp; Tenaga Kependidikan
                </h5>
                <small class="text-muted">Menampilkan data dengan paginasi server-side agar ringan untuk ratusan hingga ribuan pegawai.</small>
            </div>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <a href="{{ route('front.teachers') }}" target="_blank" class="btn btn-sm btn-light border rounded-lg font-weight-bold">
                    <i class="fas fa-globe mr-1" style="color: var(--adm-primary);"></i> Direktori Publik
                </a>
                <button type="button" id="btnRefreshTable" class="btn btn-sm btn-light border rounded-lg font-weight-bold" title="Muat Ulang Data">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>

        {{-- Server-Side Filter Strip --}}
        <div class="adm-filter-strip">
            <select id="filterEmployment" class="form-control form-control-sm" style="width: auto; min-width: 165px;">
                <option value="">Semua Status Pegawai</option>
                <option value="PNS">PNS / ASN</option>
                <option value="PPPK">PPPK</option>
                <option value="GTY">GTY</option>
                <option value="GTT">GTT / Honorer</option>
            </select>

            <select id="filterGender" class="form-control form-control-sm" style="width: auto; min-width: 140px;">
                <option value="">Semua Gender</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>

            <select id="filterCert" class="form-control form-control-sm" style="width: auto; min-width: 160px;">
                <option value="">Semua Sertifikasi</option>
                <option value="1">Sudah Sertifikasi</option>
                <option value="0">Belum Sertifikasi</option>
            </select>

            <select id="filterDuty" class="form-control form-control-sm" style="width: auto; min-width: 165px;">
                <option value="">Semua Kategori</option>
                <option value="struktural">Pimpinan / Struktural</option>
                <option value="tu">TU &amp; Tata Usaha</option>
            </select>

            <button type="button" id="btnResetFilter" class="btn btn-sm btn-outline-secondary rounded-lg font-weight-bold">
                <i class="fas fa-undo mr-1"></i> Reset Filter
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-modern w-100 mb-0" id="teacherTable">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Nama &amp; Kualifikasi</th>
                        <th width="180">NIP / NUPTK</th>
                        <th>Jabatan &amp; Tugas</th>
                        <th>Status &amp; Pangkat</th>
                        <th width="130" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    @include('admin.teachers.form')

    {{-- Detail Preview Modal --}}
    <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,23,42,0.22);">
                <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(135deg, var(--adm-darker), var(--adm-primary));">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="fas fa-id-card mr-2 text-warning"></i> Detail Profil Guru &amp; Staf
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center mb-4 pb-3 border-bottom" style="gap: 14px;">
                        <div class="adm-avatar-chip" id="detAvatar" style="width: 56px; height: 56px; border-radius: 16px; font-size: 1.35rem;">G</div>
                        <div>
                            <h5 class="font-weight-bold text-dark mb-1" id="detName">-</h5>
                            <div class="small text-muted" id="detSub">-</div>
                        </div>
                    </div>
                    <div class="row small">
                        <div class="col-md-6 mb-3">
                            <div class="text-muted">NIP / NUPTK</div>
                            <div class="font-weight-bold text-dark" id="detNipNuptk">-</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-muted">Status Kepegawaian &amp; Pangkat</div>
                            <div class="font-weight-bold text-dark" id="detEmployment">-</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-muted">Pendidikan Terakhir</div>
                            <div class="font-weight-bold text-dark" id="detEducation">-</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-muted">No. Telepon / WhatsApp</div>
                            <div class="font-weight-bold text-dark" id="detPhone">-</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-muted">Tempat, Tanggal Lahir</div>
                            <div class="font-weight-bold text-dark" id="detBirth">-</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="text-muted">TMT (Mulai Tugas)</div>
                            <div class="font-weight-bold text-dark" id="detTmt">-</div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted">Alamat</div>
                            <div class="font-weight-bold text-dark" id="detAddress">-</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top py-3 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 font-weight-bold" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Import Excel --}}
    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form action="{{ route('teachers.import_excel') }}" method="post" enctype="multipart/form-data" id="importForm" class="w-100">
                @csrf
                <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,23,42,0.22);">
                    <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(135deg, var(--adm-darker), var(--adm-primary));">
                        <h5 class="modal-title font-weight-bold text-white mb-0">
                            <i class="fas fa-file-import mr-2 text-warning"></i> Import Data Guru dari Excel
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="background: #f8fafc;">
                        <div class="p-3 rounded-lg mb-3 small" style="background: var(--adm-soft); border: 1px solid var(--adm-soft-border); color: var(--adm-deep);">
                            <i class="fas fa-info-circle mr-1"></i>
                            Gunakan file Excel sesuai format template resmi.
                            <a href="{{ route('teachers.download_template') }}" class="font-weight-bold ml-1" style="color: var(--adm-primary);">
                                <i class="fas fa-download mr-1"></i> Download Template
                            </a>
                        </div>
                        <div class="form-group mb-3">
                            <label for="importFile" class="small font-weight-bold text-dark">Pilih File Excel (.xlsx / .xls / .csv)</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="importFile" name="file" accept=".xlsx,.xls,.csv" required>
                                <label class="custom-file-label" for="importFile">Pilih file...</label>
                            </div>
                        </div>
                        <div class="alert alert-warning border-0 rounded-lg mb-0 small">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <strong>Catatan:</strong> Data guru yang sudah ada tidak akan ditimpa. Kolom <code>email</code> dan <code>username</code> bersifat opsional.
                        </div>
                    </div>
                    <div class="modal-footer bg-white border-top py-3 px-4">
                        <button type="button" class="btn btn-light border rounded-pill px-4 font-weight-bold" data-dismiss="modal">Batal</button>
                        <button type="submit" id="importBtn" class="btn text-white rounded-pill px-4 font-weight-bold" style="background: var(--adm-primary);">
                            <i class="fas fa-upload mr-2"></i> Import Sekarang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let table;
        const modal = '#modal-form';
        const button = '#submitBtn';

        function updateTeacherStats(stats) {
            if (!stats) return;
            $('#statTotal').text(Number(stats.total || 0).toLocaleString('id-ID'));
            $('#statLaki').text(Number(stats.laki || 0).toLocaleString('id-ID'));
            $('#statPerempuan').text(Number(stats.perempuan || 0).toLocaleString('id-ID'));
            $('#statCertified').text(Number(stats.certified || 0).toLocaleString('id-ID'));
            $('#statTu').text(Number(stats.tu || 0).toLocaleString('id-ID'));
        }

        $(function () {
            table = $('#teacherTable').DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                autoWidth: false,
                searchDelay: 450,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    processing: '<i class="fas fa-spinner fa-spin mr-2"></i> Memuat data...',
                    search: 'Cari:',
                    searchPlaceholder: 'Nama, NIP, NUPTK, jabatan...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ guru/staf',
                    infoEmpty: 'Belum ada data guru/staf',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada data yang cocok',
                    paginate: { first: 'Awal', last: 'Akhir', next: '&raquo;', previous: '&laquo;' }
                },
                ajax: {
                    url: '{{ route("teachers.data") }}',
                    data: function (d) {
                        d.employment_status = $('#filterEmployment').val();
                        d.gender = $('#filterGender').val();
                        d.certification_status = $('#filterCert').val();
                        d.duty_filter = $('#filterDuty').val();
                    },
                    dataSrc: function (json) {
                        if (json.stats) updateTeacherStats(json.stats);
                        return json.data;
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-weight-bold text-muted' },
                    { data: 'name', name: 'name' },
                    { data: 'nip', name: 'teachers.nip' },
                    { data: 'position', name: 'teachers.position' },
                    { data: 'status_kepegawaian', name: 'teachers.employment_status', searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'asc']]
            });

            // Filter listeners
            $('#filterEmployment, #filterGender, #filterCert, #filterDuty').on('change', function () {
                table.ajax.reload();
            });

            $('#btnResetFilter').on('click', function () {
                $('#filterEmployment, #filterGender, #filterCert, #filterDuty').val('');
                table.search('').ajax.reload();
            });

            $('#btnRefreshTable').on('click', function () {
                table.ajax.reload(null, false);
            });

            // Show selected filename in custom-file input
            $('#importFile').on('change', function () {
                const fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').text(fileName || 'Pilih file...');
            });

            // Form submit
            $(document).on('submit', '#teacherForm', function (e) {
                e.preventDefault();
                const rawSalary = ($('#base_salary').val() || '').replace(/\./g, '');
                $('#base_salary').val(rawSalary);
                submitForm(this);
            });

            // Auto-format Rupiah
            $(document).on('input', '#base_salary', function () {
                const val = $(this).val().replace(/[^\d]/g, '');
                if (val !== '') {
                    $(this).val(formatRibuan(val));
                }
            });
        });

        function detailForm(url) {
            $.get(url).done(function (res) {
                const d = res.data;
                $('#detAvatar').text((d.name || 'G').charAt(0).toUpperCase());
                $('#detName').text(d.name || '-');
                const sub = [d.position, d.additional_duty].filter(Boolean).join(' • ');
                $('#detSub').text(sub || 'Tenaga Pendidik / Kependidikan');
                $('#detNipNuptk').text((d.nip || '-') + ' / ' + (d.nuptk || '-'));
                $('#detEmployment').text([d.employment_status, d.rank, d.certification_status ? 'Bersertifikasi' : 'Belum Sertifikasi'].filter(Boolean).join(' • '));
                $('#detEducation').text([d.education, d.major, d.university].filter(Boolean).join(' • ') || '-');
                $('#detPhone').text(d.phone || '-');
                $('#detBirth').text([d.place_of_birth, d.date_of_birth].filter(Boolean).join(', ') || '-');
                $('#detTmt').text(d.start_date || '-');
                $('#detAddress').text(d.address || '-');
                $('#modal-detail').modal('show');
            }).fail(function () {
                Swal.fire('Gagal', 'Tidak dapat memuat detail profil guru.', 'error');
            });
        }

        function addForm(url, title = 'Tambah Guru Baru') {
            $('#teacherTab a:first').tab('show');
            $(modal).modal('show');
            $(`${modal} .modal-title`).text(title);
            $(`${modal} #teacherForm`).attr('action', url);
            $(`${modal} [name=_method]`).val('post');
            resetForm(`${modal} #teacherForm`);
        }

        function editForm(url, title = 'Edit Data Guru') {
            Swal.fire({ title: 'Memuat...', didOpen: () => Swal.showLoading() });
            $.get(url).done(function (res) {
                Swal.close();
                $('#teacherTab a:first').tab('show');
                $(modal).modal('show');
                $(`${modal} .modal-title`).text(title);
                $(`${modal} #teacherForm`).attr('action', url);
                $(`${modal} [name=_method]`).val('put');
                resetForm(`${modal} #teacherForm`);
                loopForm(res.data);

                $(`${modal} [name=gender]`).val(res.data.gender).trigger('change');
                $(`${modal} [name=employment_status]`).val(res.data.employment_status).trigger('change');
                $(`${modal} [name=position]`).val(res.data.position).trigger('change');
                $(`${modal} [name=additional_duty]`).val(res.data.additional_duty).trigger('change');
                $(`${modal} [name=certification_status]`).val(res.data.certification_status ? '1' : '0').trigger('change');
                $(`${modal} [name=education]`).val(res.data.education).trigger('change');

                if (res.data.base_salary) {
                    $('#base_salary').val(formatRibuan(String(res.data.base_salary)));
                }
            }).fail(function () {
                Swal.close();
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data guru.' });
            });
        }

        function formatRibuan(str) {
            return String(str).replace(/[^\d]/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function submitForm(originalForm) {
            $(button).prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...');
            Swal.fire({ title: 'Menyimpan Data...', didOpen: () => Swal.showLoading() });
            $.ajax({
                url: $(originalForm).attr('action'),
                type: 'POST',
                data: new FormData(originalForm),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function (res) {
                    Swal.close();
                    $(modal).modal('hide');
                    if (res.stats) updateTeacherStats(res.stats);
                    table.ajax.reload(null, false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Disimpan',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function (xhr) {
                    Swal.close();
                    let msg = 'Terjadi kesalahan pada server.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).map(e => e[0]).join('<br>');
                    }
                    Swal.fire({ icon: 'error', title: 'Gagal!', html: msg });
                },
                complete: function () {
                    $(button).prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Simpan Data');
                }
            });
        }

        function deleteData(url, name) {
            Swal.fire({
                title: 'Hapus Guru / Staf?',
                text: 'Yakin ingin menghapus data ' + name + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Hapus'
            }).then(function (result) {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Menghapus...', didOpen: () => Swal.showLoading() });
                    $.ajax({
                        type: 'DELETE',
                        url: url,
                        success: function (res) {
                            if (res.stats) updateTeacherStats(res.stats);
                            table.ajax.reload(null, false);
                            Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1800, showConfirmButton: false });
                        },
                        error: function () {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghapus data.' });
                        }
                    });
                }
            });
        }

        $(document).on('submit', '#importForm', function (e) {
            e.preventDefault();
            $('#importBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Mengimport...');
            Swal.fire({ title: 'Mengimport Data...', text: 'Mohon tunggu sebentar.', didOpen: () => Swal.showLoading() });
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: new FormData(this),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function (res) {
                    Swal.close();
                    $('#importModal').modal('hide');
                    $('#importForm')[0].reset();
                    $('.custom-file-label').text('Pilih file...');
                    if (res.stats) updateTeacherStats(res.stats);
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Import Berhasil', text: res.message, timer: 2500, showConfirmButton: false });
                },
                error: function (xhr) {
                    Swal.close();
                    const msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat import.';
                    Swal.fire({ icon: 'error', title: 'Import Gagal', html: msg });
                },
                complete: function () {
                    $('#importBtn').prop('disabled', false).html('<i class="fas fa-upload mr-2"></i> Import Sekarang');
                }
            });
        });
    </script>
@endpush
