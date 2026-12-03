<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AlumniController extends Controller
{
    public function index()
    {
        $graduationYears = Student::where('student_status_id', 2)
            ->whereNotNull('academic_year_id')
            ->distinct()
            ->pluck('academic_year_id');

        $academicYears = AcademicYear::select(['id', 'academic_year'])
            ->whereIn('id', $graduationYears)
            ->orderBy('academic_year', 'desc')
            ->get();

        $summary = Student::where('student_status_id', 2)
            ->selectRaw('
                COUNT(*) as total_alumni,
                SUM(CASE WHEN jenis_kelamin = "L" THEN 1 ELSE 0 END) as male_count,
                SUM(CASE WHEN jenis_kelamin = "P" THEN 1 ELSE 0 END) as female_count,
                COUNT(DISTINCT academic_year_id) as cohort_count
            ')
            ->first();

        $totalAlumni  = (int) ($summary->total_alumni ?? 0);
        $maleAlumni   = (int) ($summary->male_count ?? 0);
        $femaleAlumni = (int) ($summary->female_count ?? 0);
        $totalCohorts = (int) ($summary->cohort_count ?? 0);

        return view('admin.academic.alumni.index', compact(
            'academicYears',
            'totalAlumni',
            'maleAlumni',
            'femaleAlumni',
            'totalCohorts'
        ));
    }

    public function data(Request $request)
    {
        $baseQuery = Student::query()
            ->where('student_status_id', 2)
            ->when($request->academic_year_id, fn($q) => $q->where('academic_year_id', $request->academic_year_id))
            ->when($request->jenis_kelamin, fn($q) => $q->where('jenis_kelamin', $request->jenis_kelamin));

        $summary = (clone $baseQuery)->selectRaw('
            COUNT(*) as total_alumni,
            SUM(CASE WHEN jenis_kelamin = "L" THEN 1 ELSE 0 END) as male_count,
            SUM(CASE WHEN jenis_kelamin = "P" THEN 1 ELSE 0 END) as female_count,
            COUNT(DISTINCT academic_year_id) as cohort_count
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
                'tanggal_keluar',
                'keterangan',
                'no_ijazah',
            ])
            ->with([
                'classGroup:id,class_group,sub_class_group',
                'academicYear:id,academic_year',
            ]);

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->filterColumn('nama_lengkap', function ($q, $keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nis', 'like', "%{$keyword}%")
                        ->orWhere('nisn', 'like', "%{$keyword}%")
                        ->orWhere('no_ijazah', 'like', "%{$keyword}%");
                });
            })
            ->addColumn('alumni_info', function ($s) {
                $name = e($s->nama_lengkap);
                $initial = e(strtoupper(mb_substr($s->nama_lengkap ?? 'A', 0, 2)));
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
            ->addColumn('nis_info', function ($s) {
                $nis  = e($s->nis ?: '-');
                $nisn = e($s->nisn ?: '-');
                return '<div class="font-weight-semibold text-dark" style="font-size: 0.84rem;">NIS: ' . $nis . '</div>'
                    . '<small class="text-muted">NISN: ' . $nisn . '</small>';
            })
            ->addColumn('ta_lulus', function ($s) {
                $year = e($s->academicYear->academic_year ?? '-');
                $kelas = $s->classGroup
                    ? e(trim($s->classGroup->class_group . ' ' . $s->classGroup->sub_class_group))
                    : '-';

                return '<div class="d-flex flex-column align-items-start" style="gap: 0.25rem;">'
                    . '<span class="badge badge-soft-emerald"><i class="fas fa-graduation-cap mr-1"></i>' . $year . '</span>'
                    . '<small class="text-muted">Kelas akhir: ' . $kelas . '</small>'
                    . '</div>';
            })
            ->addColumn('exit_date', function ($s) {
                if (!$s->tanggal_keluar) {
                    return '<span class="text-muted">-</span>';
                }
                $formatted = $s->tanggal_keluar instanceof \Carbon\Carbon
                    ? $s->tanggal_keluar->format('d M Y')
                    : e($s->tanggal_keluar);
                return '<span class="text-dark" style="font-size: 0.84rem;">' . $formatted . '</span>';
            })
            ->addColumn('notes', function ($s) {
                $note = $s->keterangan ? e(\Illuminate\Support\Str::limit($s->keterangan, 60)) : '<span class="text-muted">-</span>';
                return '<span style="font-size: 0.82rem;">' . $note . '</span>';
            })
            ->addColumn('action', function ($s) {
                $sklUrl = e(route('graduations.print-skl', $s->id));
                return '<div class="d-inline-flex align-items-center" style="gap: 0.35rem;">'
                    . '<button type="button" onclick="showAlumniDetail(' . (int) $s->id . ')" class="btn btn-sm btn-adm-icon" title="Detail Alumni">'
                    . '<i class="fas fa-eye text-info"></i></button>'
                    . '<a href="' . $sklUrl . '" target="_blank" class="btn btn-sm btn-adm-icon" title="Cetak SKL">'
                    . '<i class="fas fa-print text-success"></i></a>'
                    . '</div>';
            })
            ->rawColumns(['alumni_info', 'nis_info', 'ta_lulus', 'exit_date', 'notes', 'action'])
            ->with('stats', [
                'total'   => (int) ($summary->total_alumni ?? 0),
                'male'    => (int) ($summary->male_count ?? 0),
                'female'  => (int) ($summary->female_count ?? 0),
                'cohorts' => (int) ($summary->cohort_count ?? 0),
            ])
            ->toJson();
    }
}
