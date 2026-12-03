@extends('layouts.app')

@section('title', 'Indikator PKG')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('performance.index') }}">E-Kinerja &amp; PKG</a></li>
    <li class="breadcrumb-item active">Indikator PKG</li>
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
                            <i class="fas fa-tasks"></i> Instrumen PKG
                        </span>
                        <span class="adm-hero-pill" style="color: #ffffff;">
                            <i class="fas fa-database text-warning"></i> Server-Side DataTables
                        </span>
                    </div>
                    <h2 class="font-weight-bold text-white mb-2" style="font-size: clamp(1.35rem, 2.4vw, 1.85rem);">
                        Manajemen Indikator Penilaian Kinerja
                    </h2>
                    <p class="mb-0" style="color: rgba(255,255,255,0.82); max-width: 600px; font-size: 0.92rem;">
                        Atur bank indikator kompetensi Pedagogik, Kepribadian, Sosial, dan Profesional melalui input manual maupun import Excel.
                    </p>
                </div>

                <div class="col-lg-5 text-lg-right">
                    <div class="d-flex flex-wrap justify-content-lg-end" style="gap: 8px;">
                        <button type="button" class="adm-hero-action is-gold border-0" data-toggle="modal" data-target="#modalAddIndicator" style="cursor: pointer;">
                            <i class="fas fa-plus-circle"></i> Tambah Indikator
                        </button>
                        <button type="button" class="adm-hero-action is-glass border-0" data-toggle="modal" data-target="#modalImportIndicator" style="cursor: pointer;">
                            <i class="fas fa-file-import"></i> Import Excel
                        </button>
                        <a href="{{ route('performance.index') }}" class="adm-hero-action is-glass">
                            <i class="fas fa-arrow-left"></i> Peringkat PKG
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. KPI SUMMARY CARDS --}}
    <div class="row mb-2">
        <div class="col-md-4 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Total Indikator</div>
                        <div class="adm-kpi-value" id="statIndTotal">{{ number_format($stats['total'] ?? 0) }}</div>
                        <small class="text-muted">Butir instrumen aktif</small>
                    </div>
                    <div class="adm-kpi-icon tone-emerald">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Jumlah Kategori</div>
                        <div class="adm-kpi-value" id="statIndCategories">{{ number_format($stats['categories'] ?? 0) }}</div>
                        <small class="text-muted">Aspek kompetensi penilaian</small>
                    </div>
                    <div class="adm-kpi-icon tone-blue">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top mb-0">
                    <div>
                        <div class="adm-kpi-label">Rata-rata Bobot</div>
                        <div class="adm-kpi-value" id="statIndAvgWeight">{{ $stats['avg_weight'] ?? 0 }}</div>
                        <small class="text-muted">Skala bobot 1 &ndash; 5</small>
                    </div>
                    <div class="adm-kpi-icon tone-gold">
                        <i class="fas fa-balance-scale"></i>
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
                    <i class="fas fa-list-check"></i> Bank Indikator Penilaian (Server-Side)
                </h5>
                <small class="text-muted">Pencarian, filter kategori, dan paginasi diproses di server SQL sehingga siap menampung ribuan butir indikator.</small>
            </div>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <a href="{{ route('performance.indicators.template') }}" class="btn btn-sm btn-light border rounded-lg font-weight-bold">
                    <i class="fas fa-download mr-1" style="color: var(--adm-primary);"></i> Template Excel
                </a>
                <button type="button" id="btnRefreshIndicators" class="btn btn-sm btn-light border rounded-lg font-weight-bold" title="Muat Ulang">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>

        {{-- Filter Strip --}}
        <div class="adm-filter-strip">
            <select id="filterIndCategory" class="form-control form-control-sm" style="width: auto; min-width: 175px;">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>

            <select id="filterIndRole" class="form-control form-control-sm" style="width: auto; min-width: 150px;">
                <option value="">Semua Target Role</option>
                <option value="guru">Guru</option>
                <option value="tendik">Tendik</option>
                <option value="all">Semua</option>
            </select>

            <select id="filterIndWeight" class="form-control form-control-sm" style="width: auto; min-width: 130px;">
                <option value="">Semua Bobot</option>
                @for ($w = 1; $w <= 5; $w++)
                    <option value="{{ $w }}">Bobot {{ $w }}</option>
                @endfor
            </select>

            <button type="button" id="btnResetIndFilter" class="btn btn-sm btn-outline-secondary rounded-lg font-weight-bold">
                <i class="fas fa-undo mr-1"></i> Reset Filter
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-modern w-100 mb-0" id="indicatorsTable">
                <thead>
                    <tr>
                        <th width="55" class="text-center">No</th>
                        <th width="180">Kategori</th>
                        <th>Indikator / Pertanyaan Penilaian</th>
                        <th width="90" class="text-center">Bobot</th>
                        <th width="115" class="text-center">Target</th>
                        <th width="85" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- MODAL TAMBAH INDIKATOR MANUAL --}}
    <div class="modal fade" id="modalAddIndicator" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form id="formAddIndicator" class="w-100">
                @csrf
                <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,23,42,0.22);">
                    <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(135deg, var(--adm-darker), var(--adm-primary));">
                        <h5 class="modal-title font-weight-bold text-white mb-0">
                            <i class="fas fa-plus-circle mr-2 text-warning"></i> Tambah Indikator PKG
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="background: #f8fafc;">
                        <div class="form-group mb-3">
                            <label for="indCategoryInput" class="small font-weight-bold text-dark">Kategori Kompetensi <span class="text-danger">*</span></label>
                            <input type="text" name="category" id="indCategoryInput" list="categorySuggestions"
                                   class="form-control" style="border-radius: 11px; height: 44px; font-weight: 600;"
                                   placeholder="Misal: Pedagogik, Kepribadian, Sosial, Profesional" required>
                            <datalist id="categorySuggestions">
                                <option value="Pedagogik">
                                <option value="Kepribadian">
                                <option value="Sosial">
                                <option value="Profesional">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}">
                                @endforeach
                            </datalist>
                        </div>

                        <div class="form-group mb-3">
                            <label for="indTextInput" class="small font-weight-bold text-dark">Teks Indikator / Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="indicator_text" id="indTextInput" rows="4" class="form-control"
                                      style="border-radius: 11px; padding: 12px 14px;"
                                      placeholder="Tuliskan indikator penilaian kinerja secara jelas..." required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group mb-0">
                                    <label for="indWeightInput" class="small font-weight-bold text-dark">Bobot (1-5)</label>
                                    <input type="number" name="weight" id="indWeightInput" class="form-control"
                                           value="1" min="1" max="5" style="border-radius: 11px; height: 44px; font-weight: 700;">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group mb-0">
                                    <label for="indRoleInput" class="small font-weight-bold text-dark">Target Role</label>
                                    <select name="target_role" id="indRoleInput" class="form-control" style="border-radius: 11px; height: 44px; font-weight: 600;">
                                        <option value="guru">Guru</option>
                                        <option value="tendik">Tendik</option>
                                        <option value="all">Semua</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-white border-top py-3 px-4">
                        <button type="button" class="btn btn-light border rounded-pill px-4 font-weight-bold" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn text-white rounded-pill px-4 font-weight-bold" id="btnAddSubmit" style="background: var(--adm-primary);">
                            <i class="fas fa-save mr-1"></i> Simpan Indikator
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL IMPORT EXCEL --}}
    <div class="modal fade" id="modalImportIndicator" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form id="formImportIndicator" enctype="multipart/form-data" class="w-100">
                @csrf
                <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden; box-shadow: 0 24px 60px rgba(15,23,42,0.22);">
                    <div class="modal-header text-white border-0 py-3 px-4" style="background: linear-gradient(135deg, var(--adm-darker), var(--adm-primary));">
                        <h5 class="modal-title font-weight-bold text-white mb-0">
                            <i class="fas fa-file-excel mr-2 text-warning"></i> Import Indikator dari Excel
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4" style="background: #f8fafc;">
                        <div class="p-3 rounded-lg mb-3 small" style="background: var(--adm-soft); border: 1px solid var(--adm-soft-border); color: var(--adm-deep);">
                            <i class="fas fa-info-circle mr-1"></i>
                            Kolom Excel: <strong>kategori</strong>, <strong>indikator</strong>, <strong>bobot</strong>, <strong>target_role</strong>. Data duplikat otomatis dilewati.
                            <div class="mt-2">
                                <a href="{{ route('performance.indicators.template') }}" class="font-weight-bold" style="color: var(--adm-primary);">
                                    <i class="fas fa-download mr-1"></i> Download Template Excel
                                </a>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label for="importFile" class="small font-weight-bold text-dark">Pilih File (.xlsx / .xls / .csv)</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="importFile" name="file" accept=".xlsx,.xls,.csv" required>
                                <label class="custom-file-label" for="importFile">Pilih file...</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-white border-top py-3 px-4">
                        <button type="button" class="btn btn-light border rounded-pill px-4 font-weight-bold" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn text-white rounded-pill px-4 font-weight-bold" id="btnImportSubmit" style="background: var(--adm-primary);">
                            <i class="fas fa-upload mr-1"></i> Import Sekarang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let indTable;

        function updateIndicatorStats(stats) {
            if (!stats) return;
            $('#statIndTotal').text(Number(stats.total || 0).toLocaleString('id-ID'));
            $('#statIndCategories').text(Number(stats.categories || 0).toLocaleString('id-ID'));
            $('#statIndAvgWeight').text(stats.avg_weight || 0);
        }

        function syncCategoryFilter(categories) {
            if (!Array.isArray(categories)) return;
            const sel = $('#filterIndCategory');
            const currentVal = sel.val();
            let options = '<option value="">Semua Kategori</option>';
            categories.forEach(function (c) {
                const escaped = $('<div>').text(c).html();
                options += `<option value="${escaped}" ${currentVal === c ? 'selected' : ''}>${escaped}</option>`;
            });
            sel.html(options);
        }

        $(function () {
            indTable = $('#indicatorsTable').DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                autoWidth: false,
                searchDelay: 450,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    processing: '<i class="fas fa-spinner fa-spin mr-2"></i> Memuat indikator...',
                    search: 'Cari:',
                    searchPlaceholder: 'Cari teks indikator atau kategori...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ indikator',
                    infoEmpty: 'Belum ada indikator penilaian',
                    infoFiltered: '(disaring dari _MAX_ total indikator)',
                    zeroRecords: 'Tidak ada indikator yang cocok',
                    paginate: { first: 'Awal', last: 'Akhir', next: '&raquo;', previous: '&laquo;' }
                },
                ajax: {
                    url: '{{ route('performance.indicators.data') }}',
                    data: function (d) {
                        d.category = $('#filterIndCategory').val();
                        d.target_role = $('#filterIndRole').val();
                        d.weight = $('#filterIndWeight').val();
                    },
                    dataSrc: function (json) {
                        if (json.stats) updateIndicatorStats(json.stats);
                        if (json.categories) syncCategoryFilter(json.categories);
                        return json.data;
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-weight-bold text-muted' },
                    { data: 'category', name: 'category' },
                    { data: 'indicator_text', name: 'indicator_text' },
                    { data: 'weight', name: 'weight', searchable: false, className: 'text-center' },
                    { data: 'target_role', name: 'target_role', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                order: [[1, 'asc']]
            });

            // Filters
            $('#filterIndCategory, #filterIndRole, #filterIndWeight').on('change', function () {
                indTable.ajax.reload();
            });

            $('#btnResetIndFilter').on('click', function () {
                $('#filterIndCategory, #filterIndRole, #filterIndWeight').val('');
                indTable.search('').ajax.reload();
            });

            $('#btnRefreshIndicators').on('click', function () {
                indTable.ajax.reload(null, false);
            });

            // File label
            $('#importFile').on('change', function () {
                const fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').text(fileName || 'Pilih file...');
            });

            // Add manual indicator
            $('#formAddIndicator').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btnAddSubmit');
                const orig = btn.html();
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

                $.ajax({
                    url: '{{ route('performance.indicators.store-single') }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function (res) {
                        $('#modalAddIndicator').modal('hide');
                        $('#formAddIndicator')[0].reset();
                        if (res.stats) updateIndicatorStats(res.stats);
                        indTable.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1600, showConfirmButton: false });
                    },
                    error: function (err) {
                        Swal.fire('Gagal', err.responseJSON?.message || 'Gagal menyimpan indikator.', 'error');
                    },
                    complete: function () {
                        btn.prop('disabled', false).html(orig);
                    }
                });
            });

            // Import Excel
            $('#formImportIndicator').on('submit', function (e) {
                e.preventDefault();
                const btn = $('#btnImportSubmit');
                const orig = btn.html();
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mengimport...');

                $.ajax({
                    url: '{{ route('performance.indicators.import') }}',
                    type: 'POST',
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    success: function (res) {
                        $('#modalImportIndicator').modal('hide');
                        $('#formImportIndicator')[0].reset();
                        $('.custom-file-label').text('Pilih file...');
                        if (res.stats) updateIndicatorStats(res.stats);
                        indTable.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Import Berhasil', text: res.message, timer: 2400, showConfirmButton: false });
                    },
                    error: function (err) {
                        Swal.fire('Import Gagal', err.responseJSON?.message || 'Terjadi kesalahan saat import.', 'error');
                    },
                    complete: function () {
                        btn.prop('disabled', false).html(orig);
                    }
                });
            });

            // Delete indicator
            $(document).on('click', '.btn-delete-indicator', function () {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Hapus Indikator?',
                    text: 'Indikator ini akan dihapus permanen dari bank instrumen PKG.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    cancelButtonText: 'Batal',
                    confirmButtonText: 'Ya, Hapus'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url('admin/performance/indicators') }}/' + id,
                            type: 'DELETE',
                            data: { _token: '{{ csrf_token() }}' },
                            success: function (res) {
                                if (res.stats) updateIndicatorStats(res.stats);
                                indTable.ajax.reload(null, false);
                                Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1500, showConfirmButton: false });
                            },
                            error: function (err) {
                                Swal.fire('Gagal', err.responseJSON?.message || 'Gagal menghapus indikator.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
