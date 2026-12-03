@extends('layouts.app')

@section('title', 'Form Penilaian Kinerja')
@section('subtitle', 'E-Kinerja Guru')

@section('content')
<div class="adm-hero-banner mb-4">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between" style="gap: 1rem;">
        <div>
            <div class="adm-hero-pill">
                <i class="fas fa-clipboard-check"></i> Evaluasi E-Kinerja &bull; TA {{ $currentAY->academic_year ?? '-' }}
            </div>
            <h1 class="adm-hero-title">Form Penilaian Kinerja Guru</h1>
            <p class="adm-hero-sub">
                Evaluasi kompetensi <strong>{{ $teacher->name }}</strong> berdasarkan instrumen indikator standar nasional pendidikan.
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap: 0.55rem;">
            <a href="{{ route('performance.index') }}" class="adm-hero-action">
                <i class="fas fa-arrow-left"></i> Kembali ke Monitoring
            </a>
        </div>
    </div>
</div>

{{-- EXECUTIVE PROFILE & LIVE SCORE KPI --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center" style="gap: 0.85rem; min-width: 0;">
                    <div class="adm-avatar-chip" style="width: 48px; height: 48px; font-size: 0.95rem; border-radius: 14px; flex-shrink: 0;">
                        {{ strtoupper(substr($teacher->name, 0, 2)) }}
                    </div>
                    <div style="min-width: 0;">
                        <div class="adm-kpi-label mb-1">Guru Dinilai</div>
                        <div class="font-weight-bold text-dark text-truncate" style="font-size: 1rem;">{{ $teacher->name }}</div>
                        <div class="text-muted" style="font-size: 0.76rem;">
                            <i class="fas fa-id-card mr-1"></i> {{ $teacher->nip ?: 'NIP belum diisi' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3 mb-md-0">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="adm-kpi-label">Periode Penilaian</div>
                    <div class="adm-kpi-value" style="font-size: 1.45rem;">{{ $currentAY->academic_year ?? '-' }}</div>
                    <div class="adm-kpi-sub">
                        <span class="badge badge-soft-amber">Skala 1 &ndash; 5</span>
                        <span class="ml-1">Instrumen Aktif</span>
                    </div>
                </div>
                <div class="adm-kpi-icon amber">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="adm-kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div>
                    <div class="adm-kpi-label">Skor Realtime</div>
                    <div class="d-flex align-items-baseline" style="gap: 0.5rem;">
                        <div class="adm-kpi-value" id="liveScore">0%</div>
                        <span class="badge badge-soft-slate" id="livePredicate">Belum Dinilai</span>
                    </div>
                </div>
                <div class="adm-kpi-icon emerald">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
            <div class="adm-progress-bar-track" style="height: 8px;">
                <div class="adm-progress-bar-fill" id="liveProgressBar" style="width: 0%;"></div>
            </div>
        </div>
    </div>
</div>

@if($indicators->isEmpty())
<div class="adm-panel">
    <div class="adm-panel-body text-center py-5">
        <div class="adm-kpi-icon amber mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.4rem;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h5 class="font-weight-bold text-dark">Belum Ada Indikator Penilaian Aktif</h5>
        <p class="text-muted mb-4">Silakan tambahkan indikator penilaian kinerja terlebih dahulu sebelum melakukan evaluasi guru.</p>
        <a href="{{ route('performance.indicators') }}" class="btn btn-adm-primary">
            <i class="fas fa-sliders-h mr-1"></i> Kelola Indikator Penilaian
        </a>
    </div>
</div>
@else
<form id="formAssessment">
    @csrf
    <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
    <input type="hidden" name="academic_year_id" value="{{ $currentAY->id ?? '' }}">

    <div class="row">
        {{-- LEFT SIDEBAR: SETTINGS & STICKY SUMMARY --}}
        <div class="col-xl-4 col-lg-4 mb-4">
            {{-- STEP 1: PERAN PENILAI --}}
            <div class="adm-panel mb-3">
                <div class="adm-panel-header py-3">
                    <div class="d-flex align-items-center" style="gap: 0.65rem;">
                        <span class="perf-step-badge">1</span>
                        <div>
                            <h5 class="adm-panel-title">Peran Penilai</h5>
                            <p class="adm-panel-sub">Tentukan jabatan atau sudut pandang evaluator</p>
                        </div>
                    </div>
                </div>
                <div class="adm-panel-body">
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold text-uppercase text-muted mb-2 d-block">Tipe Penilai</label>
                        <select name="assessor_type" class="form-control perf-input">
                            <option value="headmaster">Kepala Madrasah</option>
                            <option value="peer">Teman Sejawat</option>
                            <option value="student">Survey Siswa</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- STEP 2: CATATAN --}}
            <div class="adm-panel mb-3">
                <div class="adm-panel-header py-3">
                    <div class="d-flex align-items-center" style="gap: 0.65rem;">
                        <span class="perf-step-badge">2</span>
                        <div>
                            <h5 class="adm-panel-title">Catatan Evaluasi</h5>
                            <p class="adm-panel-sub">Saran pengembangan atau apresiasi kinerja</p>
                        </div>
                    </div>
                </div>
                <div class="adm-panel-body">
                    <div class="form-group mb-0">
                        <label class="text-xs font-weight-bold text-uppercase text-muted mb-2 d-block">Saran &amp; Rekomendasi (Opsional)</label>
                        <textarea name="notes" class="form-control perf-input" rows="4" placeholder="Tuliskan catatan observasi, kelebihan, atau saran pembinaan guru..."></textarea>
                    </div>
                </div>
            </div>

            {{-- STEP 3: RINGKASAN & SUBMIT --}}
            <div class="adm-panel sticky-top" style="top: 84px; z-index: 20;">
                <div class="adm-panel-header py-3">
                    <div class="d-flex align-items-center" style="gap: 0.65rem;">
                        <span class="perf-step-badge gold">3</span>
                        <div>
                            <h5 class="adm-panel-title">Ringkasan Penilaian</h5>
                            <p class="adm-panel-sub">Kelengkapan indikator sebelum disimpan</p>
                        </div>
                    </div>
                </div>
                <div class="adm-panel-body">
                    <div class="perf-summary-box mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted" style="font-size: 0.83rem;">Total Indikator</span>
                            <span class="font-weight-bold text-dark" id="totalIndicators">0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted" style="font-size: 0.83rem;">Sudah Diisi</span>
                            <span class="badge badge-soft-emerald font-weight-bold" id="filledCount">0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted" style="font-size: 0.83rem;">Belum Diisi</span>
                            <span class="badge badge-soft-rose font-weight-bold" id="unfilledCount">0</span>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between text-xs text-muted mb-1">
                                <span>Progres Pengisian</span>
                                <span id="completionPercent">0%</span>
                            </div>
                            <div class="adm-progress-bar-track" style="height: 7px;">
                                <div class="adm-progress-bar-fill" id="completionBar" style="width: 0%;"></div>
                            </div>
                        </div>

                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center pt-1">
                            <span class="font-weight-bold text-dark" style="font-size: 0.88rem;">Estimasi Skor Akhir</span>
                            <span class="font-weight-bold" id="finalScoreDisplay" style="font-size: 1.35rem; color: var(--adm-primary);">0%</span>
                        </div>
                    </div>

                    <button type="submit" id="btnSubmitAssessment" class="btn btn-adm-primary btn-block py-2 font-weight-bold" style="font-size: 0.9rem;" disabled>
                        <i class="fas fa-save mr-2"></i> Simpan Penilaian
                    </button>
                    <p class="text-muted text-center mt-2 mb-3" style="font-size: 0.75rem;">
                        <i class="fas fa-info-circle mr-1"></i> Lengkapi semua indikator agar tombol simpan aktif.
                    </p>

                    <a href="{{ route('performance.index') }}" class="btn btn-adm-outline btn-block btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Batal &amp; Kembali
                    </a>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT: INDICATOR CARDS --}}
        <div class="col-xl-8 col-lg-8">
            <div class="perf-legend-bar mb-3">
                <div class="font-weight-bold text-dark" style="font-size: 0.82rem;">
                    <i class="fas fa-star text-warning mr-1"></i> Panduan Skala Penilaian:
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 0.45rem; font-size: 0.75rem;">
                    <span class="badge badge-soft-rose">1 = Sangat Kurang</span>
                    <span class="badge badge-soft-rose">2 = Kurang</span>
                    <span class="badge badge-soft-amber">3 = Cukup</span>
                    <span class="badge badge-soft-emerald">4 = Baik</span>
                    <span class="badge badge-soft-emerald">5 = Sangat Baik</span>
                </div>
            </div>

            @php $catIndex = 0; @endphp
            @foreach($indicators as $category => $items)
            @php $catIndex++; @endphp
            <div class="adm-panel mb-4 perf-category-card" data-category-total="{{ count($items) }}">
                <div class="adm-panel-header">
                    <div class="d-flex align-items-center" style="gap: 0.85rem;">
                        <span class="perf-category-badge">{{ $catIndex }}</span>
                        <div>
                            <h5 class="adm-panel-title">{{ $category }}</h5>
                            <p class="adm-panel-sub">{{ count($items) }} butir indikator kompetensi</p>
                        </div>
                    </div>
                    <span class="badge badge-soft-slate perf-cat-counter" style="font-size: 0.78rem; padding: 0.42rem 0.75rem;">
                        0 / {{ count($items) }} terisi
                    </span>
                </div>
                <div class="card-body p-0">
                    @foreach($items as $itemIndex => $item)
                    <div class="perf-indicator-row {{ $loop->last ? '' : 'border-bottom' }}">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center p-3 p-md-4" style="gap: 1rem;">
                            <div class="d-flex align-items-start flex-grow-1" style="gap: 0.75rem;">
                                <span class="perf-ind-num">{{ $itemIndex + 1 }}</span>
                                <p class="mb-0 text-dark" style="line-height: 1.55; font-size: 0.9rem;">{{ $item->indicator_text }}</p>
                            </div>
                            <div class="perf-score-wrap flex-shrink-0">
                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                    @for($i = 1; $i <= 5; $i++)
                                    <label class="btn perf-btn-score {{ $i <= 2 ? 'score-low' : ($i === 3 ? 'score-mid' : 'score-high') }}" title="Nilai {{ $i }}">
                                        <input type="radio" name="scores[{{ $item->id }}]" value="{{ $i }}" class="score-input" required> {{ $i }}
                                    </label>
                                    @endfor
                                </div>
                                <div class="d-flex justify-content-between text-muted mt-1 px-1" style="font-size: 0.66rem; letter-spacing: 0.04em; text-transform: uppercase;">
                                    <span>Kurang</span>
                                    <span>Sangat Baik</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</form>
