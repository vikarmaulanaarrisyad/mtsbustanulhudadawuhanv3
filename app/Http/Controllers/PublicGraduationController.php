<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\GraduationSetting;
use App\Models\MailSetting;
use App\Models\Setting;
use App\Services\DocumentVerificationService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PublicGraduationController extends Controller
{
    /**
     * Display the public graduation checker search portal.
     */
    public function index()
    {
        return view('front.graduation-check');
    }

    /**
     * Process the NISN submission and display graduation results or countdowns.
     */
    public function check(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string',
        ], [
            'nisn.required' => 'NISN wajib diisi.',
        ]);

        $student = Student::with(['profile', 'classGroup', 'academicYear'])
            ->where('nisn', $request->nisn)
            ->first();

        if (!$student) {
            return back()->withInput()->with('error', 'Data siswa dengan NISN tersebut tidak ditemukan. Mohon pastikan NISN yang dimasukkan sudah benar atau hubungi panitia kelulusan.');
        }

        // Resolve Level
        $level = 0;
        $classGroupLevel = $student->classGroup->class_level ?? 0;
        $classGroupName = $student->classGroup->class_group ?? '';
        $currentLevel = $student->current_class_level ?? 0;

        if (in_array($classGroupLevel, [6, 9, 12])) {
            $level = $classGroupLevel;
        } elseif (in_array($currentLevel, [6, 9, 12])) {
            $level = $currentLevel;
        } elseif (in_array($classGroupName, ['6', 'IX', 'XII', '9', '12'])) {
            if ($classGroupName === '6' || $classGroupName === '9' || $classGroupName === '12') {
                $level = (int)$classGroupName;
            } elseif ($classGroupName === 'IX') {
                $level = 9;
            } elseif ($classGroupName === 'XII') {
                $level = 12;
            }
        }

        if (!in_array($level, [6, 9, 12])) {
            return back()->withInput()->with('error', 'Maaf, pengecekan kelulusan hanya diperuntukkan bagi siswa tingkat akhir (Kelas 6, 9, atau 12).');
        }

        $setting = GraduationSetting::where('level', $level)->first();

        if (!$setting || !$setting->is_active) {
            return back()->withInput()->with('error', 'Informasi kelulusan untuk jenjang kelas Anda belum diaktifkan oleh pihak sekolah.');
        }

        return view('front.graduation-check', compact('student', 'setting'));
    }

    /**
     * Stream the verified PDF SKL document publicly if the student is graduated and release time has passed.
     */
    public function printSKL($nisn, DocumentVerificationService $verificationService)
    {
        $student = Student::with(['profile', 'classGroup', 'academicYear'])
            ->where('nisn', $nisn)
            ->firstOrFail();

        // Resolve Level
        $level = 0;
        $classGroupLevel = $student->classGroup->class_level ?? 0;
        $classGroupName = $student->classGroup->class_group ?? '';
        $currentLevel = $student->current_class_level ?? 0;

        if (in_array($classGroupLevel, [6, 9, 12])) {
            $level = $classGroupLevel;
        } elseif (in_array($currentLevel, [6, 9, 12])) {
            $level = $currentLevel;
        } elseif (in_array($classGroupName, ['6', 'IX', 'XII', '9', '12'])) {
            if ($classGroupName === '6' || $classGroupName === '9' || $classGroupName === '12') {
                $level = (int)$classGroupName;
            } elseif ($classGroupName === 'IX') {
                $level = 9;
            } elseif ($classGroupName === 'XII') {
                $level = 12;
            }
        }

        if (!in_array($level, [6, 9, 12])) {
            abort(403, 'Akses ditolak.');
        }

        $setting = GraduationSetting::where('level', $level)->first();
        if (!$setting || !$setting->is_active || now()->lt($setting->announcement_date)) {
            abort(403, 'Pengumuman kelulusan belum dirilis.');
        }

        if ($student->student_status_id != 2) {
            abort(403, 'Siswa belum dinyatakan lulus.');
        }

        $mailSetting = MailSetting::first();
        $appSetting = Setting::first();

        // Generate verification record
        $verification = $verificationService->generate(
            $student, 
            'Surat Keterangan Lulus (SKL)', 
            $student->skl_number ?? $student->nis,
            ['academic_year' => $student->academicYear->academic_year ?? '-'],
            $student->graduated_principal_name ?: (get_kepala_madrasah()->name ?? null)
        );

        $qrCode = $verificationService->generateQrCode($verification->verification_code, 80);

        $pdf = Pdf::loadView('admin.mail.pdf.skl', [
            'student' => $student,
            'setting' => $mailSetting,
            'verification' => $verification,
            'qrCode' => $qrCode,
            'appSetting' => $appSetting
        ]);

        return $pdf->stream('SKL_' . str_replace('/', '-', ($student->skl_number ?? $student->nis)) . '.pdf');
    }
}
