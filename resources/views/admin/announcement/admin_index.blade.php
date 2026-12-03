@extends('layouts.app')

@section('title', 'Pusat Siaran Pengumuman')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Pengumuman Madrasah</li>
@endsection

@include('includes.datatable')

@section('content')
    {{-- 1. EXECUTIVE HERO BANNER --}}
    <div class="adm-hero-banner">
        <div class="adm-hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 8px;">
                        <span class="adm-hero-pill">
                            <i class="fas fa-bullhorn"></i> Broadcasting System
                        </span>
                        <span class="adm-hero-pill" style="color: #ffffff;">
                            <i class="fas fa-database text-warning"></i> Server-Side DataTables
                        </span>
                    </div>
                    <h2 class="font-weight-bold text-white mb-2" style="font-size: clamp(1.35rem, 2.4vw, 1.85rem);">
                        Pusat Siaran Pengumuman Madrasah
                    </h2>
                    <p class="mb-0" style="color: rgba(255,255,255,0.82); max-width: 640px; font-size: 0.92rem;">
                        Kelola, filter, dan siarkan pengumuman resmi untuk Guru, Siswa, maupun seluruh civitas akademika secara cepat dan terukur.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-right">
                    <button type="button" onclick="addForm()" class="adm-hero-action is-gold border-0" style="cursor: pointer;">
                        <i class="fas fa-plus-circle"></i> Buat Pengumuman Baru
                    </button>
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
                        <div class="adm-kpi-label">Total Pengumuman</div>
                        <div class="adm-kpi-value" id="statTotal">{{ number_format($stats['total'] ?? 0) }}</div>
                    </div>
                    <div class="adm-kpi-icon tone-emerald">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Tayang / Aktif</div>
                        <div class="adm-kpi-value" id="statActive">{{ number_format($stats['active'] ?? 0) }}</div>
                    </div>
                    <div class="adm-kpi-icon tone-blue">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Draf / Nonaktif</div>
                        <div class="adm-kpi-value" id="statDraft">{{ number_format($stats['draft'] ?? 0) }}</div>
                    </div>
                    <div class="adm-kpi-icon tone-gold">
                        <i class="fas fa-pause-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Total Dibaca</div>
                        <div class="adm-kpi-value" id="statReads">{{ number_format($stats['reads'] ?? 0) }}</div>
                    </div>
                    <div class="adm-kpi-icon tone-violet">
                        <i class="far fa-eye"></i>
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
                    <i class="fas fa-list-ul"></i> Arsip Pengumuman Resmi
                </h5>
                <small class="text-muted">Pencarian, pengurutan, dan paginasi diproses langsung di server SQL untuk performa ringan.</small>
            </div>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <button type="button" id="btnRefreshTable" class="btn btn-sm btn-light border rounded-lg font-weight-bold" title="Muat Ulang Data">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <button type="button" onclick="addForm()" class="btn btn-sm font-weight-bold text-white rounded-lg px-3 py-2" style="background: var(--adm-primary);">
                    <i class="fas fa-plus mr-1"></i> Tambah Siaran
                </button>
            </div>
        </div>

        {{-- Filter Strip --}}
        <div class="adm-filter-strip">
            <div class="d-flex align-items-center" style="gap: 6px;">
                <label for="filterType" class="small font-weight-bold text-muted mb-0">Audiens:</label>
                <select id="filterType" class="form-control form-control-sm" style="width: auto; min-width: 150px;">
                    <option value="">Semua Audiens</option>
                    <option value="Umum">Umum (Semua)</option>
                    <option value="Guru">Khusus Guru &amp; Staf</option>
                    <option value="Siswa">Khusus Siswa &amp; Wali</option>
                </select>
            </div>

            <div class="d-flex align-items-center" style="gap: 6px;">
                <label for="filterStatus" class="small font-weight-bold text-muted mb-0">Status:</label>
                <select id="filterStatus" class="form-control form-control-sm" style="width: auto; min-width: 145px;">
                    <option value="">Semua Status</option>
                    <option value="1">Aktif (Tayang)</option>
                    <option value="0">Draf (Nonaktif)</option>
                </select>
            </div>

            <button type="button" id="btnResetFilter" class="btn btn-sm btn-outline-secondary rounded-lg font-weight-bold">
                <i class="fas fa-undo mr-1"></i> Reset Filter
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-modern w-100 mb-0" id="announcement-table">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Judul &amp; Cuplikan Pengumuman</th>
                        <th width="145" class="text-center">Audiens</th>
                        <th width="115" class="text-center">Status</th>
                        <th width="95" class="text-center">Dibaca</th>
                        <th width="140">Tanggal Terbit</th>
                        <th width="125" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Create / Edit Modal --}}
    @include('admin.announcement.form')

    {{-- Preview Modal --}}
    <div class="modal fade" id="modal-preview" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,23,42,0.2);">
                <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(135deg, var(--adm-darker), var(--adm-primary));">
                    <h5 class="modal-title font-weight-bold text-white mb-0">
                        <i class="fas fa-eye mr-2 text-warning"></i> Pratinjau Pengumuman
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 8px;" id="previewBadges"></div>
                    <h4 class="font-weight-bold text-dark mb-2" id="previewTitle">-</h4>
                    <div class="small text-muted mb-3 pb-3 border-bottom" id="previewMeta">-</div>
                    <div id="previewContent" class="text-dark" style="line-height: 1.75; font-size: 0.95rem;"></div>
                </div>
                <div class="modal-footer bg-light border-top py-3 px-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 font-weight-bold" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let table;

        function updateStatsCards(stats) {
            if (!stats) return;
            $('#statTotal').text(Number(stats.total || 0).toLocaleString('id-ID'));
            $('#statActive').text(Number(stats.active || 0).toLocaleString('id-ID'));
            $('#statDraft').text(Number(stats.draft || 0).toLocaleString('id-ID'));
            $('#statReads').text(Number(stats.reads || 0).toLocaleString('id-ID'));
        }

        $(function () {
            table = $('#announcement-table').DataTable({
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
                    searchPlaceholder: 'Judul atau isi pengumuman...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ pengumuman',
                    infoEmpty: 'Belum ada data pengumuman',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada pengumuman yang cocok',
                    paginate: { first: 'Awal', last: 'Akhir', next: '&raquo;', previous: '&laquo;' }
                },
                ajax: {
                    url: '{{ route('announcements.data') }}',
                    data: function (d) {
                        d.type = $('#filterType').val();
                        d.is_active = $('#filterStatus').val();
                    },
                    dataSrc: function (json) {
                        if (json.stats) updateStatsCards(json.stats);
                        return json.data;
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-weight-bold text-muted' },
                    { data: 'title', name: 'title' },
                    { data: 'type', name: 'announcements.type', className: 'text-center' },
                    { data: 'is_active', name: 'announcements.is_active', className: 'text-center' },
                    { data: 'reads_badge', name: 'reads_count', searchable: false, className: 'text-center' },
                    { data: 'created_at', name: 'announcements.created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[5, 'desc']]
            });

            // Filter listeners
            $('#filterType, #filterStatus').on('change', function () {
                table.ajax.reload();
            });

            $('#btnResetFilter').on('click', function () {
                $('#filterType').val('');
                $('#filterStatus').val('');
                table.search('').ajax.reload();
            });

            $('#btnRefreshTable').on('click', function () {
                table.ajax.reload(null, false);
            });

            // Form Submit (Create & Update)
            $(document).on('submit', '#modal-form form', function (e) {
                e.preventDefault();
                const id = $('#id').val();
                const url = id ? '{{ url('admin/announcements') }}/' + id : '{{ route('announcements.store') }}';
                const method = id ? 'PUT' : 'POST';
                const btn = $(this).find('button[type="submit"]');
                const origHtml = btn.html();

                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...');

                $.ajax({
                    url: url,
                    type: method,
                    data: $(this).serialize(),
                    success: function (response) {
                        $('#modal-form').modal('hide');
                        if (response.stats) updateStatsCards(response.stats);
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            timer: 1800,
                            showConfirmButton: false
                        });
                    },
                    error: function (xhr) {
                        let message = xhr.responseJSON?.message || 'Terjadi kesalahan sistem.';
                        if (xhr.responseJSON?.errors) {
                            message = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        }
                        Swal.fire({ icon: 'error', title: 'Gagal Menyimpan', html: message });
                    },
                    complete: function () {
                        btn.prop('disabled', false).html(origHtml);
                    }
                });
                return false;
            });
        });

        function addForm() {
            $('#modal-form').modal('show');
            $('#modal-form .modal-title-text').text('Buat Pengumuman Baru');
            $('#modal-form form')[0].reset();
            $('#modal-form [name=_method]').val('post');
            $('#id').val('');
            $('#type').val('Umum');
            $('#is_active').val('1');
        }

        function editForm(url) {
            $('#modal-form').modal('show');
            $('#modal-form .modal-title-text').text('Edit Pengumuman');
            $('#modal-form form')[0].reset();
            $('#modal-form [name=_method]').val('put');

            $.get(url).done(function (response) {
                const data = response.data;
                $('#id').val(data.id);
                $('#title').val(data.title);
                $('#type').val(data.type);
                $('#content').val(data.content);
                $('#is_active').val(data.is_active ? '1' : '0');
            }).fail(function () {
                $('#modal-form').modal('hide');
                Swal.fire('Gagal', 'Tidak dapat mengambil data pengumuman.', 'error');
            });
        }

        function previewItem(url) {
            $.get(url).done(function (response) {
                const d = response.data;
                const statusBadge = d.is_active
                    ? '<span class="badge badge-pill px-3 py-1" style="background:#dcfce7;color:#166534;">Aktif</span>'
                    : '<span class="badge badge-pill px-3 py-1" style="background:#f1f5f9;color:#475569;">Draf</span>';
                const typeBadge = '<span class="badge badge-pill px-3 py-1" style="background:var(--adm-soft);color:var(--adm-primary);"><i class="fas fa-users mr-1"></i> ' + $('<div>').text(d.type).html() + '</span>';
                const readsBadge = '<span class="badge badge-light border px-3 py-1"><i class="far fa-eye mr-1"></i> ' + (d.reads_count || 0) + ' dibaca</span>';

                $('#previewBadges').html(typeBadge + statusBadge + readsBadge);
                $('#previewTitle').text(d.title);
                const createdStr = d.created_at ? new Date(d.created_at).toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'short' }) : '-';
                $('#previewMeta').html('<i class="fas fa-user mr-1"></i> ' + $('<div>').text(d.user?.name || 'Admin').html() + ' &bull; <i class="far fa-calendar-alt ml-2 mr-1"></i> ' + createdStr);
                $('#previewContent').html(d.content || '<span class="text-muted">-</span>');
                $('#modal-preview').modal('show');
            }).fail(function () {
                Swal.fire('Gagal', 'Tidak dapat memuat pratinjau pengumuman.', 'error');
            });
        }

        function deleteData(url) {
            Swal.fire({
                title: 'Hapus Pengumuman?',
                text: 'Pengumuman ini akan dihapus permanen dan tidak dapat dilihat lagi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: { '_token': '{{ csrf_token() }}', '_method': 'delete' }
                    }).done(function (response) {
                        if (response.stats) updateStatsCards(response.stats);
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }).fail(function () {
                        Swal.fire('Gagal', 'Tidak dapat menghapus pengumuman.', 'error');
                    });
                }
            });
        }
    </script>
@endpush
