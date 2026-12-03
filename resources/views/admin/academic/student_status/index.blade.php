@extends($layout)

@section('title', 'Status Peserta Didik')
@section('subtitle', 'Akademik')

@section('content')
<div class="adm-hero-banner mb-4">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between" style="gap: 1rem;">
        <div>
            <div class="adm-hero-pill">
                <i class="fas fa-user-tag"></i> Master Data Akademik &bull; Server-Side
            </div>
            <h1 class="adm-hero-title">Manajemen Status Peserta Didik</h1>
            <p class="adm-hero-sub">
                Kelola kategori status akademik siswa (Aktif, Lulus, Mutasi, Mengundurkan Diri, dll.) secara terpusat dan terstruktur.
            </p>
        </div>
        @can('class-group.create')
        <div class="d-flex flex-wrap align-items-center" style="gap: 0.55rem;">
            <button type="button" onclick="addForm(`{{ route('student-status.store') }}`)" class="adm-hero-action primary">
                <i class="fas fa-plus-circle"></i> Tambah Status
            </button>
            <button type="button" onclick="confirmImport()" class="adm-hero-action">
                <i class="fas fa-file-excel"></i> Import Excel
            </button>
        </div>
        @endcan
    </div>
</div>

{{-- EXECUTIVE KPI CARDS --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Total Kategori Status</div>
                    <div class="adm-kpi-value" id="kpiTotalStatuses">{{ number_format($totalStatuses) }}</div>
                    <div class="adm-kpi-sub">Master status terdaftar</div>
                </div>
                <div class="adm-kpi-icon emerald">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Status Aktif Digunakan</div>
                    <div class="adm-kpi-value" id="kpiUsedStatuses">{{ number_format($usedStatuses) }}</div>
                    <div class="adm-kpi-sub">Terhubung pada data siswa</div>
                </div>
                <div class="adm-kpi-icon blue">
                    <i class="fas fa-link"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Total Populasi Siswa</div>
                    <div class="adm-kpi-value">{{ number_format($totalStudents) }}</div>
                    <div class="adm-kpi-sub">Seluruh catatan peserta didik</div>
                </div>
                <div class="adm-kpi-icon amber">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MAIN DATA PANEL --}}
<div class="adm-panel">
    <div class="adm-panel-header">
        <div>
            <h5 class="adm-panel-title">Daftar Kategori Status Siswa</h5>
            <p class="adm-panel-sub">Menampilkan jumlah peserta didik yang terasosiasi pada setiap status secara realtime</p>
        </div>
        @can('class-group.create')
        <button type="button" onclick="addForm(`{{ route('student-status.store') }}`)" class="btn btn-adm-primary btn-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Status
        </button>
        @endcan
    </div>
    <div class="adm-panel-body">
        <div class="table-responsive">
            <table class="table table-modern mb-0" id="statusTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th width="64" class="text-center">No</th>
                        <th>Nama Status</th>
                        <th width="180">Jumlah Siswa</th>
                        <th width="150">Dibuat</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@include('admin.academic.student_status.form')
@include('admin.academic.student_status.import-excel')
@endsection

@include('includes.datatable')

@push('scripts')
<script>
    let table;
    const modal = '#modal-form';
    const importExcel = '#importExcelModal';
    const button = '#submitBtn';

    $(function() {
        table = $('#statusTable').DataTable({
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
                searchPlaceholder: 'Cari nama status...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ status',
                infoEmpty: 'Tidak ada data status',
                infoFiltered: '(difilter dari _MAX_ total status)',
                zeroRecords: 'Data status tidak ditemukan',
                processing: '<span class="text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data...</span>',
                paginate: { previous: '&laquo;', next: '&raquo;' }
            },
            ajax: { url: '{{ route("student-status.data") }}' },
            columns: [
                { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false, className: 'text-center font-weight-bold text-muted' },
                { data: 'status_display', name: 'student_status_name' },
                { data: 'students_badge', name: 'students_count', searchable: false },
                { data: 'created_label', name: 'created_at', searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ]
        });

        table.on('xhr.dt', function(e, settings, json) {
            if (json && json.stats) {
                $('#kpiTotalStatuses').text(Number(json.stats.total || 0).toLocaleString('id-ID'));
                $('#kpiUsedStatuses').text(Number(json.stats.used || 0).toLocaleString('id-ID'));
            }
        });
    });

    function addForm(url, title = 'Tambah Status Baru') {
        $(modal).modal('show');
        $(`${modal} .modal-title`).html('<i class="fas fa-user-tag mr-2"></i>' + title);
        $(`${modal} form`).attr('action', url);
        $(`${modal} [name=_method]`).val('post');
        resetForm(`${modal} form`);
        $(button).prop('disabled', false);
    }

    function editForm(url, title = 'Edit Status Siswa') {
        Swal.fire({ title: 'Memuat...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.get(url).done(res => {
            Swal.close();
            $(modal).modal('show');
            $(`${modal} .modal-title`).html('<i class="fas fa-edit mr-2"></i>' + title);
            $(`${modal} form`).attr('action', url);
            $(`${modal} [name=_method]`).val('put');
            resetForm(`${modal} form`);
            $(button).prop('disabled', false);
            loopForm(res.data);
        }).fail(err => {
            Swal.close();
            Swal.fire({ icon: 'error', title: 'Gagal', text: err.responseJSON?.message || 'Gagal memuat data.' });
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
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                table.ajax.reload(null, false);
            },
            error: function(xhr) {
                Swal.close();
                $(button).prop('disabled', false);
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan.' });
                if (xhr.status === 422 && xhr.responseJSON?.errors) loopErrors(xhr.responseJSON.errors);
            }
        });
    }

    function deleteData(url, name) {
        Swal.fire({
            title: 'Hapus Status?',
            text: 'Yakin ingin menghapus status "' + name + '"?',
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
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1800, showConfirmButton: false });
                },
                error: (xhr) => {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus status.' });
                }
            });
        });
    }

    function confirmImport() {
        $(importExcel).modal('show');
    }
</script>
@endpush
