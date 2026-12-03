<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PerformanceRankingExport;
use App\Http\Controllers\Controller;
use App\Imports\PerformanceIndicatorImport;
use App\Models\AcademicYear;
use App\Models\PerformanceAssessment;
use App\Models\PerformanceAssessmentDetail;
use App\Models\PerformanceIndicator;
use App\Models\Setting;
use App\Models\Teacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class PerformanceController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::with('semester')->orderBy('academic_year', 'desc')->get();
        $currentAY = AcademicYear::with('semester')->where('current_semester', 1)->first() ?? $academicYears->first();

        // Selective minimal columns for dropdown & quick list
        $teachers = Teacher::select('id', 'name', 'nip', 'position')
            ->orderBy('name', 'asc')
            ->get();

        $ayId = $currentAY->id ?? 0;
        $stats = $this->getPerformanceStats($ayId);

        return view('admin.performance.index', compact(
            'academicYears',
            'currentAY',
            'teachers',
            'stats'
        ));
    }

    /**
     * Server-Side DataTables for Teacher Performance Rankings (scalable to thousands of records).
     */
    public function rankingsData(Request $request)
    {
        $currentAY = AcademicYear::where('current_semester', 1)->first();
        $ayId = (int) ($request->input('academic_year_id') ?: ($currentAY->id ?? 0));

        // Aggregated subquery per teacher so SQL COUNT/WHERE/ORDER/LIMIT work cleanly server-side
        $subQuery = DB::table('performance_assessments as pa')
            ->join('teachers as t', 'pa.teacher_id', '=', 't.id')
            ->where('pa.academic_year_id', $ayId)
            ->where('pa.status', 'submitted')
            ->select([
                'pa.teacher_id',
                't.name as teacher_name',
                't.nip as teacher_nip',
                't.position as teacher_position',
                DB::raw('ROUND(AVG(pa.total_score), 1) as final_score'),
                DB::raw('COUNT(pa.id) as assessment_count'),
            ])
            ->groupBy('pa.teacher_id', 't.name', 't.nip', 't.position');

        $query = DB::query()->fromSub($subQuery, 'rankings');

        if ($request->filled('predikat')) {
            $p = $request->input('predikat');
            if ($p === 'amat_baik') {
                $query->where('final_score', '>=', 90);
            } elseif ($p === 'baik') {
                $query->where('final_score', '>=', 75)->where('final_score', '<', 90);
            } elseif ($p === 'cukup') {
                $query->where('final_score', '>=', 60)->where('final_score', '<', 75);
            } elseif ($p === 'kurang') {
                $query->where('final_score', '<', 60);
            }
        }

        $stats = $this->getPerformanceStats($ayId);
        $ayRecord = AcademicYear::find($ayId);
        $stats['academic_year_label'] = $ayRecord ? $ayRecord->academic_year : '-';

        return DataTables::query($query)
            ->addIndexColumn()
            ->filterColumn('teacher_name', function ($q, $keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('teacher_name', 'LIKE', "%{$keyword}%")
                        ->orWhere('teacher_nip', 'LIKE', "%{$keyword}%")
                        ->orWhere('teacher_position', 'LIKE', "%{$keyword}%");
                });
            })
            ->editColumn('DT_RowIndex', function ($row) {
                static $counter = null;
                if ($counter === null) {
                    $counter = (int) request()->input('start', 0);
                }
                $counter++;
                if ($counter === 1) {
                    return '<span class="pkg-rank-badge is-gold" title="Peringkat 1"><i class="fas fa-crown"></i></span>';
                }
                if ($counter === 2) {
                    return '<span class="pkg-rank-badge is-silver">2</span>';
                }
                if ($counter === 3) {
                    return '<span class="pkg-rank-badge is-bronze">3</span>';
                }
                return '<span class="pkg-rank-badge is-default">' . $counter . '</span>';
            })
            ->editColumn('teacher_name', function ($row) {
                $initial = strtoupper(substr(trim($row->teacher_name ?? 'G'), 0, 1));
                $nip = $row->teacher_nip ?: '-';
                $pos = $row->teacher_position ?: 'Pendidik';
                return '<div class="d-flex align-items-center" style="gap: 10px;">'
                    . '<span class="adm-avatar-chip" style="width:36px;height:36px;border-radius:10px;">' . e($initial) . '</span>'
                    . '<div>'
                    . '<div class="font-weight-bold text-dark">' . e($row->teacher_name) . '</div>'
                    . '<small class="text-muted">NIP: ' . e($nip) . ' &bull; ' . e($pos) . '</small>'
                    . '</div></div>';
            })
            ->editColumn('final_score', function ($row) {
                $score = (float) $row->final_score;
                $color = $score >= 80 ? '#0b6e5e' : ($score >= 60 ? '#d97706' : '#dc2626');
                return '<div class="font-weight-bold" style="font-size: 1rem; color: ' . $color . ';">' . number_format($score, 1) . '%</div>'
                    . '<small class="text-muted">' . (int) $row->assessment_count . ' penilaian</small>';
            })
            ->addColumn('predikat', function ($row) {
                $score = (float) $row->final_score;
                if ($score >= 90) {
                    $label = 'Amat Baik';
                    $style = 'background:#dcfce7;color:#166534;';
                } elseif ($score >= 75) {
                    $label = 'Baik';
                    $style = 'background:#e6f4f1;color:#0b6e5e;';
                } elseif ($score >= 60) {
                    $label = 'Cukup';
                    $style = 'background:#fef3c7;color:#92400e;';
                } else {
                    $label = 'Kurang';
                    $style = 'background:#fee2e2;color:#991b1b;';
                }
                return '<span class="badge badge-pill px-3 py-1 font-weight-bold" style="' . $style . ' font-size:0.74rem;">' . $label . '</span>';
            })
            ->addColumn('action', function ($row) use ($ayId) {
                $pdfUrl = route('performance.export-teacher-pdf', $row->teacher_id);
                return '<div class="d-inline-flex align-items-center" style="gap: 5px;">'
                    . '<button type="button" class="btn btn-xs btn-light border rounded-lg px-2 py-1 text-secondary btn-view-detail" data-id="' . $row->teacher_id . '" data-ay="' . $ayId . '" title="Detail & Radar Kompetensi"><i class="fas fa-chart-pie"></i></button>'
                    . '<a href="' . $pdfUrl . '" class="btn btn-xs btn-outline-danger rounded-lg px-2 py-1" title="Unduh Laporan PDF PKG"><i class="fas fa-file-pdf"></i></a>'
                    . '</div>';
            })
            ->rawColumns(['DT_RowIndex', 'teacher_name', 'final_score', 'predikat', 'action'])
            ->with('stats', $stats)
            ->make(true);
    }

    public function manageIndicators()
    {
        $stats = $this->getIndicatorStats();
        $categories = PerformanceIndicator::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        return view('admin.performance.indicators', compact('stats', 'categories'));
    }

    /**
     * Server-Side DataTables for Performance Indicators (scales cleanly to thousands of indicators).
     */
    public function indicatorsData(Request $request)
    {
        $query = PerformanceIndicator::query()
            ->select([
                'id',
                'category',
                'indicator_text',
                'weight',
                'target_role',
                'created_at',
            ]);

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('target_role')) {
            $query->where('target_role', $request->input('target_role'));
        }

        if ($request->filled('weight')) {
            $query->where('weight', (int) $request->input('weight'));
        }

        $query->orderBy('category', 'asc')->orderByDesc('id');

        $categories = PerformanceIndicator::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->filterColumn('indicator_text', function ($q, $keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('indicator_text', 'LIKE', "%{$keyword}%")
                        ->orWhere('category', 'LIKE', "%{$keyword}%")
                        ->orWhere('target_role', 'LIKE', "%{$keyword}%");
                });
            })
            ->editColumn('category', function ($item) {
                return '<span class="badge badge-pill px-3 py-1 font-weight-bold" style="background:var(--adm-soft);color:var(--adm-primary);font-size:0.75rem;">'
                    . '<i class="fas fa-tag mr-1"></i> ' . e($item->category) . '</span>';
            })
            ->editColumn('indicator_text', function ($item) {
                return '<div class="font-weight-semibold text-dark" style="line-height: 1.5;">' . e($item->indicator_text) . '</div>';
            })
            ->editColumn('weight', function ($item) {
                return '<span class="badge badge-light border px-3 py-1 font-weight-bold text-dark">' . (int) $item->weight . '</span>';
            })
            ->editColumn('target_role', function ($item) {
                $role = strtolower((string) ($item->target_role ?? 'guru'));
                $style = 'background:#e0f2fe;color:#0369a1;';
                $label = ucfirst($role);
                if ($role === 'guru') {
                    $style = 'background:#dcfce7;color:#166534;';
                    $label = 'Guru';
                } elseif ($role === 'tendik') {
                    $style = 'background:#fef3c7;color:#92400e;';
                    $label = 'Tendik';
                } elseif ($role === 'all') {
                    $style = 'background:#ede9fe;color:#6d28d9;';
                    $label = 'Semua';
                }
                return '<span class="badge badge-pill px-3 py-1 font-weight-bold" style="' . $style . ' font-size:0.74rem;">' . e($label) . '</span>';
            })
            ->addColumn('action', function ($item) {
                return '<button type="button" class="btn btn-xs btn-outline-danger rounded-lg px-2 py-1 btn-delete-indicator" data-id="' . $item->id . '" title="Hapus Indikator">'
                    . '<i class="fas fa-trash-alt"></i></button>';
            })
            ->rawColumns(['category', 'indicator_text', 'weight', 'target_role', 'action'])
            ->with([
                'stats' => $this->getIndicatorStats(),
                'categories' => $categories,
            ])
            ->make(true);
    }

    public function create(Request $request)
    {
        $teacherId = $request->teacher_id;
        $teacher = Teacher::findOrFail($teacherId);
        $indicators = PerformanceIndicator::all()->groupBy('category');
        $currentAY = AcademicYear::where('current_semester', 1)->first();

        return view('admin.performance.form', compact('teacher', 'indicators', 'currentAY'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'assessor_type' => 'required|in:headmaster,peer,student',
            'scores' => 'required|array',
            'scores.*' => 'required|integer|between:1,5',
        ]);

        try {
            DB::beginTransaction();

            $totalPoints = array_sum($request->scores);
            $maxPoints = count($request->scores) * 5;
            $percentage = ($totalPoints / $maxPoints) * 100;

            $assessment = PerformanceAssessment::create([
                'teacher_id' => $request->teacher_id,
                'assessor_id' => auth()->id(),
                'assessor_type' => $request->assessor_type,
                'academic_year_id' => $request->academic_year_id,
                'total_score' => $percentage,
                'status' => 'submitted',
                'notes' => $request->notes,
            ]);

            foreach ($request->scores as $indicatorId => $score) {
                PerformanceAssessmentDetail::create([
                    'performance_assessment_id' => $assessment->id,
                    'performance_indicator_id' => $indicatorId,
                    'score' => $score,
                ]);
            }

            DB::commit();
            return response()->json(['message' => 'Penilaian kinerja berhasil disimpan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Gagal menyimpan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Import indicators from Excel file.
     */
    public function importIndicators(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $import = new PerformanceIndicatorImport();
            Excel::import($import, $request->file('file'));

            return response()->json([
                'message' => "Berhasil import {$import->getImported()} indikator. {$import->getSkipped()} data dilewati (duplikat/kosong).",
                'stats' => $this->getIndicatorStats(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal import: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Store a single indicator manually.
     */
    public function storeSingleIndicator(Request $request)
    {
        $request->validate([
            'category'       => 'required|string|max:255',
            'indicator_text' => 'required|string',
            'weight'         => 'nullable|integer|min:1|max:5',
            'target_role'    => 'nullable|string|max:50',
        ]);

        try {
            $exists = PerformanceIndicator::where('category', $request->category)
                ->where('indicator_text', $request->indicator_text)
                ->exists();

            if ($exists) {
                return response()->json(['message' => 'Indikator ini sudah ada di kategori tersebut.'], 422);
            }

            PerformanceIndicator::create([
                'category'       => trim($request->category),
                'indicator_text' => trim($request->indicator_text),
                'weight'         => $request->weight ?? 1,
                'target_role'    => $request->target_role ?? 'guru',
            ]);

            return response()->json([
                'message' => 'Indikator berhasil ditambahkan.',
                'stats' => $this->getIndicatorStats(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Download Excel template for indicator import.
     */
    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Indikator PKG');

        $headers = ['kategori', 'indikator', 'bobot', 'target_role'];
        foreach ($headers as $i => $h) {
            $col = chr(65 + $i);
            $sheet->setCellValue($col . '1', $h);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $sheet->getStyle($col . '1')->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D6EAF8');
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $samples = [
            ['Pedagogik', 'Menguasai karakteristik peserta didik', 1, 'guru'],
            ['Pedagogik', 'Menguasai teori belajar dan prinsip pembelajaran', 1, 'guru'],
            ['Kepribadian', 'Bertindak sesuai norma agama, hukum, sosial', 1, 'guru'],
            ['Sosial', 'Bersikap inklusif dan objektif terhadap peserta didik', 1, 'guru'],
            ['Profesional', 'Menguasai materi dan struktur bidang studi', 1, 'guru'],
        ];

        foreach ($samples as $i => $row) {
            $rowNum = $i + 2;
            $sheet->setCellValue('A' . $rowNum, $row[0]);
            $sheet->setCellValue('B' . $rowNum, $row[1]);
            $sheet->setCellValue('C' . $rowNum, $row[2]);
            $sheet->setCellValue('D' . $rowNum, $row[3]);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'Template_Indikator_PKG.xlsx';
        $path = storage_path('app/' . $filename);
        $writer->save($path);

        return response()->download($path, $filename)->deleteFileAfterSend(true);
    }

    /**
     * Delete an indicator.
     */
    public function destroyIndicator($id)
    {
        try {
            $indicator = PerformanceIndicator::findOrFail($id);
            $indicator->delete();
            return response()->json([
                'message' => 'Indikator berhasil dihapus.',
                'stats' => $this->getIndicatorStats(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show breakdown for a teacher's performance.
     */
    public function show(Request $request, $teacherId)
    {
        $ayId = $request->input('academic_year_id');
        $currentAY = $ayId
            ? AcademicYear::find($ayId)
            : AcademicYear::where('current_semester', 1)->first();

        if (!$currentAY) {
            return response()->json(['message' => 'Tahun akademik aktif tidak ditemukan.'], 404);
        }

        $teacher = Teacher::select('id', 'name', 'nip', 'position')->findOrFail($teacherId);

        $summary = PerformanceAssessment::where('teacher_id', $teacherId)
            ->where('academic_year_id', $currentAY->id)
            ->where('status', 'submitted')
            ->select('assessor_type', DB::raw('COUNT(*) as count'), DB::raw('AVG(total_score) as avg_score'))
            ->groupBy('assessor_type')
            ->get()
            ->keyBy('assessor_type')
            ->map(function ($item) {
                return [
                    'count' => (int) $item->count,
                    'avg_score' => round((float) $item->avg_score, 1),
                ];
            });

        $detailsByCategory = DB::table('performance_assessment_details')
            ->join('performance_assessments', 'performance_assessment_details.performance_assessment_id', '=', 'performance_assessments.id')
            ->join('performance_indicators', 'performance_assessment_details.performance_indicator_id', '=', 'performance_indicators.id')
            ->where('performance_assessments.teacher_id', $teacherId)
            ->where('performance_assessments.academic_year_id', $currentAY->id)
            ->where('performance_assessments.status', 'submitted')
            ->select('performance_indicators.category', DB::raw('AVG(performance_assessment_details.score) as avg_score'))
            ->groupBy('performance_indicators.category')
            ->get();

        return response()->json([
            'teacher' => $teacher,
            'summary' => $summary,
            'details' => $detailsByCategory,
            'academic_year' => $currentAY->academic_year,
        ]);
    }

    /**
     * Export rankings to Excel.
     */
    public function exportExcel()
    {
        $currentAY = AcademicYear::where('current_semester', 1)->first();
        $filename = 'Peringkat_Kinerja_Guru_' . str_replace('/', '-', $currentAY->academic_year ?? 'Report') . '.xlsx';

        return Excel::download(new PerformanceRankingExport(), $filename);
    }

    /**
     * Export rankings to PDF.
     */
    public function exportPdf()
    {
        $currentAY = AcademicYear::where('current_semester', 1)->first();

        $rankings = PerformanceAssessment::with('teacher')
            ->where('academic_year_id', $currentAY->id ?? 0)
            ->where('status', 'submitted')
            ->select('teacher_id', DB::raw('AVG(total_score) as final_score'))
            ->groupBy('teacher_id')
            ->orderByDesc('final_score')
            ->get();

        $pdf = Pdf::loadView('admin.performance.pdf-report', compact('rankings', 'currentAY'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Kinerja_Guru_' . time() . '.pdf');
    }

    /**
     * Export individual teacher performance report (PKG Format).
     */
    public function exportTeacherPdf($teacherId)
    {
        $currentAY = AcademicYear::with('semester')->where('current_semester', 1)->first();
        if (!$currentAY) {
            return back()->with('error', 'Tahun akademik aktif tidak ditemukan.');
        }

        $teacher = Teacher::findOrFail($teacherId);
        $setting = Setting::first();

        $details = DB::table('performance_assessment_details')
            ->join('performance_assessments', 'performance_assessment_details.performance_assessment_id', '=', 'performance_assessments.id')
            ->join('performance_indicators', 'performance_assessment_details.performance_indicator_id', '=', 'performance_indicators.id')
            ->where('performance_assessments.teacher_id', $teacherId)
            ->where('performance_assessments.academic_year_id', $currentAY->id)
            ->where('performance_assessments.status', 'submitted')
            ->select(
                'performance_indicators.category',
                'performance_indicators.indicator_text',
                DB::raw('AVG(performance_assessment_details.score) as avg_score')
            )
            ->groupBy('performance_indicators.id', 'performance_indicators.category', 'performance_indicators.indicator_text')
            ->get();

        $groupedDetails = $details->groupBy('category');

        $totalScore = $details->sum('avg_score');
        $maxScore = $details->count() * 5;
        $finalPercentage = $maxScore > 0 ? ($totalScore / $maxScore) * 100 : 0;

        $latestAssessment = PerformanceAssessment::where('teacher_id', $teacherId)
            ->where('academic_year_id', $currentAY->id)
            ->where('status', 'submitted')
            ->orderBy('created_at', 'desc')
            ->first();

        $assessor = null;
        if ($latestAssessment) {
            $assessor = \App\Models\User::find($latestAssessment->assessor_id);
        }

        $pdf = Pdf::loadView('admin.performance.teacher-report', compact(
            'teacher',
            'setting',
            'currentAY',
            'groupedDetails',
            'totalScore',
            'maxScore',
            'finalPercentage',
            'assessor'
        ));

        $pdf->setPaper('a4', 'portrait');
        return $pdf->download('PKG_' . str_replace(' ', '_', $teacher->name) . '_' . time() . '.pdf');
    }

    private function getPerformanceStats(int $academicYearId): array
    {
        $totalTeachers = Teacher::count();
        $totalIndicators = PerformanceIndicator::count();

        $agg = DB::query()
            ->fromSub(
                DB::table('performance_assessments')
                    ->where('academic_year_id', $academicYearId)
                    ->where('status', 'submitted')
                    ->select('teacher_id', DB::raw('AVG(total_score) as final_score'))
                    ->groupBy('teacher_id'),
                'per_teacher'
            )
            ->selectRaw('COUNT(*) as assessed_count, AVG(final_score) as avg_score')
            ->first();

        $assessedCount = (int) ($agg->assessed_count ?? 0);
        $avgScore = $assessedCount > 0 ? round((float) $agg->avg_score, 1) : 0;
        $completionRate = $totalTeachers > 0 ? min(100, (int) round(($assessedCount / $totalTeachers) * 100)) : 0;

        return [
            'total_teachers' => $totalTeachers,
            'assessed_count' => $assessedCount,
            'avg_score' => $avgScore,
            'completion_rate' => $completionRate,
            'total_indicators' => $totalIndicators,
        ];
    }

    private function getIndicatorStats(): array
    {
        $row = PerformanceIndicator::selectRaw('COUNT(*) as total, COUNT(DISTINCT category) as categories, AVG(weight) as avg_weight')->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'categories' => (int) ($row->categories ?? 0),
            'avg_weight' => ($row && $row->total > 0) ? round((float) $row->avg_weight, 1) : 0,
        ];
    }
}
