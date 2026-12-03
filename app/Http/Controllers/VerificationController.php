<?php

namespace App\Http\Controllers;

use App\Models\DocumentVerification;
use App\Models\Setting;
use App\Services\DocumentVerificationService;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Public verification search portal with QR scanner & code lookup.
     */
    public function index()
    {
        $totalVerifiedDocs = DocumentVerification::count();
        $documentTypes = DocumentVerification::select('document_type')
            ->distinct()
            ->whereNotNull('document_type')
            ->orderBy('document_type')
            ->pluck('document_type');

        return view('public.verification.index', compact('totalVerifiedDocs', 'documentTypes'));
    }

    /**
     * Handle manual verification code, document number, or pasted verification URL.
     */
    public function search(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
        ], [
            'code.required' => 'Kode verifikasi atau nomor surat wajib diisi.',
        ]);

        $input = trim((string) $request->input('code'));

        // Jika pengguna menempelkan URL lengkap seperti https://domain.com/verify/ABCDEF123456
        if (preg_match('#/verify/([^/?\#]+)#i', $input, $matches)) {
            $input = urldecode(trim($matches[1]));
        }

        // Cek apakah input cocok dengan verification_code atau document_number
        $found = DocumentVerification::whereRaw('UPPER(verification_code) = ?', [strtoupper($input)])
            ->orWhere('document_number', $input)
            ->first();

        $targetCode = $found ? $found->verification_code : $input;

        return redirect()->route('verify.document', ['code' => $targetCode]);
    }

    /**
     * Publicly verify a document code.
     */
    public function verify($code, DocumentVerificationService $verificationService)
    {
        $cleanCode = trim((string) $code);

        $verification = DocumentVerification::with(['student.classGroup'])
            ->whereRaw('UPPER(verification_code) = ?', [strtoupper($cleanCode)])
            ->orWhere('document_number', $cleanCode)
            ->first();

        $setting = Setting::first();

        if (!$verification) {
            return view('public.verification.invalid', [
                'code' => $cleanCode,
                'setting' => $setting,
            ]);
        }

        $qrCode = null;
        try {
            $qrCode = $verificationService->generateQrCode($verification->verification_code, 130);
        } catch (\Throwable $e) {
            $qrCode = null;
        }

        return view('public.verification.show', compact('verification', 'setting', 'qrCode'));
    }
}
