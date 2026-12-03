<?php

namespace App\Http\Controllers;

use App\Exports\TeachersTemplateExport;
use App\Imports\TeachersImport;
use App\Models\Position;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class TeacherController extends Controller
{
    public function downloadTemplate()
    {
        return Excel::download(new TeachersTemplateExport, 'template_guru.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        try {
            Excel::import(new TeachersImport, $request->file('file'));
            return response()->json([
                'message' => 'Data guru berhasil diimport',
                'stats' => $this->getSummaryStats(),
            ]);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMsg = 'Terdapat kesalahan pada file Excel:<br><br>';
            foreach ($failures as $failure) {
                $errorMsg .= '<b>Baris ' . $failure->row() . '</b> (' . $failure->attribute() . '): ' . $failure->errors()[0] . '<br>';
            }
            return response()->json(['message' => $errorMsg], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mengimport data: ' . $e->getMessage()], 500);
        }
    }

    public function index()
    {
        $users = User::whereDoesntHave('teacher')
            ->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'Super Admin');
            })
            ->orderBy('name')
            ->get();

        $stats = $this->getSummaryStats();
        $stats['kepala_madrasah'] = get_kepala_madrasah();

        $positions = Position::where('is_active', true)->orderBy('sort_order')->get();
        $educatorPositions = $positions->where('category', 'pendidik');
        $structuralPositions = $positions->where('category', 'struktural');

        return view('admin.teachers.index', compact('users', 'stats', 'positions', 'educatorPositions', 'structuralPositions'));
    }

    /**
     * High-performance Server-Side DataTables endpoint for thousands of teachers/staff.
     */
    public function data(Request $request)
    {
        $query = Teacher::query()
            ->select([
                'teachers.id',
                'teachers.user_id',
                'teachers.name',
                'teachers.nip',
                'teachers.nuptk',
                'teachers.gender',
                'teachers.position',
                'teachers.additional_duty',
                'teachers.rank',
                'teachers.employment_status',
                'teachers.education',
                'teachers.major',
                'teachers.certification_status',
                'teachers.created_at',
            ])
            ->with(['user:id,profile_photo_path']);

        if ($request->filled('gender')) {
            $query->where('teachers.gender', $request->input('gender'));
        }

        if ($request->filled('employment_status')) {
            $query->where('teachers.employment_status', $request->input('employment_status'));
        }

        if ($request->filled('certification_status') && $request->input('certification_status') !== '') {
            $query->where('teachers.certification_status', (bool) ((int) $request->input('certification_status')));
        }

        if ($request->filled('duty_filter')) {
            if ($request->input('duty_filter') === 'struktural') {
                $query->whereNotNull('teachers.additional_duty')->where('teachers.additional_duty', '!=', '');
            } elseif ($request->input('duty_filter') === 'tu') {
                $query->where(function ($sub) {
                    $sub->where('teachers.position', 'LIKE', '%TU%')
                        ->orWhere('teachers.position', 'LIKE', '%Tata Usaha%')
                        ->orWhere('teachers.position', 'LIKE', '%Kepala Urusan%');
                });
            }
        }

        $query->orderByDesc('teachers.id');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->filterColumn('name', function ($q, $keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('teachers.name', 'LIKE', "%{$keyword}%")
                        ->orWhere('teachers.nip', 'LIKE', "%{$keyword}%")
                        ->orWhere('teachers.nuptk', 'LIKE', "%{$keyword}%")
                        ->orWhere('teachers.position', 'LIKE', "%{$keyword}%")
                        ->orWhere('teachers.additional_duty', 'LIKE', "%{$keyword}%")
                        ->orWhere('teachers.major', 'LIKE', "%{$keyword}%");
                });
            })
            ->editColumn('name', function ($r) {
                $initial = strtoupper(substr(trim($r->name ?? 'G'), 0, 1));
                $genderBadge = '';
                if ($r->gender === 'L') {
                    $genderBadge = '<span class="badge badge-pill px-2 py-0 ml-1" style="background:#e0f2fe;color:#0369a1;font-size:0.68rem;">L</span>';
                } elseif ($r->gender === 'P') {
                    $genderBadge = '<span class="badge badge-pill px-2 py-0 ml-1" style="background:#fce7f3;color:#be185d;font-size:0.68rem;">P</span>';
                }
                $eduInfo = trim(($r->education ?: '') . ($r->major ? ' &bull; ' . $r->major : ''));
                return '<div class="d-flex align-items-center" style="gap: 11px;">'
                    . '<span class="adm-avatar-chip" style="width:38px;height:38px;border-radius:11px;font-size:0.9rem;">' . e($initial) . '</span>'
                    . '<div>'
                    . '<div class="font-weight-bold text-dark">' . e($r->name) . $genderBadge . '</div>'
                    . '<small class="text-muted">' . ($eduInfo !== '' ? $eduInfo : 'Pendidik / Staf Madrasah') . '</small>'
                    . '</div></div>';
            })
            ->editColumn('nip', function ($r) {
                $nip = $r->nip ?: '-';
                $nuptk = $r->nuptk ? '<small class="text-muted d-block">NUPTK: ' . e($r->nuptk) . '</small>' : '';
                return '<div class="font-weight-semibold text-dark small">' . e($nip) . '</div>' . $nuptk;
            })
            ->editColumn('position', function ($r) {
                $pos = '<div class="font-weight-bold text-dark small">' . e($r->position ?: '-') . '</div>';
                $duty = '';
                if (!empty($r->additional_duty)) {
                    $duty = '<span class="badge badge-pill mt-1 px-2 py-1" style="background:var(--adm-gold-soft);color:#92400e;font-size:0.7rem;font-weight:700;">'
                        . '<i class="fas fa-star mr-1"></i>' . e($r->additional_duty) . '</span>';
                }
                return $pos . $duty;
            })
            ->addColumn('status_kepegawaian', function ($r) {
                $emp = $r->employment_status
                    ? '<span class="badge badge-light border px-2 py-1 font-weight-bold text-dark">' . e($r->employment_status) . '</span>'
                    : '<span class="text-muted small">-</span>';
                $rank = $r->rank ? '<small class="text-muted d-block mt-1">' . e($r->rank) . '</small>' : '';
                $cert = $r->certification_status
                    ? '<span class="badge badge-pill mt-1 px-2 py-1" style="background:#dcfce7;color:#166534;font-size:0.68rem;font-weight:700;"><i class="fas fa-check-circle mr-1"></i>Sertifikasi</span>'
                    : '';
                return '<div>' . $emp . ' ' . $cert . $rank . '</div>';
            })
            ->addColumn('action', function ($r) {
                $showUrl = route('teachers.show', $r->id);
                $delUrl = route('teachers.destroy', $r->id);
                $safeName = e(addslashes($r->name));
                return '<div class="d-inline-flex align-items-center" style="gap: 5px;">'
                    . '<button type="button" onclick="detailForm(\'' . $showUrl . '\')" class="btn btn-xs btn-light border rounded-lg px-2 py-1 text-secondary" title="Lihat Detail"><i class="fas fa-eye"></i></button>'
                    . '<button type="button" onclick="editForm(\'' . $showUrl . '\')" class="btn btn-xs btn-outline-success rounded-lg px-2 py-1" title="Edit"><i class="fas fa-pencil-alt"></i></button>'
                    . '<button type="button" onclick="deleteData(\'' . $delUrl . '\', \'' . $safeName . '\')" class="btn btn-xs btn-outline-danger rounded-lg px-2 py-1" title="Hapus"><i class="fas fa-trash-alt"></i></button>'
                    . '</div>';
            })
            ->rawColumns(['name', 'nip', 'position', 'status_kepegawaian', 'action'])
            ->with('stats', $this->getSummaryStats())
            ->make(true);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:150',
            'nip' => 'nullable|max:30',
            'position' => 'nullable|string|max:100',
            'additional_duty' => 'nullable|string|max:100',
            'rank' => 'nullable|string|max:100',
            'nik' => 'nullable|max:16',
            'nuptk' => 'nullable|string|max:20',
            'gender' => 'nullable|in:L,P',
            'place_of_birth' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'employment_status' => 'nullable|string|max:50',
            'education' => 'nullable|string|max:50',
            'major' => 'nullable|string|max:100',
            'university' => 'nullable|string|max:150',
            'start_date' => 'nullable|date',
            'certification_status' => 'nullable|boolean',
            'bank_name' => 'nullable|string|max:50',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:100',
            'base_salary' => 'nullable|numeric',
        ];

        $request->validate($rules);

        $uniqueDuties = ['Kepala Madrasah', 'Bendahara Madrasah', 'Bendahara BOS', 'Kepala Tata Usaha', 'Waka Kurikulum', 'Waka Kesiswaan', 'Waka Sarana Prasarana', 'Waka Humas'];
        if ($request->additional_duty && in_array($request->additional_duty, $uniqueDuties)) {
            $exists = Teacher::where('additional_duty', $request->additional_duty)->exists();
            if ($exists) {
                $holder = Teacher::where('additional_duty', $request->additional_duty)->first();
                return response()->json(['message' => "Jabatan <b>{$request->additional_duty}</b> sudah diisi oleh <b>{$holder->name}</b>. Silakan kosongkan jabatan guru tersebut terlebih dahulu."], 422);
            }
        }

        Teacher::create($request->all());
        return response()->json([
            'message' => 'Guru/Staf berhasil ditambahkan',
            'stats' => $this->getSummaryStats(),
        ]);
    }

    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);
        $data = $teacher->toArray();

        foreach (['date_of_birth', 'start_date'] as $dateField) {
            if (!empty($data[$dateField])) {
                $data[$dateField] = \Carbon\Carbon::parse($data[$dateField])->format('Y-m-d');
            }
        }

        if (!empty($data['base_salary'])) {
            $data['base_salary'] = (int) $data['base_salary'];
        }

        return response()->json(['data' => $data]);
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $rules = [
            'name' => 'required|string|max:150',
            'nip' => 'nullable|max:30',
            'position' => 'nullable|string|max:100',
            'additional_duty' => 'nullable|string|max:100',
            'rank' => 'nullable|string|max:100',
            'nik' => 'nullable|max:16',
            'nuptk' => 'nullable|string|max:20',
            'gender' => 'nullable|in:L,P',
            'place_of_birth' => 'nullable|string|max:100',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'employment_status' => 'nullable|string|max:50',
            'education' => 'nullable|string|max:50',
            'major' => 'nullable|string|max:100',
            'university' => 'nullable|string|max:150',
            'start_date' => 'nullable|date',
            'certification_status' => 'nullable|boolean',
            'bank_name' => 'nullable|string|max:50',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:100',
            'base_salary' => 'nullable|numeric',
        ];
        $request->validate($rules);

        $uniqueDuties = ['Kepala Madrasah', 'Bendahara Madrasah', 'Bendahara BOS', 'Kepala Tata Usaha', 'Waka Kurikulum', 'Waka Kesiswaan', 'Waka Sarana Prasarana', 'Waka Humas'];
        if ($request->additional_duty && in_array($request->additional_duty, $uniqueDuties)) {
            $exists = Teacher::where('additional_duty', $request->additional_duty)
                ->where('id', '!=', $id)
                ->exists();
            if ($exists) {
                $holder = Teacher::where('additional_duty', $request->additional_duty)->first();
                return response()->json(['message' => "Jabatan <b>{$request->additional_duty}</b> sudah diisi oleh <b>{$holder->name}</b>. Silakan kosongkan jabatan guru tersebut terlebih dahulu."], 422);
            }
        }

        $teacher->update($request->all());
        return response()->json([
            'message' => 'Guru/Staf berhasil diperbarui',
            'stats' => $this->getSummaryStats(),
        ]);
    }

    public function destroy($id)
    {
        Teacher::findOrFail($id)->delete();
        return response()->json([
            'message' => 'Guru/Staf berhasil dihapus',
            'stats' => $this->getSummaryStats(),
        ]);
    }

    private function getSummaryStats(): array
    {
        $row = Teacher::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN gender = 'L' THEN 1 ELSE 0 END) as laki,
            SUM(CASE WHEN gender = 'P' THEN 1 ELSE 0 END) as perempuan,
            SUM(CASE WHEN certification_status = 1 THEN 1 ELSE 0 END) as certified,
            SUM(CASE WHEN position LIKE '%TU%' OR position LIKE '%Tata Usaha%' OR position LIKE '%Kepala Urusan%' THEN 1 ELSE 0 END) as tu
        ")->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'laki' => (int) ($row->laki ?? 0),
            'perempuan' => (int) ($row->perempuan ?? 0),
            'certified' => (int) ($row->certified ?? 0),
            'tu' => (int) ($row->tu ?? 0),
        ];
    }
}
