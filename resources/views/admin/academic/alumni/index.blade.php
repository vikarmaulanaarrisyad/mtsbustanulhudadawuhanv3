@extends($layout)

@section('title', 'Data Alumni')
@section('subtitle', 'Akademik')

@section('content')
<div class="adm-hero-banner mb-4">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between" style="gap: 1rem;">
        <div>
            <div class="adm-hero-pill">
                <i class="fas fa-user-graduate"></i> Arsip Kelulusan &bull; Server-Side
            </div>
            <h1 class="adm-hero-title">Database Alumni Madrasah</h1>
            <p class="adm-hero-sub">
                Pantau riwayat kelulusan, cetak Surat Keterangan Lulus (SKL), dan telusuri jejak alumni lintas angkatan secara instan.
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 0.55rem;">
            <a href="{{ route('students.index') }}" class="adm-hero-action">
                <i class="fas fa-user-friends"></i> Data Siswa Aktif
            </a>
        </div>
    </div>
</div>

{{-- EXECUTIVE KPI CARDS --}}
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 col-6 mb-3 mb-xl-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Total Alumni</div>
                    <div class="adm-kpi-value" id="kpiTotalAlumni">{{ number_format($totalAlumni) }}</div>
                    <div class="adm-kpi-sub">Sesuai filter aktif</div>
                </div>
                <div class="adm-kpi-icon emerald">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-6 mb-3 mb-xl-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Alumni Putra</div>
                    <div class="adm-kpi-value" id="kpiMaleAlumni">{{ number_format($maleAlumni) }}</div>
                    <div class="adm-kpi-sub">Laki-laki</div>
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
                    <div class="adm-kpi-label">Alumni Putri</div>
                    <div class="adm-kpi-value" id="kpiFemaleAlumni">{{ number_format($femaleAlumni) }}</div>
                    <div class="adm-kpi-sub">Perempuan</div>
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
                    <div class="adm-kpi-label">Jumlah Angkatan</div>
                    <div class="adm-kpi-value" id="kpiCohorts">{{ number_format($totalCohorts) }}</div>
                    <div class="adm-kpi-sub">Tahun kelulusan tercatat</div>
                </div>
                <div class="adm-kpi-icon amber">
                    <i class="fas fa-award"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MAIN DATA PANEL --}}
