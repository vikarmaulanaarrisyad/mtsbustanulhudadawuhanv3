<?php

namespace App\Http\Controllers;

use App\Imports\StudentStatusImport;
use App\Models\StudentStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class StudentStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalStatuses = StudentStatus::count();
        $usedStatuses = StudentStatus::has('students')->count();
        $totalStudents = \App\Models\Student::count();

        return view('admin.academic.student_status.index', compact('totalStatuses', 'usedStatuses', 'totalStudents'));
    }

    public function data()
    {
        $query = StudentStatus::query()
            ->select(['id', 'student_status_name', 'created_at'])
            ->withCount('students');

        $totalStatuses = StudentStatus::count();
        $usedStatuses = StudentStatus::has('students')->count();

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('status_display', function ($q) {
                $name = e($q->student_status_name);
                $initial = e(strtoupper(mb_substr($q->student_status_name ?? 'S', 0, 1)));
                return '<div class="d-flex align-items-center" style="gap: 0.75rem;">'
                    . '<div class="adm-avatar-chip" style="width: 36px; height: 36px; font-size: 0.8rem; flex-shrink: 0;">' . $initial . '</div>'
                    . '<div>'
                    . '<div class="font-weight-bold text-dark">' . $name . '</div>'
                    . '<small class="text-muted">ID Status #' . (int) $q->id . '</small>'
                    . '</div></div>';
            })
            ->addColumn('students_badge', function ($q) {
                $count = (int) ($q->students_count ?? 0);
                $cls = $count > 0 ? 'badge-soft-emerald' : 'badge-soft-slate';
                return '<span class="badge ' . $cls . '"><i class="fas fa-users mr-1"></i>' . number_format($count) . ' Siswa</span>';
            })
            ->addColumn('created_label', function ($q) {
                return $q->created_at ? '<span class="text-muted" style="font-size: 0.82rem;">' . e($q->created_at->format('d M Y')) . '</span>' : '<span class="text-muted">-</span>';
            })
            ->addColumn('action', function ($q) {
                $showUrl    = e(route('student-status.show', $q->id));
                $destroyUrl = e(route('student-status.destroy', $q->id));
                $safeName   = e(addslashes($q->student_status_name ?? 'Status'));

                return '<div class="d-inline-flex align-items-center" style="gap: 0.35rem;">'
                    . '<button type="button" onclick="editForm(\'' . $showUrl . '\')" class="btn btn-sm btn-adm-icon" title="Edit Status">'
                    . '<i class="fas fa-pen text-primary"></i></button>'
                    . '<button type="button" onclick="deleteData(\'' . $destroyUrl . '\', \'' . $safeName . '\')" class="btn btn-sm btn-adm-icon" title="Hapus Status">'
                    . '<i class="fas fa-trash text-danger"></i></button>'
                    . '</div>';
            })
            ->rawColumns(['status_display', 'students_badge', 'created_label', 'action'])
            ->with('stats', [
                'total' => $totalStatuses,
                'used'  => $usedStatuses,
            ])
            ->toJson();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_status_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Maaf, inputan yang Anda masukkan salah. Silakan periksa kembali dan coba lagi.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Cek apakah kombinasi student_status_name sudah ada
            $exists = StudentStatus::where('student_status_name', $request->student_status_name)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Status tersebut sudah ada.',
                ], 409); // 409 Conflict
            }

            // Simpan data baru
            $query = StudentStatus::create([
                'student_status_name' => $request->student_status_name,
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Status berhasil ditambahkan.',
                'data' => $query
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $query = StudentStatus::findOrfail($id);

        return response()->json(['data' => $query]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $query = StudentStatus::findOrfail($id);

        return response()->json(['data' => $query]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'student_status_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Maaf, inputan yang Anda masukkan salah. Silakan periksa kembali dan coba lagi.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $query = StudentStatus::findOrfail($id);

            // Cek apakah kombinasi student_status_name sudah ada pada record lain
            $exists = StudentStatus::where('student_status_name', $request->student_status_name)
                ->where('id', '!=', $id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'Status tersebut sudah ada.',
                ], 409); // 409 Conflict
            }

            $data = [
                'student_status_name' => $request->student_status_name,
            ];

            $query->update($data);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Status berhasil diperbaharui.',
                'data' => $query
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $query = StudentStatus::findOrfail($id);
        $query->delete();

        return response()->json(['message' => 'Status berhasil dihapus.']);
    }

    public function importEXCEL(Request $request)
    {
        // Validasi file
        $validator = Validator::make($request->all(), [
            'excelFile' => 'required|file|mimes:xlsx,xls|max:2048', // Maks 2MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            // Proses import menggunakan Laravel Excel
            Excel::import(new StudentStatusImport, $request->file('excelFile'), null, \Maatwebsite\Excel\Excel::XLSX);

            return response()->json([
                'status' => 'success',
                'message' => 'File berhasil diupload dan diproses!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