@endif

<style>
    .perf-step-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--adm-primary), var(--adm-primary-dark));
        color: #fff;
        font-weight: 800;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .perf-step-badge.gold {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }
    .perf-input {
        border-radius: 10px !important;
        border: 1.5px solid #cbd5e1 !important;
        font-size: 0.88rem !important;
        color: #0f172a !important;
    }
    .perf-input:focus {
        border-color: var(--adm-primary) !important;
        box-shadow: 0 0 0 3px rgba(11, 110, 94, 0.14) !important;
    }
    .perf-summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1rem;
    }
    .perf-legend-bar {
        background: #ffffff;
        border: 1px solid var(--adm-border);
        border-radius: 14px;
        padding: 0.8rem 1.1rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        box-shadow: var(--adm-shadow-sm);
    }
    .perf-category-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--adm-primary), var(--adm-primary-dark));
        color: #fff;
        font-weight: 800;
        font-size: 0.95rem;
        flex-shrink: 0;
    }
    .perf-ind-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 26px;
        height: 26px;
        border-radius: 8px;
        background: rgba(11, 110, 94, 0.1);
        color: var(--adm-primary-dark);
        font-size: 0.78rem;
        font-weight: 800;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .perf-indicator-row {
        transition: background-color 0.2s ease;
    }
    .perf-indicator-row:hover {
        background: #f8fafc;
    }
    .perf-indicator-row.is-answered {
        background: rgba(11, 110, 94, 0.035);
    }
    .perf-indicator-row.is-answered .perf-ind-num {
        background: var(--adm-primary);
        color: #fff;
    }
    .perf-btn-score {
        width: 38px;
        height: 38px;
        margin: 0 3px !important;
        border-radius: 10px !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.88rem;
        border: 1.5px solid #cbd5e1 !important;
        background: #fff !important;
        color: #64748b !important;
        transition: all 0.18s ease !important;
        cursor: pointer;
    }
    .perf-btn-score:hover {
        border-color: var(--adm-primary) !important;
        color: var(--adm-primary) !important;
        transform: translateY(-1px);
    }
    .perf-btn-score.active.score-low {
        background: linear-gradient(135deg, #e11d48, #be123c) !important;
        color: #fff !important;
        border-color: #e11d48 !important;
        box-shadow: 0 4px 10px rgba(225, 29, 72, 0.3) !important;
    }
    .perf-btn-score.active.score-mid {
        background: linear-gradient(135deg, #f59e0b, #d97706) !important;
        color: #fff !important;
        border-color: #f59e0b !important;
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3) !important;
    }
    .perf-btn-score.active.score-high {
        background: linear-gradient(135deg, #0b6e5e, #059669) !important;
        color: #fff !important;
        border-color: #0b6e5e !important;
        box-shadow: 0 4px 10px rgba(11, 110, 94, 0.3) !important;
    }
    #btnSubmitAssessment:disabled {
        opacity: 0.52;
        cursor: not-allowed;
        box-shadow: none;
    }
</style>
@endsection

@push('scripts')
<script>
    $(function() {
        const totalIndicators = Math.floor($('input.score-input').length / 5);
        $('#totalIndicators').text(totalIndicators);
        $('#unfilledCount').text(totalIndicators);

        function getPredicate(pct) {
            if (pct >= 90) return { label: 'Sangat Baik', cls: 'badge-soft-emerald' };
            if (pct >= 75) return { label: 'Baik', cls: 'badge-soft-blue' };
            if (pct >= 60) return { label: 'Cukup', cls: 'badge-soft-amber' };
            return { label: 'Perlu Pembinaan', cls: 'badge-soft-rose' };
        }

        function updateProgress() {
            let filled = 0;
            let totalScore = 0;
            const maxScore = totalIndicators * 5;
            const checkedGroups = {};

            $('input.score-input:checked').each(function() {
                const name = $(this).attr('name');
                if (!checkedGroups[name]) {
                    checkedGroups[name] = true;
                    filled++;
                    totalScore += parseInt($(this).val(), 10) || 0;
                }
            });

            const scorePct = maxScore > 0 ? ((totalScore / maxScore) * 100) : 0;
            const completionPct = totalIndicators > 0 ? Math.round((filled / totalIndicators) * 100) : 0;

            $('#filledCount').text(filled);
            $('#unfilledCount').text(Math.max(0, totalIndicators - filled));
            $('#liveScore').text(scorePct.toFixed(1) + '%');
            $('#finalScoreDisplay').text(scorePct.toFixed(1) + '%');
            $('#liveProgressBar').css('width', scorePct.toFixed(1) + '%');
            $('#completionPercent').text(completionPct + '%');
            $('#completionBar').css('width', completionPct + '%');

            const $pred = $('#livePredicate');
            $pred.removeClass('badge-soft-slate badge-soft-emerald badge-soft-blue badge-soft-amber badge-soft-rose');
            if (filled === 0) {
                $pred.addClass('badge-soft-slate').text('Belum Dinilai');
            } else {
                const p = getPredicate(scorePct);
                $pred.addClass(p.cls).text(p.label);
            }

            // Update per-category filled counters
            $('.perf-category-card').each(function() {
                const $card = $(this);
                const catTotal = parseInt($card.data('category-total'), 10) || 0;
                const catFilled = $card.find('input.score-input:checked').length;
                const $badge = $card.find('.perf-cat-counter');
                $badge.text(catFilled + ' / ' + catTotal + ' terisi');
                $badge.removeClass('badge-soft-slate badge-soft-emerald badge-soft-amber');
                if (catFilled === catTotal && catTotal > 0) {
                    $badge.addClass('badge-soft-emerald');
                } else if (catFilled > 0) {
                    $badge.addClass('badge-soft-amber');
                } else {
                    $badge.addClass('badge-soft-slate');
                }
            });

            $('#btnSubmitAssessment').prop('disabled', !(totalIndicators > 0 && filled >= totalIndicators));
        }

        $(document).on('change', 'input.score-input', function() {
            $(this).closest('.perf-indicator-row').addClass('is-answered');
            updateProgress();
        });

        $('#formAssessment').on('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Konfirmasi Simpan Penilaian',
                text: 'Pastikan seluruh skor indikator dan catatan evaluasi sudah sesuai.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0b6e5e',
                cancelButtonColor: '#64748b',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, Simpan!'
            }).then((result) => {
                if (!result.isConfirmed) return;

                const $btn = $('#btnSubmitAssessment');
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...');

                $.post("{{ route('performance.store') }}", $(this).serialize())
                    .done(res => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Penilaian Tersimpan!',
                            text: res.message || 'Data penilaian kinerja berhasil disimpan.',
                            timer: 1800,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = "{{ route('performance.index') }}";
                        });
                    })
                    .fail(err => {
                        const msg = err.responseJSON?.message || 'Terjadi kesalahan saat menyimpan penilaian.';
                        Swal.fire('Gagal!', msg, 'error');
                        $btn.prop('disabled', false).html('<i class="fas fa-save mr-2"></i> Simpan Penilaian');
                    });
            });
        });
    });
</script>
@endpush