<div class="adm-panel">
    <div class="adm-panel-header">
        <div>
            <h5 class="adm-panel-title">Direktori Alumni Lulusan</h5>
            <p class="adm-panel-sub">Pencarian mendukung Nama Lengkap, NIS, NISN, dan Nomor Ijazah dengan paginasi server-side</p>
        </div>
    </div>

    <div class="adm-filter-strip">
        <div class="row align-items-end">
            <div class="col-md-5 mb-2 mb-md-0">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Angkatan / Tahun Lulus</label>
                <select id="filter_academic_year" class="form-control form-control-sm select2" onchange="refreshTable()">
                    <option value="">Semua Angkatan Lulus</option>
                    @foreach($academicYears as $ay)
                        <option value="{{ $ay->id }}">{{ $ay->academic_year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">Jenis Kelamin</label>
                <select id="filter_jk" class="form-control form-control-sm select2-no-search" onchange="refreshTable()">
                    <option value="">Semua Gender</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" onclick="resetAlumniFilter()" class="btn btn-adm-outline btn-sm btn-block">
                    <i class="fas fa-undo mr-1"></i> Reset Filter
                </button>
            </div>
        </div>
    </div>

    <div class="adm-panel-body">
        <div class="table-responsive">
            <table class="table table-modern mb-0" id="alumniTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th width="52" class="text-center">No</th>
                        <th width="250">Nama Alumni</th>
                        <th width="160">NIS / NISN</th>
                        <th width="160">Tahun Lulus</th>
                        <th width="130">Tanggal Keluar</th>
                        <th>Catatan Kelulusan</th>
                        <th width="110" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

{{-- MODAL DETAIL ALUMNI --}}
<div class="modal fade" id="modalAlumniDetail" tabindex="-1" role="dialog" aria-labelledby="modalAlumniDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">
            <div class="modal-header border-0 text-white py-3 px-4" style="background: linear-gradient(135deg, #0b6e5e 0%, #05352d 100%);">
                <h5 class="modal-title font-weight-bold" id="modalAlumniDetailLabel">
                    <i class="fas fa-user-graduate mr-2"></i> Profil Lengkap Alumni
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4" style="background: #f8fafc;">
                <div class="bg-white p-3 p-md-4 mb-3" style="border-radius: 14px; border: 1px solid #e2e8f0;">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center" style="gap: 1rem;">
                        <div class="adm-avatar-chip" id="al_avatar" style="width: 58px; height: 58px; font-size: 1.15rem; border-radius: 16px; flex-shrink: 0;">AL</div>
                        <div class="flex-grow-1">
                            <h5 class="font-weight-bold text-dark mb-1" id="al_nama">-</h5>
                            <div class="d-flex flex-wrap align-items-center" style="gap: 0.45rem;">
                                <span class="badge badge-soft-emerald" id="al_ta">TA -</span>
                                <span class="badge badge-soft-blue" id="al_kelas">Kelas -</span>
                                <span class="badge badge-soft-slate" id="al_jk">-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="bg-white p-3 h-100" style="border-radius: 14px; border: 1px solid #e2e8f0;">
                            <div class="text-xs font-weight-bold text-uppercase text-muted mb-2">Identitas Akademik</div>
                            <table class="table table-sm table-borderless mb-0" style="font-size: 0.84rem;">
                                <tr><td class="text-muted pl-0" width="42%">NIS</td><td class="font-weight-bold text-dark" id="al_nis">-</td></tr>
                                <tr><td class="text-muted pl-0">NISN</td><td class="font-weight-bold text-dark" id="al_nisn">-</td></tr>
                                <tr><td class="text-muted pl-0">No. Ijazah</td><td class="font-weight-bold text-dark" id="al_ijazah">-</td></tr>
                                <tr><td class="text-muted pl-0">TTL</td><td class="text-dark" id="al_ttl">-</td></tr>
                                <tr><td class="text-muted pl-0">Tanggal Keluar</td><td class="text-dark" id="al_tgl_keluar">-</td></tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-white p-3 h-100" style="border-radius: 14px; border: 1px solid #e2e8f0;">
                            <div class="text-xs font-weight-bold text-uppercase text-muted mb-2">Kontak &amp; Orang Tua</div>
                            <table class="table table-sm table-borderless mb-0" style="font-size: 0.84rem;">
                                <tr><td class="text-muted pl-0" width="42%">No. HP</td><td class="text-dark" id="al_hp">-</td></tr>
                                <tr><td class="text-muted pl-0">Email</td><td class="text-dark" id="al_email">-</td></tr>
                                <tr><td class="text-muted pl-0">Nama Ayah</td><td class="text-dark" id="al_ayah">-</td></tr>
                                <tr><td class="text-muted pl-0">Nama Ibu</td><td class="text-dark" id="al_ibu">-</td></tr>
                                <tr><td class="text-muted pl-0">Alamat</td><td class="text-dark" id="al_alamat">-</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-3 mt-3" style="border-radius: 14px; border: 1px solid #e2e8f0;">
                    <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">Catatan Kelulusan</div>
                    <p class="mb-0 text-dark" style="font-size: 0.86rem;" id="al_notes">-</p>
                </div>
            </div>
            <div class="modal-footer bg-white border-top px-4 py-3">
                <button type="button" class="btn btn-adm-outline btn-sm px-3" data-dismiss="modal">Tutup</button>
                <a href="#" target="_blank" id="al_btn_skl" class="btn btn-adm-primary btn-sm px-4">
                    <i class="fas fa-print mr-1"></i> Cetak SKL
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@include('includes.datatable')
@include('includes.select2')

@push('scripts')
<script>
    let table;

    $(function() {
        table = $('#alumniTable').DataTable({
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
                searchPlaceholder: 'Cari nama, NIS, NISN, atau ijazah...',
                lengthMenu: 'Tampilkan _MENU_ alumni',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ alumni',
                infoEmpty: 'Tidak ada data alumni',
                infoFiltered: '(difilter dari _MAX_ total alumni)',
                zeroRecords: 'Data alumni tidak ditemukan',
                processing: '<span class="text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data...</span>',
                paginate: { previous: '&laquo;', next: '&raquo;' }
            },
            ajax: {
                url: '{{ route("alumni.data") }}',
                data: function(d) {
                    d.academic_year_id = $('#filter_academic_year').val();
                    d.jenis_kelamin = $('#filter_jk').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false, className: 'text-center font-weight-bold text-muted' },
                { data: 'alumni_info', name: 'nama_lengkap' },
                { data: 'nis_info', name: 'nis', searchable: false },
                { data: 'ta_lulus', name: 'academic_year_id', searchable: false },
                { data: 'exit_date', name: 'tanggal_keluar', searchable: false },
                { data: 'notes', name: 'keterangan', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
            ]
        });

        table.on('xhr.dt', function(e, settings, json) {
            if (json && json.stats) {
                $('#kpiTotalAlumni').text(Number(json.stats.total || 0).toLocaleString('id-ID'));
                $('#kpiMaleAlumni').text(Number(json.stats.male || 0).toLocaleString('id-ID'));
                $('#kpiFemaleAlumni').text(Number(json.stats.female || 0).toLocaleString('id-ID'));
                $('#kpiCohorts').text(Number(json.stats.cohorts || 0).toLocaleString('id-ID'));
            }
        });
    });

    function refreshTable() {
        if (table) table.ajax.reload();
    }

    function resetAlumniFilter() {
        $('#filter_academic_year, #filter_jk').val('').trigger('change.select2');
        refreshTable();
    }

    const alumniDetailUrlTemplate = @json(route('students.show', '__ID__'));
    const alumniSklUrlTemplate = @json(route('graduations.print-skl', '__ID__'));

    function showAlumniDetail(id) {
        Swal.fire({ title: 'Memuat profil alumni...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.get(alumniDetailUrlTemplate.replace('__ID__', id))
            .done(res => {
                Swal.close();
                const d = res.data || {};
                const nama = d.nama_lengkap || '-';
                $('#al_avatar').text(nama.substring(0, 2).toUpperCase());
                $('#al_nama').text(nama);
                $('#al_ta').text('Lulus TA ' + (d.academic_year ? d.academic_year.academic_year : '-'));
                $('#al_kelas').text(d.class_group ? (d.class_group.class_group + ' ' + (d.class_group.sub_class_group || '')) : 'Kelas -');
                $('#al_jk').text(d.jenis_kelamin === 'L' ? 'Laki-laki' : (d.jenis_kelamin === 'P' ? 'Perempuan' : '-'));
                $('#al_nis').text(d.nis || '-');
                $('#al_nisn').text(d.nisn || '-');
                $('#al_ijazah').text(d.no_ijazah || '-');
                $('#al_ttl').text((d.tempat_lahir || '-') + ', ' + (d.tanggal_lahir ? new Date(d.tanggal_lahir).toLocaleDateString('id-ID') : '-'));
                $('#al_tgl_keluar').text(d.tanggal_keluar ? new Date(d.tanggal_keluar).toLocaleDateString('id-ID') : '-');
                $('#al_hp').text(d.profile?.no_hp || '-');
                $('#al_email').text(d.profile?.email || '-');
                $('#al_alamat').text(d.profile?.alamat || '-');
                $('#al_ayah').text(d.parents?.father_name || '-');
                $('#al_ibu').text(d.parents?.mother_name || '-');
                $('#al_notes').text(d.keterangan || 'Tidak ada catatan khusus.');
                $('#al_btn_skl').attr('href', alumniSklUrlTemplate.replace('__ID__', id));
                $('#modalAlumniDetail').modal('show');
            })
            .fail(() => {
                Swal.close();
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat detail alumni.' });
            });
    }
</script>
@endpush
