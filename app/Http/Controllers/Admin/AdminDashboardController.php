<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Category;
use App\Models\ClassGroup;
use App\Models\Page;
use App\Models\Post;
use App\Models\PpdbRegistrant;
use App\Models\SchoolAgenda;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Subject;
use App\Models\Tag;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $academicYear = AcademicYear::with('semester')->where('current_semester', 1)->first();

        // Core KPI Counts (lightweight indexed COUNT queries)
        $studentsCount = Student::where('is_active', true)->count();
        $teachersCount = Teacher::count();
        $subjectsCount = Subject::count();
        $classesCount = ClassGroup::count();

        // Attendance Today
        $teacherAttendanceCount = Attendance::where('date', $today)->count();
        $studentAttendanceCount = StudentAttendance::where('date', $today)->count();

        // PPDB & Content Summary
        $ppdbCount = PpdbRegistrant::count();
        $ppdbPendingCount = PpdbRegistrant::where('status', PpdbRegistrant::STATUS_PENDING)->count();
        $postsCount = Post::count();
        $categoriesCount = Category::count();
        $tagsCount = Tag::count();
        $pageCount = Page::count();
        $agendaCount = SchoolAgenda::count();

        // Dropdown Filter Data (small lookup table)
        $classGroups = ClassGroup::orderBy('class_group')->orderBy('sub_class_group')->get();

        // Optimized 7-day trend (2 grouped queries instead of 14)
        $attendanceTrend = $this->getAttendanceTrend();

        return view('admin.dashboard.index', compact(
            'today',
            'academicYear',
            'studentsCount',
            'teachersCount',
            'subjectsCount',
            'classesCount',
            'teacherAttendanceCount',
            'studentAttendanceCount',
            'ppdbCount',
            'ppdbPendingCount',
            'postsCount',
            'categoriesCount',
            'tagsCount',
            'pageCount',
            'agendaCount',
            'classGroups',
            'attendanceTrend'
        ));
    }

    /**
     * Server-Side DataTables: Log Presensi Siswa (capable of handling tens of thousands of rows)
     */
    public function attendancesData(Request $request)
    {
        $query = StudentAttendance::query()
            ->select([
                'student_attendances.id',
                'student_attendances.student_id',
                'student_attendances.class_group_id',
                'student_attendances.date',
                'student_attendances.time',
                'student_attendances.status',
            ])
            ->with([
                'student:id,nama_lengkap,nis',
                'classGroup:id,class_group,sub_class_group',
            ]);

        if ($request->filled('date')) {
            $query->whereDate('student_attendances.date', $request->input('date'));
        }

        if ($request->filled('class_group_id')) {
            $query->where('student_attendances.class_group_id', $request->input('class_group_id'));
        }

        if ($request->filled('status')) {
            $query->where('student_attendances.status', $request->input('status'));
        }

        $query->orderByDesc('student_attendances.date')
              ->orderByDesc('student_attendances.time')
              ->orderByDesc('student_attendances.id');

        return datatables($query)
            ->addIndexColumn()
            ->filterColumn('student_name', function ($q, $keyword) {
                $q->whereHas('student', function ($sub) use ($keyword) {
                    $sub->where('nama_lengkap', 'LIKE', "%{$keyword}%")
                        ->orWhere('nis', 'LIKE', "%{$keyword}%");
                });
            })
            ->editColumn('date', function ($row) {
                $dateStr = $row->date ? $row->date->format('d M Y') : '-';
                $timeStr = $row->time ? substr((string) $row->time, 0, 5) . ' WIB' : '-';
                return '<div class="font-weight-bold text-dark">' . e($timeStr) . '</div>'
                    . '<small class="text-muted">' . e($dateStr) . '</small>';
            })
            ->addColumn('student_name', function ($row) {
                $name = $row->student->nama_lengkap ?? '-';
                $nis = $row->student->nis ?? '-';
                $initial = strtoupper(substr($name, 0, 1));
                return '<div class="d-flex align-items-center" style="gap:10px;">'
                    . '<span class="adm-avatar-chip">' . e($initial) . '</span>'
                    . '<div><div class="font-weight-bold text-dark">' . e($name) . '</div>'
                    . '<small class="text-muted">NIS: ' . e($nis) . '</small></div></div>';
            })
            ->addColumn('kelas', function ($row) {
                $kelas = $row->classGroup->kelas_lengkap ?? ($row->classGroup->group_name ?? '-');
                return '<span class="badge badge-light border px-2 py-1 font-weight-semibold">' . e($kelas) . '</span>';
            })
            ->editColumn('status', function ($row) {
                return '<span class="badge badge-' . e($row->status_color) . ' badge-pill px-3 py-1">' . e($row->status_label) . '</span>';
            })
            ->rawColumns(['date', 'student_name', 'kelas', 'status'])
            ->make(true);
    }

    /**
     * Server-Side DataTables: Direktori Cepat Siswa (SQL pagination + selective columns)
     */
    public function studentsData(Request $request)
    {
        $query = Student::query()
            ->select([
                'students.id',
                'students.nis',
                'students.nisn',
                'students.nama_lengkap',
                'students.jenis_kelamin',
                'students.is_active',
                'students.student_class_group_id',
                'students.student_status_id',
            ])
            ->with([
                'classGroup:id,class_group,sub_class_group',
                'studentStatus:id,student_status_name',
            ]);

        if ($request->input('active_filter', '1') === '1') {
            $query->where('students.is_active', true);
        } elseif ($request->input('active_filter') === '0') {
            $query->where('students.is_active', false);
        }

        if ($request->filled('class_group_id')) {
            $query->where('students.student_class_group_id', $request->input('class_group_id'));
        }

        if ($request->filled('gender')) {
            $query->where('students.jenis_kelamin', $request->input('gender'));
        }

        $query->orderBy('students.nama_lengkap', 'asc');

        return datatables($query)
            ->addIndexColumn()
            ->filterColumn('nama_lengkap', function ($q, $keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('students.nama_lengkap', 'LIKE', "%{$keyword}%")
                        ->orWhere('students.nis', 'LIKE', "%{$keyword}%")
                        ->orWhere('students.nisn', 'LIKE', "%{$keyword}%");
                });
            })
            ->editColumn('nama_lengkap', function ($s) {
                $initial = strtoupper(substr($s->nama_lengkap ?? 'S', 0, 1));
                return '<div class="d-flex align-items-center" style="gap:10px;">'
                    . '<span class="adm-avatar-chip">' . e($initial) . '</span>'
                    . '<div><div class="font-weight-bold text-dark">' . e($s->nama_lengkap) . '</div>'
                    . '<small class="text-muted">NIS: ' . e($s->nis ?: '-') . ' &bull; NISN: ' . e($s->nisn ?: '-') . '</small></div></div>';
            })
            ->addColumn('kelas', function ($s) {
                $kelas = $s->kelas_lengkap ?? ($s->classGroup->group_name ?? '-');
                return '<span class="badge badge-light border px-2 py-1 font-weight-semibold">' . e($kelas) . '</span>';
            })
            ->editColumn('jenis_kelamin', function ($s) {
                if ($s->jenis_kelamin === 'L') {
                    return '<span class="badge badge-pill px-2 py-1" style="background:#e0f2fe;color:#0369a1;">Laki-laki</span>';
                }
                if ($s->jenis_kelamin === 'P') {
                    return '<span class="badge badge-pill px-2 py-1" style="background:#fce7f3;color:#be185d;">Perempuan</span>';
                }
                return '<span class="text-muted">-</span>';
            })
            ->addColumn('status_badge', function ($s) {
                $label = $s->studentStatus->student_status_name ?? ($s->is_active ? 'Aktif' : 'Non-Aktif');
                $cls = $s->is_active ? 'badge-success' : 'badge-secondary';
                return '<span class="badge ' . $cls . ' badge-pill px-3 py-1">' . e($label) . '</span>';
            })
            ->addColumn('action', function ($s) {
                return '<a href="' . route('students.index') . '" class="btn btn-xs btn-outline-success rounded-pill px-3 font-weight-bold">'
                    . '<i class="fas fa-external-link-alt mr-1"></i> Kelola</a>';
            })
            ->rawColumns(['nama_lengkap', 'kelas', 'jenis_kelamin', 'status_badge', 'action'])
            ->make(true);
    }

    /**
     * Server-Side DataTables: Pendaftar PPDB (SQL pagination + status filter)
     */
    public function ppdbData(Request $request)
    {
        $query = PpdbRegistrant::query()
            ->select([
                'ppdb_registrants.id',
                'ppdb_registrants.registration_number',
                'ppdb_registrants.nama_lengkap',
                'ppdb_registrants.asal_sekolah',
                'ppdb_registrants.admission_type_id',
                'ppdb_registrants.selection_score',
                'ppdb_registrants.status',
                'ppdb_registrants.created_at',
            ])
            ->with(['admissionType:id,admission_type_name']);

        if ($request->filled('status')) {
            $query->where('ppdb_registrants.status', $request->input('status'));
        }

        $query->orderByDesc('ppdb_registrants.id');

        return datatables($query)
            ->addIndexColumn()
            ->filterColumn('nama_lengkap', function ($q, $keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('ppdb_registrants.nama_lengkap', 'LIKE', "%{$keyword}%")
                        ->orWhere('ppdb_registrants.asal_sekolah', 'LIKE', "%{$keyword}%")
                        ->orWhere('ppdb_registrants.registration_number', 'LIKE', "%{$keyword}%");
                });
            })
            ->editColumn('registration_number', function ($r) {
                $tgl = $r->created_at ? $r->created_at->format('d M Y') : '-';
                return '<div class="font-weight-bold text-dark">' . e($r->registration_number) . '</div>'
                    . '<small class="text-muted">' . e($tgl) . '</small>';
            })
            ->editColumn('nama_lengkap', function ($r) {
                return '<div class="font-weight-bold text-dark">' . e($r->nama_lengkap) . '</div>'
                    . '<small class="text-muted">' . e($r->asal_sekolah ?: '-') . '</small>';
            })
            ->addColumn('jalur', function ($r) {
                return '<span class="badge badge-light border px-2 py-1">' . e($r->admissionType->admission_type_name ?? '-') . '</span>';
            })
            ->editColumn('selection_score', function ($r) {
                return '<span class="font-weight-bold text-dark">' . number_format((float) $r->selection_score, 2) . '</span>';
            })
            ->editColumn('status', function ($r) {
                $color = $r->status_color ?? 'secondary';
                $label = $r->status_label ?? $r->status;
                return '<span class="badge badge-' . e($color) . ' badge-pill px-3 py-1">' . e($label) . '</span>';
            })
            ->rawColumns(['registration_number', 'nama_lengkap', 'jalur', 'selection_score', 'status'])
            ->make(true);
    }

    /**
     * 7-Day attendance trend aggregated in 2 SQL queries (fast even on 100k+ attendance rows).
     */
    private function getAttendanceTrend(): array
    {
        $startDate = Carbon::today()->subDays(6)->toDateString();
        $endDate = Carbon::today()->toDateString();

        $studentByDate = StudentAttendance::select(DB::raw('DATE(date) as d'), DB::raw('COUNT(*) as total'))
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(date)'))
            ->pluck('total', 'd');

        $teacherByDate = Attendance::select(DB::raw('DATE(date) as d'), DB::raw('COUNT(*) as total'))
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(date)'))
            ->pluck('total', 'd');

        $days = [];
        $studentCounts = [];
        $teacherCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $dateObj = Carbon::today()->subDays($i);
            $key = $dateObj->toDateString();
            $days[] = $dateObj->format('d M');
            $studentCounts[] = (int) ($studentByDate[$key] ?? 0);
            $teacherCounts[] = (int) ($teacherByDate[$key] ?? 0);
        }

        return [
            'labels' => $days,
            'students' => $studentCounts,
            'teachers' => $teacherCounts,
        ];
    }
}
