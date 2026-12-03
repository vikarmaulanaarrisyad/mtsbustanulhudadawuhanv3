<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassGroup;
use App\Models\AcademicYear;
use App\Models\StudentHistory;
use App\Models\StudentStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class StudentPlacementController extends Controller
{
    public function index()
    {
        $academicYears = AcademicYear::with('semester:id,semester_name')
            ->select(['id', 'academic_year', 'semester_id'])
            ->orderBy('academic_year', 'desc')
            ->get();

        // We get all class groups, frontend filters them by academic year & promotion level
        $classGroups = ClassGroup::select(['id', 'academic_year_id', 'class_level', 'class_group', 'sub_class_group'])
            ->orderBy('class_group')
            ->orderBy('sub_class_group')
            ->get();

        $studentStatuses = StudentStatus::select(['id', 'student_status_name'])->get();

        return view('admin.academic.placements.index', compact('academicYears', 'classGroups', 'studentStatuses'));
    }

    public function data(Request $request)
    {
        // Base query for accurate SQL-level KPI statistics (across all pages)
        $baseQuery = Student::query()
            ->where('is_active', true)
            ->when($request->academic_year_id, function ($q) use ($request) {
                if ($request->academic_year_id === 'none') {
                    return $q->whereNull('academic_year_id');
                }
                return $q->where('academic_year_id', $request->academic_year_id);
            })
            ->when($request->class_level, fn($q) => $q->where('current_class_level', $request->class_level))
            ->when($request->status_id, fn($q) => $q->where('student_status_id', $request->status_id));

        $summary = (clone $baseQuery)->selectRaw('
            COUNT(*) as total_count,
            SUM(CASE WHEN student_class_group_id IS NULL THEN 1 ELSE 0 END) as unassigned_count,
            SUM(CASE WHEN student_class_group_id IS NOT NULL THEN 1 ELSE 0 END) as assigned_count
        ')->first();

        $query = (clone $baseQuery)
            ->select([
                'id',
                'nis',
                'nisn',
                'nama_lengkap',
                'jenis_kelamin',
                'student_class_group_id',
                'academic_year_id',
                'student_status_id',
                'current_class_level',
            ])
            ->with([
                'classGroup:id,class_group,sub_class_group',
                'academicYear:id,academic_year',
                'studentStatus:id,student_status_name',
                'histories' => function ($h) {
                    $h->select(['id', 'student_id', 'class_group_id'])
                        ->whereNotNull('class_group_id')
                        ->latest('id')
                        ->with('classGroup:id,class_group,sub_class_group');
                },
            ])
            ->when($request->placement_status, function ($q) use ($request) {
                if ($request->placement_status === 'unassigned') {
                    return $q->whereNull('student_class_group_id');
                } elseif ($request->placement_status === 'assigned') {
                    return $q->whereNotNull('student_class_group_id');
                }
                return $q;
            });

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->filterColumn('nama_lengkap', function ($q, $keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nis', 'like', "%{$keyword}%")
                        ->orWhere('nisn', 'like', "%{$keyword}%");
                });
            })
            ->addColumn('checkbox', function ($s) {
                return '<input type="checkbox" name="student_ids[]" value="' . (int) $s->id . '" class="student-checkbox" aria-label="Pilih siswa">';
            })
            ->addColumn('nis_display', function ($s) {
                $nis = e($s->nis ?: '-');
                $nisn = e($s->nisn ?: '-');
                return '<div class="font-weight-semibold text-dark" style="font-size: 0.84rem;">' . $nis . '</div>'
                    . '<small class="text-muted">NISN: ' . $nisn . '</small>';
            })
            ->addColumn('student_display', function ($s) {
                $name = e($s->nama_lengkap);
                $initial = e(strtoupper(mb_substr($s->nama_lengkap ?? 'S', 0, 2)));
                $isFemale = $s->jenis_kelamin === 'P';
                $avatarBg = $isFemale
                    ? 'background: linear-gradient(135deg, #be185d, #ec4899);'
                    : 'background: linear-gradient(135deg, #0b6e5e, #05352d);';
                $genderBadge = $isFemale
                    ? '<span class="badge badge-soft-rose"><i class="fas fa-venus mr-1"></i>Perempuan</span>'
                    : '<span class="badge badge-soft-blue"><i class="fas fa-mars mr-1"></i>Laki-laki</span>';

                return '<div class="d-flex align-items-center" style="gap: 0.7rem;">'
                    . '<div class="adm-avatar-chip" style="width: 36px; height: 36px; font-size: 0.74rem; flex-shrink: 0; ' . $avatarBg . '">' . $initial . '</div>'
                    . '<div style="min-width: 0;">'
                    . '<div class="font-weight-bold text-dark" style="line-height: 1.3;">' . $name . '</div>'
                    . '<div class="mt-1">' . $genderBadge . '</div>'
                    . '</div></div>';
            })
            ->addColumn('kelas_info', function ($s) {
                $level = $s->current_class_level
                    ? '<span class="badge badge-soft-blue">Tingkat ' . e($s->current_class_level) . '</span>'
                    : '<span class="badge badge-soft-slate">Belum ditentukan</span>';

                $lastHistory = $s->histories->first();
                if ($lastHistory && $lastHistory->classGroup) {
                    $cg = $lastHistory->classGroup;
                    $lastClass = '<span class="text-muted"><i class="fas fa-history mr-1"></i>' . e(trim($cg->class_group . ' ' . $cg->sub_class_group)) . '</span>';
                } else {
                    $lastClass = '<span class="text-muted"><i class="fas fa-sparkles mr-1"></i>Siswa Baru</span>';
                }

                return '<div class="d-flex flex-column align-items-start" style="gap: 0.25rem;">'
                    . $level
                    . '<small>' . $lastClass . '</small>'
                    . '</div>';
            })
            ->addColumn('placement_status', function ($s) {
                if ($s->student_class_group_id && $s->classGroup) {
                    $label = e(trim($s->classGroup->class_group . ' ' . $s->classGroup->sub_class_group));
                    return '<span class="badge badge-soft-emerald"><i class="fas fa-check-circle mr-1"></i>' . $label . '</span>';
                }
                return '<span class="badge badge-soft-amber"><i class="fas fa-clock mr-1"></i>Belum Ditempatkan</span>';
            })
            ->addColumn('status', fn($s) => e($s->studentStatus->student_status_name ?? '-'))
            ->rawColumns(['checkbox', 'nis_display', 'student_display', 'kelas_info', 'placement_status'])
            ->with('stats', [
                'total'      => (int) ($summary->total_count ?? 0),
                'unassigned' => (int) ($summary->unassigned_count ?? 0),
                'assigned'   => (int) ($summary->assigned_count ?? 0),
            ])
            ->toJson();
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array|min:1',
            'target_academic_year_id' => 'required|exists:academic_years,id',
            'target_class_group_id' => 'required|exists:class_groups,id',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->student_ids as $id) {
                $student = Student::findOrFail($id);
                
                $this->assignToClass($student, $request->target_class_group_id, $request->target_academic_year_id);
            }

            DB::commit();
            return response()->json(['message' => 'Penempatan rombel berhasil dilakukan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function autoPlacement(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_group_ids' => 'required|array|min:1',
            'max_capacity' => 'required|integer|min:1',
            'gender_balanced' => 'nullable',
        ]);

        $students = Student::where('is_active', true)
            ->whereNull('student_class_group_id')
            ->orderBy('nama_lengkap')
            ->get();

        if ($students->isEmpty()) {
            return response()->json(['message' => 'Tidak ada siswa baru (tanpa kelas) yang tersedia untuk dipindahkan.'], 422);
        }

        $classGroups = ClassGroup::whereIn('id', $request->class_group_ids)->get();
        $totalCapacity = 0;
        
        // Hitung sisa kapasitas riil di setiap kelas
        $classCapacityMap = [];
        foreach ($classGroups as $cg) {
            $currentCount = Student::where('student_class_group_id', $cg->id)->count();
            $remaining = $request->max_capacity - $currentCount;
            if ($remaining > 0) {
                $classCapacityMap[] = [
                    'id' => $cg->id,
                    'remaining' => $remaining,
                    'current' => $currentCount
                ];
                $totalCapacity += $remaining;
            }
        }

        if ($students->count() > $totalCapacity) {
            return response()->json(['message' => 'Jumlah siswa (' . $students->count() . ') melebihi total sisa kapasitas kelas yang dipilih (' . $totalCapacity . ').'], 422);
        }

        try {
            DB::beginTransaction();

            $successCount = 0;
            
            if ($request->gender_balanced) {
                $males = $students->where('jenis_kelamin', 'L')->values();
                $females = $students->where('jenis_kelamin', 'P')->values();
                
                $mIndex = 0;
                $fIndex = 0;

                // Loop pembagian bergantian L & P agar merata
                while ($mIndex < $males->count() || $fIndex < $females->count()) {
                    foreach ($classCapacityMap as &$class) {
                        if ($class['remaining'] <= 0) continue;

                        // Coba masukkan Laki-laki
                        if ($mIndex < $males->count()) {
                            $this->assignToClass($males[$mIndex], $class['id'], $request->academic_year_id);
                            $class['remaining']--;
                            $mIndex++;
                            $successCount++;
                        }

                        if ($class['remaining'] <= 0) continue;

                        // Coba masukkan Perempuan
                        if ($fIndex < $females->count()) {
                            $this->assignToClass($females[$fIndex], $class['id'], $request->academic_year_id);
                            $class['remaining']--;
                            $fIndex++;
                            $successCount++;
                        }
                    }
                    
                    // Break if all students assigned
                    if ($mIndex >= $males->count() && $fIndex >= $females->count()) break;
                }
            } else {
                // Pembagian biasa (tanpa balancing gender)
                $sIndex = 0;
                foreach ($classCapacityMap as $class) {
                    for ($i = 0; $i < $class['remaining']; $i++) {
                        if ($sIndex >= $students->count()) break;
                        $this->assignToClass($students[$sIndex], $class['id'], $request->academic_year_id);
                        $sIndex++;
                        $successCount++;
                    }
                    if ($sIndex >= $students->count()) break;
                }
            }

            DB::commit();
            return response()->json(['message' => "Berhasil memindahkan {$successCount} siswa ke dalam " . count($request->class_group_ids) . " rombel secara otomatis."]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    private function assignToClass($student, $classId, $academicYearId)
    {
        $class = ClassGroup::find($classId);

        StudentHistory::create([
            'student_id' => $student->id,
            'academic_year_id' => $academicYearId,
            'class_group_id' => $classId,
            'status' => 'enrolled',
            'notes' => 'Penempatan Rombel',
            'entry_date' => now(),
        ]);

        $student->update([
            'academic_year_id' => $academicYearId,
            'student_class_group_id' => $classId,
            'current_class_level' => $class->class_level ?? $student->current_class_level
        ]);
    }
}
