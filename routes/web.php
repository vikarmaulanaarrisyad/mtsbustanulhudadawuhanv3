<?php

use App\Http\Controllers\{
    AcademicYearController,
    AdmissionPhaseController,
    AdmissionQuotasController,
    AdmissionTypeController,
    AlbumController,
    CategoryController,
    ClassGroupController,
    Admin\AdminDashboardController,
    Guru\GuruDashboardController,
    Siswa\SiswaDashboardController,
    EducationController,
    ImageSliderController,
    MenuController,
    MonthlyIncomeController,
    PageController,
    PermissionController,
    PermissionGroupController,
    PostController,
    QuotesController,
    ResidenceController,
    RoleController,
    SchoolAgendaController,
    SettingController,
    StudentAdmissionController,
    StudentController,
    StudentStatusController,
    TagController,
    TransportationController,
    UserController,
    WelcomeMessageController,
    PpdbRegistrantController,
    PpdbPaymentItemController,
    MailSettingController,
    OutgoingMailController,
    StudentCertificateController,
    StudentTransferController,
    SchoolMeetingController,
    StudentActiveStatementController,
    TeacherController,
    PositionController,
    DutyLetterController,
    StudentPromotionController,
    StudentGraduationController,
    PublicGraduationController,
    AttendanceSettingController,
    HolidayController,
    AttendanceReportController,
    TeacherAttendanceController,
    SubjectController,
    ClassScheduleController,
    StudentAttendanceController,
    StudyPeriodController,
    StudentPlacementController,
    StudentAcceptanceController,
    AnnouncementController,
    StudentCardController,
    GradeSettingController,
    StudentGradeController,
    TeacherPermitController,
    StudentPermitController,
    FaceRecognitionController,
    BackupController,
    Admin\SppController
};

use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\PwaController;
use Illuminate\Support\Facades\Route;

Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
Route::get('/manifest.json', [FrontController::class, 'manifest']);
// Dynamic Service Worker with version from DB (must be public, no auth)
Route::get('/sw.js', [PwaController::class, 'serviceWorker']);

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/berita', [FrontController::class, 'berita'])->name('front.berita');
Route::get('/prestasi', [FrontController::class, 'achievements'])->name('front.achievements');
Route::get('/guru-staf', [FrontController::class, 'teachers'])->name('front.teachers');
Route::get('/galeri', [FrontController::class, 'gallery'])->name('front.gallery');

// Public Graduation Checker Routes
Route::get('/cek-kelulusan', [PublicGraduationController::class, 'index'])->name('public.graduation');
Route::post('/cek-kelulusan', [PublicGraduationController::class, 'check'])->name('public.graduation.check');
Route::get('/cek-kelulusan/print-skl/{nisn}', [PublicGraduationController::class, 'printSKL'])->name('public.graduation.print-skl');

// Route untuk postingan detail & komentar
Route::get('/post/{slug}', [FrontController::class, 'show'])->name('front.post_show');
Route::post('/post/{id}/comment', [FrontController::class, 'postComment'])->name('post.comment');

// PPDB Check
Route::get('/ppdb/check', [FrontController::class, 'showPpdbCheck'])->name('front.ppdb_check');
Route::post('/ppdb/check', [FrontController::class, 'checkPpdbStatus'])->name('front.ppdb_submit');
Route::get('/ppdb/monitoring', [FrontController::class, 'ppdbMonitoring'])->name('front.ppdb_monitoring');
Route::get('/post/{id}/comments', [FrontController::class, 'showComments'])->name('post.showComments');

// QR Code Verification
Route::get('/ppdb/cek/{regNumber}', [\App\Http\Controllers\Ppdb\PpdbVerificationController::class, 'check'])->name('ppdb.check_verify');
Route::post('/ppdb/process-verify', [\App\Http\Controllers\Ppdb\PpdbVerificationController::class, 'processVerify'])->name('ppdb.process_verify_scan');
Route::get('/admin/ppdb/scanner', [\App\Http\Controllers\Ppdb\PpdbVerificationController::class, 'scanner'])->name('ppdb.scanner');

// Document Verification (Public)
Route::get('/verify', [\App\Http\Controllers\VerificationController::class, 'index'])->name('verify.index');
Route::post('/verify', [\App\Http\Controllers\VerificationController::class, 'search'])->name('verify.search');
Route::get('/verify/{code}', [\App\Http\Controllers\VerificationController::class, 'verify'])->name('verify.document');

// QR Login for CBT
Route::get('/cbt/login-qr/{token}', [\App\Http\Controllers\Student\CbtController::class, 'loginViaQr'])->name('student.cbt.login-qr');

Route::group(['middleware' => ['auth']], function () {
    Route::group(['prefix' => 'admin', 'middleware' => ['role_or_permission:dashboard.admin|Super Admin|Admin']], function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard/data/attendances', [AdminDashboardController::class, 'attendancesData'])->name('admin.dashboard.data.attendances');
        Route::get('/dashboard/data/students', [AdminDashboardController::class, 'studentsData'])->name('admin.dashboard.data.students');
        Route::get('/dashboard/data/ppdb', [AdminDashboardController::class, 'ppdbData'])->name('admin.dashboard.data.ppdb');
        Route::get('/workflow', [\App\Http\Controllers\Admin\WorkflowController::class, 'index'])->name('admin.workflow');
        Route::post('/workflow/activate', [\App\Http\Controllers\Admin\WorkflowController::class, 'activate'])->name('admin.workflow.activate');
        Route::post('/workflow/reset', [\App\Http\Controllers\Admin\WorkflowController::class, 'reset'])->name('admin.workflow.reset');
        Route::get('/upgrade-module/{module}', [\App\Http\Controllers\Admin\WorkflowController::class, 'upgradePage'])->name('admin.upgrade_module');
        Route::post('/upgrade-module/{module}/activate', [\App\Http\Controllers\Admin\WorkflowController::class, 'activateModule'])->name('admin.upgrade_module.activate');
        Route::post('/upgrade-module/{module}/checkout', [\App\Http\Controllers\Admin\WorkflowController::class, 'submitCheckout'])->name('admin.upgrade_module.checkout');

        // Behavior Logs (Character Points) - Admin Access
        Route::post('/behavior-logs', [\App\Http\Controllers\BehaviorLogController::class, 'store'])->name('admin.behavior-logs.store');
        Route::delete('/behavior-logs/{id}', [\App\Http\Controllers\BehaviorLogController::class, 'destroy'])->name('admin.behavior-logs.destroy');

        // Performance Assessment (PKG)
        Route::prefix('performance')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PerformanceController::class, 'index'])->name('performance.index');
            Route::get('/data', [\App\Http\Controllers\Admin\PerformanceController::class, 'rankingsData'])->name('performance.data');
            Route::get('/create', [\App\Http\Controllers\Admin\PerformanceController::class, 'create'])->name('performance.create');
            Route::post('/store', [\App\Http\Controllers\Admin\PerformanceController::class, 'store'])->name('performance.store');
            Route::post('/indicators/import', [\App\Http\Controllers\Admin\PerformanceController::class, 'importIndicators'])->name('performance.indicators.import');
            Route::get('/indicators/template', [\App\Http\Controllers\Admin\PerformanceController::class, 'downloadTemplate'])->name('performance.indicators.template');
            Route::get('/indicators', [\App\Http\Controllers\Admin\PerformanceController::class, 'manageIndicators'])->name('performance.indicators.manage');
            Route::get('/indicators/data', [\App\Http\Controllers\Admin\PerformanceController::class, 'indicatorsData'])->name('performance.indicators.data');
            Route::post('/indicators/store-single', [\App\Http\Controllers\Admin\PerformanceController::class, 'storeSingleIndicator'])->name('performance.indicators.store-single');
            Route::delete('/indicators/{id}', [\App\Http\Controllers\Admin\PerformanceController::class, 'destroyIndicator'])->name('performance.indicators.destroy');
            
            // New routes for details and exports
            Route::get('/{teacher_id}/show', [\App\Http\Controllers\Admin\PerformanceController::class, 'show'])->name('performance.show');
            Route::get('/{teacher_id}/export-pdf', [\App\Http\Controllers\Admin\PerformanceController::class, 'exportTeacherPdf'])->name('performance.export-teacher-pdf');
            Route::get('/export/excel', [\App\Http\Controllers\Admin\PerformanceController::class, 'exportExcel'])->name('performance.export-excel');
            Route::get('/export/pdf', [\App\Http\Controllers\Admin\PerformanceController::class, 'exportPdf'])->name('performance.export-pdf');
        });

        // Announcements - Admin View
        Route::get('/announcements/{id}', [AnnouncementController::class, 'show'])->name('admin.announcements.show');

        // Student Achievements (Admin)
        Route::prefix('achievements')->name('admin.achievements.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AchievementController::class, 'index'])->name('index');
            Route::get('/data', [\App\Http\Controllers\Admin\AchievementController::class, 'data'])->name('data');
            Route::post('/', [\App\Http\Controllers\Admin\AchievementController::class, 'store'])->name('store');
            Route::get('/print', [\App\Http\Controllers\Admin\AchievementController::class, 'print'])->name('print');
            Route::get('/{id}', [\App\Http\Controllers\Admin\AchievementController::class, 'show'])->name('show');
            Route::put('/{id}', [\App\Http\Controllers\Admin\AchievementController::class, 'update'])->name('update');
            Route::post('/{id}/status', [\App\Http\Controllers\Admin\AchievementController::class, 'updateStatus'])->name('status');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\AchievementController::class, 'destroy'])->name('destroy');
        });
    });

    // Guru Dashboard & Actions
    Route::group(['prefix' => 'guru', 'middleware' => ['role_or_permission:dashboard.guru|Guru']], function () {
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('guru.dashboard');
        Route::get('/schedule', [\App\Http\Controllers\Guru\GuruDashboardController::class, 'teacherSchedule'])->name('guru.schedule');
        Route::get('/schedule/print', [\App\Http\Controllers\Guru\GuruDashboardController::class, 'printSchedule'])->name('guru.schedule.print');
        Route::get('/class-students/{id}', [GuruDashboardController::class, 'getClassStudents'])->name('guru.class-students');

        // Behavior Logs (Guru)
        Route::post('/behavior-logs', [\App\Http\Controllers\BehaviorLogController::class, 'store'])->name('guru.behavior-logs.store');
        
        // Announcements (Guru)
        Route::get('/announcements', [AnnouncementController::class, 'teacherIndex'])->name('guru.announcements');

        // Attendance Report (Guru)
        Route::get('/attendance/report', [GuruDashboardController::class, 'attendanceReport'])->name('guru.attendance.report');

        // Teaching Journal (Guru)
        Route::prefix('journal')->group(function () {
            Route::get('/', [\App\Http\Controllers\Guru\TeachingJournalController::class, 'index'])->name('guru.journal.index');
            Route::get('/create', [\App\Http\Controllers\Guru\TeachingJournalController::class, 'create'])->name('guru.journal.create');
            Route::post('/store', [\App\Http\Controllers\Guru\TeachingJournalController::class, 'store'])->name('guru.journal.store');
        });

        // Input Nilai Siswa (Guru)
        Route::prefix('grades')->group(function () {
            Route::get('/', [\App\Http\Controllers\Guru\GuruGradeController::class, 'index'])->name('guru.grades.index');
            Route::get('/data', [\App\Http\Controllers\Guru\GuruGradeController::class, 'data'])->name('guru.grades.data');
            Route::get('/subjects', [\App\Http\Controllers\Guru\GuruGradeController::class, 'getSubjects'])->name('guru.grades.subjects');
            Route::post('/save', [\App\Http\Controllers\Guru\GuruGradeController::class, 'save'])->name('guru.grades.save');
            Route::post('/save-bulk', [\App\Http\Controllers\Guru\GuruGradeController::class, 'saveBulk'])->name('guru.grades.save_bulk');
        });

        // Rekap Kehadiran Siswa (Guru)
        Route::prefix('student-attendances')->group(function () {
            Route::get('/', [\App\Http\Controllers\Guru\GuruStudentAttendanceController::class, 'index'])->name('guru.student-attendances.index');
            Route::get('/summary', [\App\Http\Controllers\Guru\GuruStudentAttendanceController::class, 'summary'])->name('guru.student-attendances.summary');
            Route::get('/student/{id}', [\App\Http\Controllers\Guru\GuruStudentAttendanceController::class, 'studentDetail'])->name('guru.student-attendances.detail');
            Route::get('/data', [\App\Http\Controllers\Guru\GuruStudentAttendanceController::class, 'data'])->name('guru.student-attendances.data');
        });

        // Manajemen Izin Siswa (Guru)
        Route::prefix('student-permits')->group(function () {
            Route::get('/', [\App\Http\Controllers\Guru\GuruStudentPermitController::class, 'index'])->name('guru.student-permits.index');
            Route::get('/data', [\App\Http\Controllers\Guru\GuruStudentPermitController::class, 'data'])->name('guru.student-permits.data');
            Route::post('/{id}/approve', [\App\Http\Controllers\Guru\GuruStudentPermitController::class, 'approve'])->name('guru.student-permits.approve');
        });

        // Mutabaah & Tahfidz (Guru)
        Route::prefix('mutabaah')->name('guru.mutabaah.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Guru\GuruMutabaahController::class, 'index'])->name('index');
            Route::get('/data', [\App\Http\Controllers\Guru\GuruMutabaahController::class, 'getMutabaahData'])->name('data');
            Route::post('/mutabaah', [\App\Http\Controllers\Guru\GuruMutabaahController::class, 'storeMutabaah'])->name('store_mutabaah');
            Route::post('/tahfidz', [\App\Http\Controllers\Guru\GuruMutabaahController::class, 'storeTahfidz'])->name('store_tahfidz');
            Route::get('/tahfidz-data', [\App\Http\Controllers\Guru\GuruMutabaahController::class, 'tahfidzData'])->name('tahfidz_data');
        });

        // CBT Grading (Guru)
        Route::prefix('cbt/grading')->name('guru.cbt.grading.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Guru\CbtGradingController::class, 'index'])->name('index');
            Route::get('/{exam}', [\App\Http\Controllers\Guru\CbtGradingController::class, 'show'])->name('show');
            Route::get('/student/{studentExam}', [\App\Http\Controllers\Guru\CbtGradingController::class, 'grade'])->name('grade');
            Route::post('/answer/save', [\App\Http\Controllers\Guru\CbtGradingController::class, 'saveGrade'])->name('save');
            Route::post('/answer/ai', [\App\Http\Controllers\Guru\CbtGradingController::class, 'aiGrade'])->name('ai');
        });
    });

    // Siswa Dashboard & Actions
    Route::group(['prefix' => 'siswa', 'middleware' => ['role_or_permission:dashboard.siswa|Siswa']], function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa.dashboard');
        Route::post('/store-attendance', [SiswaDashboardController::class, 'storeAttendance'])->name('siswa.store_attendance');
        Route::post('/store-permit', [SiswaDashboardController::class, 'storePermit'])->name('siswa.store_permit');
        Route::post('/store-mutabaah', [SiswaDashboardController::class, 'storeMutabaah'])->name('siswa.store_mutabaah');

        // New Student Features
        Route::get('/graduation', [SiswaDashboardController::class, 'graduation'])->name('siswa.graduation');
        Route::get('/graduation/print-skl', [SiswaDashboardController::class, 'printSKL'])->name('siswa.graduation.print-skl');
        Route::get('/raport', [SiswaDashboardController::class, 'raport'])->name('siswa.raport');
        Route::get('/cbt-results', [SiswaDashboardController::class, 'cbtResults'])->name('siswa.cbt_results');
        Route::get('/schedule', [SiswaDashboardController::class, 'schedule'])->name('siswa.schedule');
        Route::get('/announcements', [SiswaDashboardController::class, 'announcements'])->name('siswa.announcements');
        Route::get('/permits', [SiswaDashboardController::class, 'permits'])->name('siswa.permits');

        // Student Achievements (Siswa)
        Route::get('/achievements', [\App\Http\Controllers\Siswa\AchievementController::class, 'index'])->name('siswa.achievements');
        Route::post('/achievements', [\App\Http\Controllers\Siswa\AchievementController::class, 'store'])->name('siswa.achievements.store');

        // CBT Student
        Route::controller(\App\Http\Controllers\Student\CbtController::class)->group(function () {
            Route::get('/cbt', 'dashboard')->name('student.cbt.dashboard');
            Route::post('/cbt/{exam}/join', 'join')->name('student.cbt.join');
            Route::get('/cbt/{exam}/exam', 'exam')->name('student.cbt.exam');
            Route::post('/cbt/{exam}/save-answer', 'saveAnswer')->name('student.cbt.save-answer');
            Route::post('/cbt/{exam}/report-violation', 'reportViolation')->name('student.cbt.report-violation');
            Route::post('/cbt/{exam}/finish', 'finish')->name('student.cbt.finish');
            Route::get('/cbt/{exam}/status', 'checkStatus')->name('student.cbt.check-status');
            Route::get('/cbt/{exam}/certificate', 'downloadCertificate')->name('student.cbt.certificate');
        });

        // Student Savings
        Route::get('/savings', [\App\Http\Controllers\StudentSavingController::class, 'index'])->name('siswa.savings.index');
        Route::get('/savings/history/{id}', [\App\Http\Controllers\StudentSavingController::class, 'history'])->name('siswa.savings.history');

        // Mutabaah & Tahfidz (Siswa)
        Route::get('/mutabaah', [\App\Http\Controllers\Siswa\SiswaMutabaahController::class, 'index'])->name('siswa.mutabaah.index');
    });

    // Admin Announcements
    Route::group(['prefix' => 'admin', 'middleware' => ['role:Super Admin|Admin']], function () {
        Route::get('/manage-announcements', [AnnouncementController::class, 'adminIndex'])->name('announcements.admin');
        Route::get('/announcements-data', [AnnouncementController::class, 'data'])->name('announcements.data');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::put('/announcements/{id}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

        // FAQ Management (Admin)
        Route::controller(\App\Http\Controllers\Admin\FaqController::class)->group(function () {
            Route::get('/faq', 'index')->name('faq.index');
            Route::get('/faq/data', 'data')->name('faq.data');
            Route::post('/faq', 'store')->name('faq.store');
            Route::get('/faq/{id}', 'show')->name('faq.show');
            Route::put('/faq/{id}', 'update')->name('faq.update');
            Route::delete('/faq/{id}', 'destroy')->name('faq.destroy');
            Route::post('/faq/delete-selected', 'deleteSelected')->name('faq.deleteSelected');
        });

        // Teaching Journal Monitoring (Admin)
        Route::controller(\App\Http\Controllers\Admin\AdminTeachingJournalController::class)->group(function () {
            Route::get('/teaching-journals', 'index')->name('admin.teaching-journals.index');
            Route::get('/teaching-journals/data', 'data')->name('admin.teaching-journals.data');
            Route::get('/teaching-journals/export-pdf', 'exportPdf')->name('admin.teaching-journals.export-pdf');
        });

        // Curriculum Target & Progress (Admin)
        Route::controller(\App\Http\Controllers\Admin\CurriculumTargetController::class)->group(function () {
            Route::get('/curriculum-targets', 'index')->name('admin.curriculum-targets.index');
            Route::get('/curriculum-targets/data', 'data')->name('admin.curriculum-targets.data');
            Route::post('/curriculum-targets', 'store')->name('admin.curriculum-targets.store');
            Route::get('/curriculum-targets/{id}/show', 'show')->name('admin.curriculum-targets.show');
            Route::put('/curriculum-targets/{id}', 'update')->name('admin.curriculum-targets.update');
            Route::delete('/curriculum-targets/{id}', 'destroy')->name('admin.curriculum-targets.destroy');
        });

        Route::get('/curriculum-progress', [\App\Http\Controllers\Admin\CurriculumProgressController::class, 'index'])->name('admin.curriculum-progress.index');

        // WA Gateway (Admin)
        Route::controller(\App\Http\Controllers\Admin\WaGatewayController::class)->group(function () {
            Route::get('/wa-gateway', 'index')->name('admin.wa-gateway.index');
            Route::post('/wa-gateway/settings', 'updateSettings')->name('admin.wa-gateway.update_settings');
            Route::post('/wa-gateway/send', 'sendMessage')->name('admin.wa-gateway.send');
        });

        // CBT Admin (Bank & Exam)
        Route::prefix('cbt')->name('admin.cbt.')->group(function () {
            Route::controller(\App\Http\Controllers\Admin\CbtBankController::class)->prefix('bank')->name('bank.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/data', 'data')->name('data');
                Route::post('/', 'store')->name('store');
                Route::get('/{bank}/edit', 'edit')->name('edit');
                Route::put('/{bank}', 'update')->name('update');
                Route::delete('/{bank}', 'destroy')->name('destroy');
                // Questions
                Route::get('/{bank}/questions', 'show')->name('show');
                Route::post('/{bank}/questions', 'storeQuestion')->name('storeQuestion');
                Route::get('/questions/{question}/edit', 'editQuestion')->name('editQuestion');
                Route::put('/questions/{question}', 'updateQuestion')->name('updateQuestion');
                Route::delete('/questions/{question}', 'destroyQuestion')->name('destroyQuestion');
                // Import / Export
                Route::get('/{bank}/download-template', 'downloadTemplate')->name('downloadTemplate');
                Route::post('/{bank}/import-questions', 'importQuestions')->name('importQuestions');
                Route::delete('/{bank}/truncate-questions', 'truncateQuestions')->name('truncateQuestions');
                Route::post('/{bank}/upload-images', 'bulkUploadImages')->name('uploadImages');
                // AI Generator
                Route::post('/{bank}/ai-generate', 'generateAiQuestions')->name('ai_generate');
                Route::post('/{bank}/ai-generate-image', 'generateQuestionImage')->name('ai_generate_image');
                Route::post('/{bank}/ai-save', 'saveAiQuestions')->name('ai_save');
            });

            Route::controller(\App\Http\Controllers\Admin\CbtExamController::class)->prefix('exam')->name('exam.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/data', 'data')->name('data');
                Route::post('/', 'store')->name('store');
                Route::get('/{exam}/edit', 'edit')->name('edit');
                Route::put('/{exam}', 'update')->name('update');
                Route::delete('/{exam}', 'destroy')->name('destroy');
                Route::post('/{exam}/refresh-token', 'refreshToken')->name('refresh-token');
                Route::get('/{exam}/monitor', 'monitor')->name('monitor');
                Route::get('/{exam}/monitor-data', 'monitorData')->name('monitor-data');
                Route::post('/{exam}/send-message/{studentExam}', 'sendMessage')->name('send-message');
                Route::post('/{exam}/store-special-session', 'storeSpecialSession')->name('store-special-session');
                Route::post('/student-exam/{studentExam}/reset', 'resetStudentExam')->name('student-exam.reset');
                Route::post('/student-exam/{studentExam}/force-finish', 'forceFinishStudentExam')->name('student-exam.force-finish');
                // Exports
                Route::get('/{exam}/export-excel', 'exportExcel')->name('export-excel');
                Route::get('/{exam}/export-pdf', 'exportPdf')->name('export-pdf');
                Route::get('/{exam}/export-rdm', 'exportRdm')->name('export-rdm');
                Route::get('/{exam}/print-exam-cards', 'printExamCards')->name('print-exam-cards');
                Route::get('/{exam}/print-attendance', 'printAttendance')->name('print-attendance');
                Route::get('/{exam}/print-berita-acara', 'printBeritaAcara')->name('print-berita-acara');
                Route::get('/{exam}/duty-data', 'getDutyData')->name('duty-data');
                Route::post('/{exam}/duty-schedule', 'storeDutySchedule')->name('duty-schedule.store');
                Route::get('/student-exam/{studentExam}/export-pdf', 'exportStudentPdf')->name('export-student-pdf');
                
                // AI Grading & Manual Correction
                Route::get('/student-exam/{studentExam}/grading', [\App\Http\Controllers\Admin\CbtGradingController::class, 'show'])->name('grading.show');
                Route::post('/answer/{answer}/score', [\App\Http\Controllers\Admin\CbtGradingController::class, 'updateScore'])->name('grading.update');
                Route::post('/answer/{answer}/ai-grade', [\App\Http\Controllers\Admin\CbtGradingController::class, 'aiGrade'])->name('grading.ai');
                
                // Item Analysis
                Route::get('/{exam}/item-analysis', [\App\Http\Controllers\Admin\CbtItemAnalysisController::class, 'show'])->name('item-analysis');
                Route::post('/{exam}/question/{question}/ai-analyze', [\App\Http\Controllers\Admin\CbtItemAnalysisController::class, 'aiAnalyze'])->name('item-analysis.ai');
            });

                // Session Sync
                Route::controller(\App\Http\Controllers\Admin\CbtSessionSyncController::class)->prefix('session-sync')->name('session-sync.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/data', 'listData')->name('list-data');
                    Route::post('/sync', 'sync')->name('sync');
                    Route::post('/auto-distribute', 'autoDistribute')->name('auto-distribute');
                    Route::post('/reset', 'reset')->name('reset');
                    Route::post('/update-session-times', 'updateSessionTimes')->name('update-session-times');
                });

            // Ranking & Recap
            Route::get('/ranking', [\App\Http\Controllers\Admin\CbtRankingController::class, 'index'])->name('ranking.index');
        });

        // Student SPP Management
        Route::prefix('spp')->name('admin.spp.')->group(function () {
            // Settings
            Route::get('/settings', [SppController::class, 'settings'])->name('settings');
            Route::get('/settings/data', [SppController::class, 'settingsData'])->name('settings.data');
            Route::post('/settings', [SppController::class, 'storeSetting'])->name('settings.store');
            Route::get('/settings/{id}', [SppController::class, 'showSetting'])->name('settings.show');
            Route::delete('/settings/{id}', [SppController::class, 'destroySetting'])->name('settings.destroy');
            
            // Billing & Payments
            Route::get('/billing', [SppController::class, 'billing'])->name('billing');
            Route::get('/billing/data', [SppController::class, 'billingData'])->name('billing.data');
            Route::post('/billing/generate', [SppController::class, 'generateBills'])->name('billing.generate');
            Route::put('/billing/{id}', [SppController::class, 'updateBill'])->name('billing.update');
            Route::post('/payment', [SppController::class, 'storePayment'])->name('payment.store');
            Route::get('/payment-history/{billing_id}', [SppController::class, 'paymentHistory'])->name('payment.history');
            
            // Reports & Print
            Route::get('/report', [SppController::class, 'report'])->name('report');
            Route::get('/print-card/{student_id}', [SppController::class, 'printCard'])->name('print_card');
        });

        // Advanced Analytics & Reports
        Route::prefix('analytics')->name('admin.analytics.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('index');
            Route::get('/attendance-trends', [\App\Http\Controllers\Admin\AnalyticsController::class, 'attendanceTrends'])->name('attendance-trends');
            Route::get('/grade-distribution', [\App\Http\Controllers\Admin\AnalyticsController::class, 'gradeDistribution'])->name('grade-distribution');
            Route::get('/ranking', [\App\Http\Controllers\Admin\AnalyticsController::class, 'ranking'])->name('ranking');
            Route::get('/ranking/export', [\App\Http\Controllers\Admin\AnalyticsController::class, 'exportRanking'])->name('ranking.export');
        });

        // Dana BOS Management
        Route::prefix('bos')->name('admin.bos.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\BosFundController::class, 'index'])->name('index');
            
            // Master Data Pages
            Route::get('/items', [\App\Http\Controllers\Admin\BosFundController::class, 'items'])->name('items.index');
            Route::get('/items/data', [\App\Http\Controllers\Admin\BosFundController::class, 'itemsData'])->name('items.data');
            Route::get('/items/template', [\App\Http\Controllers\Admin\BosFundController::class, 'downloadItemsTemplate'])->name('items.template');
            Route::get('/activities', [\App\Http\Controllers\Admin\BosFundController::class, 'activities'])->name('activities.index');
            Route::get('/activities/data', [\App\Http\Controllers\Admin\BosFundController::class, 'activitiesData'])->name('activities.data');
            Route::get('/activities/template', [\App\Http\Controllers\Admin\BosFundController::class, 'downloadActivitiesTemplate'])->name('activities.template');
            Route::get('/expense-types', [\App\Http\Controllers\Admin\BosFundController::class, 'expenseTypes'])->name('expense_types.index');
            Route::get('/expense-types/data', [\App\Http\Controllers\Admin\BosFundController::class, 'expenseTypesData'])->name('expense_types.data');
            Route::get('/expense-types/template', [\App\Http\Controllers\Admin\BosFundController::class, 'downloadExpenseTypesTemplate'])->name('expense_types.template');
            Route::get('/rkam', [\App\Http\Controllers\Admin\BosFundController::class, 'rkam'])->name('rkam.index');
            Route::get('/rkam/data', [\App\Http\Controllers\Admin\BosFundController::class, 'rkamData'])->name('rkam.data');
            Route::get('/rkam/template', [\App\Http\Controllers\Admin\BosFundController::class, 'downloadRkamTemplate'])->name('rkam.template');
            Route::delete('/items/truncate', [\App\Http\Controllers\Admin\BosFundController::class, 'truncateItems'])->name('items.truncate');
            Route::delete('/activities/truncate', [\App\Http\Controllers\Admin\BosFundController::class, 'truncateActivities'])->name('activities.truncate');
            Route::delete('/expense-types/truncate', [\App\Http\Controllers\Admin\BosFundController::class, 'truncateExpenseTypes'])->name('expense_types.truncate');
            Route::delete('/rkam/truncate', [\App\Http\Controllers\Admin\BosFundController::class, 'truncateRkam'])->name('rkam.truncate');

            // Income
            Route::get('/income/data', [\App\Http\Controllers\Admin\BosFundController::class, 'incomeData'])->name('income.data');
            Route::post('/income/store', [\App\Http\Controllers\Admin\BosFundController::class, 'storeIncome'])->name('income.store');
            Route::get('/income/{id}', [\App\Http\Controllers\Admin\BosFundController::class, 'showIncome'])->name('income.show');
            Route::delete('/income/{id}', [\App\Http\Controllers\Admin\BosFundController::class, 'deleteIncome'])->name('income.destroy');
            
            // Expenditure
            Route::get('/expenditure/data', [\App\Http\Controllers\Admin\BosFundController::class, 'expenditureData'])->name('expenditure.data');
            Route::get('/expenditure/receipt-number', [\App\Http\Controllers\Admin\BosFundController::class, 'generateReceiptNumber'])->name('expenditure.receipt-number');
            Route::post('/expenditure/store', [\App\Http\Controllers\Admin\BosFundController::class, 'storeExpenditure'])->name('expenditure.store');
            Route::get('/expenditure/{id}', [\App\Http\Controllers\Admin\BosFundController::class, 'showExpenditure'])->name('expenditure.show');
            Route::get('/expenditure/{id}/print', [\App\Http\Controllers\Admin\BosFundController::class, 'printReceipt'])->name('expenditure.print');
            Route::delete('/expenditure/{id}', [\App\Http\Controllers\Admin\BosFundController::class, 'deleteExpenditure'])->name('expenditure.destroy');

            // Master Data Imports & Search
            Route::post('/import-activity', [\App\Http\Controllers\Admin\BosFundController::class, 'importActivity'])->name('import_activity');
            Route::post('/import-item', [\App\Http\Controllers\Admin\BosFundController::class, 'importItem'])->name('import_item');
            Route::post('/import-expense-type', [\App\Http\Controllers\Admin\BosFundController::class, 'importExpenseType'])->name('import_expense_type');
            Route::post('/import-program', [\App\Http\Controllers\Admin\BosFundController::class, 'importProgram'])->name('import_program');
            Route::post('/import-rkam', [\App\Http\Controllers\Admin\BosFundController::class, 'importRkam'])->name('import_rkam');
            Route::get('/search-activity', [\App\Http\Controllers\Admin\BosFundController::class, 'searchActivity'])->name('search_activity');
            Route::get('/search-item', [\App\Http\Controllers\Admin\BosFundController::class, 'searchItem'])->name('search_item');
            Route::get('/search-expense-type', [\App\Http\Controllers\Admin\BosFundController::class, 'searchExpenseType'])->name('search_expense_type');
            Route::get('/search-program', [\App\Http\Controllers\Admin\BosFundController::class, 'searchProgram'])->name('search_program');
            Route::get('/search-rkam', [\App\Http\Controllers\Admin\BosFundController::class, 'searchRkam'])->name('search_rkam');
        });

        // Sinkronisasi EMIS & Dapodik
        Route::prefix('emis')->name('admin.emis.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\EmisDapodikController::class, 'index'])->name('index');
            Route::get('/export/student', [\App\Http\Controllers\Admin\EmisDapodikController::class, 'exportStudent'])->name('export.student');
            Route::get('/export/teacher', [\App\Http\Controllers\Admin\EmisDapodikController::class, 'exportTeacher'])->name('export.teacher');
            Route::get('/export/rombel', [\App\Http\Controllers\Admin\EmisDapodikController::class, 'exportRombel'])->name('export.rombel');
            Route::post('/import/student', [\App\Http\Controllers\Admin\EmisDapodikController::class, 'importStudent'])->name('import.student');
            Route::post('/import/teacher', [\App\Http\Controllers\Admin\EmisDapodikController::class, 'importTeacher'])->name('import.teacher');
        });
    });

    Route::group(['middleware' => ['permission:user.view']], function () {
        Route::controller(UserController::class)->group(function () {
            Route::get('/ajax/users/role_search', 'roleSearch')->name('users.role_search');
            Route::get('/users/data', 'data')->name('users.data');
            Route::get('/users', 'index')->name('users.index');
            Route::get('/users/{users}/detail', 'detail')->name('users.detail');
            Route::get('/users/{users}', 'edit')->name('users.edit');
            Route::put('/users/{users}/update', 'update')->name('users.update');
            Route::post('/users', 'store')->name('users.store');
            Route::delete('/users/{users}/destroy', 'destroy')->name('users.destroy');
            Route::post('/users/{users}/reset-password', 'resetPassword')->name('users.reset_password');
            Route::get('/user/profile', 'show')->name('profile.show');
        });
    });

    Route::group(['middleware' => ['permission:role.view']], function () {
        Route::controller(RoleController::class)->group(function () {
            Route::get('/role/data', 'data')->name('role.data');
            Route::get('/role', 'index')->name('role.index');
            Route::get('/role/{role}/detail', 'detail')->name('role.detail');
            Route::get('/role/{role}', 'edit')->name('role.edit');
            Route::put('/role/{role}/update', 'update')->name('role.update');
            Route::post('/role', 'store')->name('role.store');
            Route::delete('/role/{role}/destroy', 'destroy')->name('role.destroy');
        });
    });

    Route::group(['middleware' => ['permission:permission.view']], function () {
        Route::controller(PermissionController::class)->group(function () {
            Route::get('/permissions/data', 'data')->name('permission.data');
            Route::get('/permissions', 'index')->name('permission.index');
            Route::get('/permissions/{permission}/detail', 'detail')->name('permission.detail');
            Route::get('/permissions/{permission}', 'edit')->name('permission.edit');
            Route::put('/permissions/{permission}/update', 'update')->name('permission.update');
            Route::post('/permissions', 'store')->name('permission.store');
            Route::delete('/permissions/{permission}/destroy', 'destroy')->name('permission.destroy');
        });
    });

    Route::group(['middleware' => ['permission:permission-group.view']], function () {
        Route::controller(PermissionGroupController::class)->group(function () {
            Route::get('/permissiongroups/data', 'data')->name('permissiongroups.data');
            Route::get('/permissiongroups', 'index')->name('permissiongroups.index');
            Route::get('/permissiongroups/{permissionGroup}/detail', 'detail')->name('permissiongroups.detail');
            Route::get('/permissiongroups/{permissionGroup}', 'edit')->name('permissiongroups.edit');
            Route::put('/permissiongroups/{permissionGroup}/update', 'update')->name('permissiongroups.update');
            Route::post('/permissiongroups', 'store')->name('permissiongroups.store');
            Route::delete('/permissiongroups/{permissionGroup}/destroy', 'destroy')->name('permissiongroups.destroy');
        });
    });

    Route::group(['middleware' => ['permission:setting.view']], function () {
        Route::controller(SettingController::class)->group(function () {
            Route::get('/setting', 'index')->name('setting.index');
            Route::post('/setting/test-midtrans', 'testMidtrans')->name('setting.test_midtrans');
            Route::put('/setting/{setting}', 'update')->name('setting.update');
        });
        Route::post('/pwa/upload-icon', [PwaController::class, 'uploadIcon'])->name('pwa.upload-icon');

        // Backup & Restore
        Route::controller(BackupController::class)->group(function () {
            Route::get('/backup', 'index')->name('backup.index');
            Route::post('/backup/create', 'create')->name('backup.create');
            Route::post('/backup/create-full', 'createFull')->name('backup.create-full');
            Route::post('/backup/upload-restore', 'uploadRestore')->name('backup.upload-restore');
            Route::get('/backup/download/{fileName}', 'download')->name('backup.download')->where('fileName', '.*');
            Route::post('/backup/restore/{fileName}', 'restore')->name('backup.restore')->where('fileName', '.*');
            Route::delete('/backup/{fileName}', 'destroy')->name('backup.destroy')->where('fileName', '.*');
        });
    });

    Route::group(['middleware' => ['permission:academic-year.view']], function () {
        Route::controller(AcademicYearController::class)->group(function () {
            Route::get('/academic/academic-years/data', 'data')->name('academic-years.data');
            Route::get('/academic/academic-years', 'index')->name('academic-years.index');
            Route::get('/academic/academic-years/{id}/detail', 'detail')->name('academic-years.detail');
            Route::get('/academic/academic-years/{id}', 'edit')->name('academic-years.edit');
            Route::put('/academic/academic-years/{id}/update', 'update')->name('academic-years.update');
            Route::put('/academic/academic-years/{id}/update/current-semester', 'updateCurrentSemester')->name('academic-years.update.current_semester');
            Route::put('/academic/academic-years/{id}/update/admission-semester', 'updateAdmissionSemester')->name('academic-years.update.admission_semester');
            Route::post('/academic/academic-years', 'store')->name('academic-years.store');
            Route::delete('/academic/academic-years/{id}/destroy', 'destroy')->name('academic-years.destroy');
        });
    });

    Route::group(['middleware' => ['permission:class-group.view']], function () {
        Route::controller(ClassGroupController::class)->group(function () {
            Route::get('/academic/class-groups/data', 'data')->name('class-groups.data');
            Route::get('/academic/class-groups', 'index')->name('class-groups.index');
            Route::get('/academic/class-groups/{id}', 'show')->name('class-groups.show');
            Route::post('/academic/class-groups/sync', 'syncFromGanjil')->name('class-groups.sync');
            Route::put('/academic/class-groups/{id}', 'update')->name('class-groups.update');
            Route::post('/academic/class-groups', 'store')->name('class-groups.store');
            Route::delete('/academic/class-groups/{id}/destroy', 'destroy')->name('class-groups.destroy');
        });
    });

    Route::group(['middleware' => ['permission:transportation.view']], function () {
        Route::controller(TransportationController::class)->group(function () {
            Route::get('/academic/transportations/data', 'data')->name('transportations.data');
            Route::get('/academic/transportations', 'index')->name('transportations.index');
            Route::get('/academic/transportations/{id}', 'show')->name('transportations.show');
            Route::put('/academic/transportations/{id}', 'update')->name('transportations.update');
            Route::post('/academic/transportations/import-excel', 'importEXCEL')->name('transportations.import_excel');
            Route::post('/academic/transportations', 'store')->name('transportations.store');
            Route::delete('/academic/transportations/{id}/destroy', 'destroy')->name('transportations.destroy');
        });
    });

    Route::group(['middleware' => ['permission:monthly-income.view']], function () {
        Route::controller(MonthlyIncomeController::class)->group(function () {
            Route::get('/academic/monthly-incomes/data', 'data')->name('monthly-incomes.data');
            Route::get('/academic/monthly-incomes', 'index')->name('monthly-incomes.index');
            Route::get('/academic/monthly-incomes/{id}', 'show')->name('monthly-incomes.show');
            Route::put('/academic/monthly-incomes/{id}', 'update')->name('monthly-incomes.update');
            Route::post('/academic/monthly-incomes/import-excel', 'importEXCEL')->name('monthly-incomes.import_excel');
            Route::post('/academic/monthly-incomes', 'store')->name('monthly-incomes.store');
            Route::delete('/academic/monthly-incomes/{id}/destroy', 'destroy')->name('monthly-incomes.destroy');
        });
    });

    Route::group(['middleware' => ['permission:educations.view']], function () {
        Route::controller(EducationController::class)->group(function () {
            Route::get('/academic/educations/data', 'data')->name('educations.data');
            Route::get('/academic/educations', 'index')->name('educations.index');
            Route::get('/academic/educations/{id}', 'show')->name('educations.show');
            Route::put('/academic/educations/{id}', 'update')->name('educations.update');
            Route::post('/academic/educations/import-excel', 'importEXCEL')->name('educations.import_excel');
            Route::post('/academic/educations', 'store')->name('educations.store');
            Route::delete('/academic/educations/{id}/destroy', 'destroy')->name('educations.destroy');
        });
    });

    Route::group(['middleware' => ['permission:student-status.view']], function () {
        Route::controller(StudentPlacementController::class)->group(function () {
            Route::get('/academic/student-placements', 'index')->name('student-placements.index');
            Route::get('/academic/student-placements/data', 'data')->name('student-placements.data');
            Route::post('/academic/student-placements', 'store')->name('student-placements.store');
            Route::post('/academic/student-placements/auto', 'autoPlacement')->name('student-placements.auto');
        });
        Route::controller(StudentStatusController::class)->group(function () {
            Route::get('/academic/student-status/data', 'data')->name('student-status.data');
            Route::get('/academic/student-status', 'index')->name('student-status.index');
            Route::get('/academic/student-status/{id}', 'show')->name('student-status.show');
            Route::put('/academic/student-status/{id}', 'update')->name('student-status.update');
            Route::post('/academic/student-status/import-excel', 'importEXCEL')->name('student-status.import_excel');
            Route::post('/academic/student-status', 'store')->name('student-status.store');
            Route::delete('/academic/student-status/{id}/destroy', 'destroy')->name('student-status.destroy');
        });
    });

    Route::group(['middleware' => ['permission:residences.view']], function () {
        Route::controller(ResidenceController::class)->group(function () {
            Route::get('/academic/residences/data', 'data')->name('residences.data');
            Route::get('/academic/residences', 'index')->name('residences.index');
            Route::get('/academic/residences/{id}', 'show')->name('residences.show');
            Route::put('/academic/residences/{id}', 'update')->name('residences.update');
            Route::post('/academic/residences/import-excel', 'importEXCEL')->name('residences.import_excel');
            Route::post('/academic/residences', 'store')->name('residences.store');
            Route::delete('/academic/residences/{id}/destroy', 'destroy')->name('residences.destroy');
        });
    });

    Route::group(['middleware' => ['permission:student-admissions.view']], function () {
        Route::controller(StudentAdmissionController::class)->group(function () {
            Route::get('/admission/student-admissions/data', 'data')->name('student-admissions.data');
            Route::get('/admission/student-admissions', 'index')->name('student-admissions.index');
            Route::get('/admission/student-admissions/{id}', 'show')->name('student-admissions.show');
            Route::put('/admission/student-admissions/{id}', 'update')->name('student-admissions.update');
            Route::post('/admission/student-admissions', 'store')->name('student-admissions.store');
        });
    });

    Route::group(['middleware' => ['permission:admission-phases.view']], function () {
        Route::controller(AdmissionPhaseController::class)->group(function () {
            Route::get('/admission/admission-phases/data', 'data')->name('admission-phases.data');
            Route::get('/admission/admission-phases', 'index')->name('admission-phases.index');
            Route::get('/admission/admission-phases/{id}', 'show')->name('admission-phases.show');
            Route::put('/admission/admission-phases/{id}', 'update')->name('admission-phases.update');
            Route::post('/admission/admission-phases/import-excel', 'importEXCEL')->name('admission-phases.import_excel');
            Route::post('/admission/admission-phases', 'store')->name('admission-phases.store');
            Route::delete('/admission/admission-phases/{id}/destroy', 'destroy')->name('admission-phases.destroy');
        });
    });

    Route::group(['middleware' => ['permission:admission-types.view']], function () {
        Route::controller(AdmissionTypeController::class)->group(function () {
            Route::get('/admission/admission-types/data', 'data')->name('admission-types.data');
            Route::get('/admission/admission-types', 'index')->name('admission-types.index');
            Route::get('/admission/admission-types/{id}', 'show')->name('admission-types.show');
            Route::put('/admission/admission-types/{id}', 'update')->name('admission-types.update');
            Route::post('/admission/admission-types/import-excel', 'importEXCEL')->name('admission-types.import_excel');
            Route::post('/admission/admission-types', 'store')->name('admission-types.store');
            Route::delete('/admission/admission-types/{id}/destroy', 'destroy')->name('admission-types.destroy');
        });
    });

    Route::group(['middleware' => ['permission:admission-quotas.view']], function () {
        Route::controller(AdmissionQuotasController::class)->group(function () {
            Route::get('/admission/admission-quotas/data', 'data')->name('admission-quotas.data');
            Route::get('/admission/admission-quotas', 'index')->name('admission-quotas.index');
            Route::get('/admission/admission-quotas/{id}', 'show')->name('admission-quotas.show');
            Route::put('/admission/admission-quotas/{id}', 'update')->name('admission-quotas.update');
            Route::post('/admission/admission-quotas/import-excel', 'importEXCEL')->name('admission-quotas.import_excel');
            Route::post('/admission/admission-quotas', 'store')->name('admission-quotas.store');
            Route::delete('/admission/admission-quotas/{id}/destroy', 'destroy')->name('admission-quotas.destroy');
        });
    });

    Route::group(['middleware' => ['permission:image-sliders.view']], function () {
        Route::controller(ImageSliderController::class)->group(function () {
            Route::get('/blog/image-sliders/data', 'data')->name('image-sliders.data');
            Route::get('/blog/image-sliders', 'index')->name('image-sliders.index');
            Route::get('/blog/image-sliders/{id}', 'show')->name('image-sliders.show');
            Route::put('/blog/image-sliders/{id}', 'update')->name('image-sliders.update');
            Route::post('/blog/image-sliders/import-excel', 'importEXCEL')->name('image-sliders.import_excel');
            Route::post('/blog/image-sliders', 'store')->name('image-sliders.store');
            Route::post('/blog/image-sliders/delete-selected', 'deleteSelected')->name('image-sliders.deleteSelected');
            Route::delete('/blog/image-sliders/{id}/destroy', 'destroy')->name('image-sliders.destroy');
        });
    });

    Route::group(['middleware' => ['permission:categories.view']], function () {
        Route::controller(CategoryController::class)->group(function () {
            Route::get('/blog/categories/data', 'data')->name('categories.data');
            Route::get('/blog/categories', 'index')->name('categories.index');
            Route::get('/blog/categories/{id}', 'show')->name('categories.show');
            Route::put('/blog/categories/{id}', 'update')->name('categories.update');
            Route::post('/blog/categories/import-excel', 'importEXCEL')->name('categories.import_excel');
            Route::post('/blog/categories', 'store')->name('categories.store');
            Route::post('/blog/categories/delete-selected', 'deleteSelected')->name('categories.deleteSelected');
            Route::delete('/blog/categories/{id}/destroy', 'destroy')->name('categories.destroy');
        });
    });

    Route::group(['middleware' => ['permission:tags.view']], function () {
        Route::controller(TagController::class)->group(function () {
            Route::get('/blog/tags/data', 'data')->name('tags.data');
            Route::get('/blog/tags', 'index')->name('tags.index');
            Route::get('/blog/tags/{id}', 'show')->name('tags.show');
            Route::put('/blog/tags/{id}', 'update')->name('tags.update');
            Route::post('/blog/tags/import-excel', 'importEXCEL')->name('tags.import_excel');
            Route::post('/blog/tags', 'store')->name('tags.store');
            Route::post('/blog/tags/delete-selected', 'deleteSelected')->name('tags.deleteSelected');
            Route::delete('/blog/tags/{id}/destroy', 'destroy')->name('tags.destroy');
        });
    });

    Route::group(['middleware' => ['permission:posts.view']], function () {
        Route::controller(PostController::class)->group(function () {
            Route::get('/blog/posts/data', 'data')->name('posts.data');
            Route::get('/blog/posts', 'index')->name('posts.index');
            Route::get('/blog/posts/create', 'create')->name('posts.create');
            Route::get('/blog/posts/{id}', 'show')->name('posts.show');
            Route::get('/blog/posts/{id}/edit', 'edit')->name('posts.edit');
            Route::put('/blog/posts/{id}', 'update')->name('posts.update');
            Route::post('/blog/posts/import-excel', 'importEXCEL')->name('posts.import_excel');
            Route::post('/blog/posts', 'store')->name('posts.store');
            Route::post('/blog/posts/delete-selected', 'deleteSelected')->name('posts.deleteSelected');
            Route::delete('/blog/posts/{id}/destroy', 'destroy')->name('posts.destroy');
        });
    });

    Route::group(['middleware' => ['permission:albums.view']], function () {
        Route::controller(AlbumController::class)->group(function () {
            Route::get('/media/albums/data', 'data')->name('albums.data');
            Route::get('/media/albums', 'index')->name('albums.index');
            Route::get('/media/albums/{id}', 'show')->name('albums.show');
            Route::put('/media/albums/{id}', 'update')->name('albums.update');
            Route::post('/media/albums', 'store')->name('albums.store');
            Route::post('/media/albums/delete-selected', 'deleteSelected')->name('albums.deleteSelected');
            Route::delete('/media/albums/{id}/destroy', 'destroy')->name('albums.destroy');
        });
    });

    Route::group(['middleware' => ['permission:quotes.view']], function () {
        Route::controller(QuotesController::class)->group(function () {
            Route::get('/blog/quotes/data', 'data')->name('quotes.data');
            Route::get('/blog/quotes', 'index')->name('quotes.index');
            Route::get('/blog/quotes/{id}', 'show')->name('quotes.show');
            Route::put('/blog/quotes/{id}', 'update')->name('quotes.update');
            Route::post('/blog/quotes/generate', 'generateWithAi')->name('quotes.generate');
            Route::post('/blog/quotes/import-excel', 'importEXCEL')->name('quotes.import_excel');
            Route::post('/blog/quotes', 'store')->name('quotes.store');
            Route::post('/blog/quotes/delete-selected', 'deleteSelected')->name('quotes.deleteSelected');
            Route::delete('/blog/quotes/{id}/destroy', 'destroy')->name('quotes.destroy');
        });
    });

    Route::group(['middleware' => ['permission:opening-speech.view']], function () {
        Route::controller(WelcomeMessageController::class)->group(function () {
            Route::get('/blog/opening-speech', 'index')->name('opening_speech.index');
            Route::get('opening-speech/edit', 'edit')->name('opening_speech.edit');
            Route::post('opening-speech/store', 'store')->name('opening_speech.store');
            Route::put('opening-speech/update/{id}', 'update')->name('opening_speech.update');
            Route::post('opening-speech/generate', 'generateWithAi')->name('opening_speech.generate');
        });
    });

    // Menu
    Route::controller(MenuController::class)->group(function () {
        Route::get('/configuration/menus/data', 'getAllMenu')->name('menus.getAllMenu');
        Route::get('/configuration/menus/sub-menus', 'getAllSubmenu')->name('menus.getAllSubmenu');
        Route::get('/configuration/menus', 'index')->name('menus.index');
        Route::get('/configuration/menus/{id}', 'show')->name('menus.show');
        Route::put('/configuration/menus/{id}', 'update')->name('menus.update');
        Route::post('/configuration/menus/update-order', 'updateOrder')->name('menus.updateOrder');
        Route::post('/configuration/menus', 'store')->name('menus.store');
        Route::post('/configuration/menus/reset', 'reset')->name('menus.reset');
        Route::delete('/configuration/menus/{id}/destroy', 'destroy')->name('menus.destroy');
    });

    // Page
    Route::controller(PageController::class)->group(function () {
        Route::get('/blog/pages/data', 'data')->name('pages.data');
        Route::get('/blog/pages', 'index')->name('pages.index');
        Route::get('/blog/pages/create', 'create')->name('pages.create');
        Route::post('/blog/pages', 'store')->name('pages.store');
        Route::get('/blog/pages/{id}', 'show')->name('pages.show');
        Route::put('/blog/pages/{id}', 'update')->name('pages.update');
        Route::delete('/blog/pages/{id}/destroy', 'destroy')->name('pages.destroy');
    });

    Route::group(['middleware' => ['permission:categories.view']], function () {
        Route::controller(SchoolAgendaController::class)->group(function () {
            Route::get('/academic/agenda/data', 'data')->name('agenda.data');
            Route::get('/academic/agenda/events', 'calendarEvents')->name('agenda.events');
            Route::get('/academic/agenda', 'index')->name('agenda.index');
            Route::get('/academic/agenda/{id}', 'show')->name('agenda.show');
            Route::put('/academic/agenda/{id}', 'update')->name('agenda.update');
            Route::post('/academic/agenda/import-excel', 'importEXCEL')->name('agenda.import_excel');
            Route::post('/academic/agenda', 'store')->name('agenda.store');
            Route::post('/academic/agenda/delete-selected', 'deleteSelected')->name('agenda.deleteSelected');
            Route::delete('/academic/agenda/{id}/destroy', 'destroy')->name('agenda.destroy');
        });
    });

    Route::group(['middleware' => ['permission:ppdb.view']], function () {
        Route::controller(PpdbPaymentItemController::class)->group(function () {
            Route::get('/admin/admission/ppdb/payment-items/data', 'data')->name('ppdb.payment_items_data');
            Route::get('/admin/admission/ppdb/payment-items', 'index')->name('ppdb.payment_items');
            Route::post('/admin/admission/ppdb/payment-items', 'store')->name('ppdb.payment_items_store');
            Route::get('/admin/admission/ppdb/payment-items/{id}', 'show')->name('ppdb.payment_items_show');
            Route::put('/admin/admission/ppdb/payment-items/{id}', 'update')->name('ppdb.payment_items_update');
            Route::delete('/admin/admission/ppdb/payment-items/{id}', 'destroy')->name('ppdb.payment_items_destroy');
        });
    });

    // PPDB Management (Granular Protection)
    Route::group(['middleware' => ['permission:ppdb.view']], function () {
        Route::get('/admission/ppdb/dashboard', [PpdbRegistrantController::class, 'dashboard'])->name('ppdb.admin_dashboard');
        Route::get('/admission/ppdb/data', [PpdbRegistrantController::class, 'data'])->name('ppdb.data');
        Route::get('/admission/ppdb', [PpdbRegistrantController::class, 'index'])->name('ppdb.index');

        // PPDB Committee Management
        Route::get('/admission/ppdb/committee', [\App\Http\Controllers\Ppdb\PpdbCommitteeController::class, 'index'])->name('admin.ppdb.committee');
        Route::post('/admission/ppdb/committee/update', [\App\Http\Controllers\Ppdb\PpdbCommitteeController::class, 'update'])->name('admin.ppdb.committee.update');

        // PPDB Chat — Admin Inbox (MUST be before {id} wildcard)
        Route::get('/admission/ppdb/chat', [\App\Http\Controllers\Ppdb\PpdbChatController::class, 'adminInbox'])->name('ppdb.chat.inbox');
        Route::get('/admission/ppdb/chat/{roomId}/messages', [\App\Http\Controllers\Ppdb\PpdbChatController::class, 'getMessages'])->name('ppdb.chat.get');
        Route::post('/admission/ppdb/chat/{roomId}/send', [\App\Http\Controllers\Ppdb\PpdbChatController::class, 'sendAdminMessage'])->name('ppdb.chat.send_admin');
        Route::post('/admission/ppdb/chat/{roomId}/toggle', [\App\Http\Controllers\Ppdb\PpdbChatController::class, 'toggleStatus'])->name('ppdb.chat.toggle');

        Route::get('/admission/ppdb/selection', [PpdbRegistrantController::class, 'selection'])->name('ppdb.selection');
        Route::get('/admission/ppdb/re-registration', [PpdbRegistrantController::class, 'reRegistration'])->name('ppdb.re_registration');
        Route::get('/admission/ppdb/re-registration-data', [PpdbRegistrantController::class, 'reRegistrationData'])->name('ppdb.re_registration_data');
        Route::get('/admission/ppdb/selection-data', [PpdbRegistrantController::class, 'selectionData'])->name('ppdb.selection_data');
        Route::get('/admission/ppdb/print-berita-acara', [PpdbRegistrantController::class, 'printBeritaAcara'])->name('ppdb.print_berita_acara');
        Route::get('/admission/ppdb/print-collective-sk', [PpdbRegistrantController::class, 'printCollectiveSK'])->name('ppdb.print_collective_sk');
        Route::get('/admission/ppdb/document/{id}/download', [PpdbRegistrantController::class, 'downloadBerkas'])->name('ppdb.download_berkas');
        Route::get('/admission/ppdb/{id}/print-letter', [PpdbRegistrantController::class, 'printLetter'])->name('ppdb.print_letter');
        // Wildcard {id} MUST be last in this group
        Route::get('/admission/ppdb/{id}', [PpdbRegistrantController::class, 'show'])->name('ppdb.show');
    });
    Route::group(['middleware' => ['permission:ppdb.create']], function () {
        Route::post('/admission/ppdb', [PpdbRegistrantController::class, 'store'])->name('ppdb.store');
    });
    Route::group(['middleware' => ['permission:ppdb.edit']], function () {
        Route::put('/admission/ppdb/{id}', [PpdbRegistrantController::class, 'update'])->name('ppdb.update');
    });
    Route::group(['middleware' => ['permission:ppdb.verify']], function () {
        Route::post('/admission/ppdb/process-selection', [PpdbRegistrantController::class, 'processSelection'])->name('ppdb.process_selection');
        Route::post('/admission/ppdb/bulk-update-status', [PpdbRegistrantController::class, 'bulkUpdateStatus'])->name('ppdb.bulk_update_status');
        Route::post('/admission/ppdb/move-to-student/{id}', [PpdbRegistrantController::class, 'moveToStudent'])->name('ppdb.move_to_student');
        Route::post('/admission/ppdb/bulk-move-to-student', [PpdbRegistrantController::class, 'bulkMoveToStudent'])->name('ppdb.bulk_move_to_student');
        Route::post('/admission/ppdb/{id}/verify', [PpdbRegistrantController::class, 'verify'])->name('ppdb.verify');
        Route::post('/admission/ppdb/{id}/verify-re-registration', [PpdbRegistrantController::class, 'verifyReRegistration'])->name('ppdb.verify_re_registration');
    });
    Route::group(['middleware' => ['permission:ppdb.delete']], function () {
        Route::delete('/admission/ppdb/{id}/destroy', [PpdbRegistrantController::class, 'destroy'])->name('ppdb.destroy');
    });

    // Teacher Management (Granular Protection)
    Route::group(['middleware' => ['permission:teacher.view']], function () {
        Route::get('/teachers/data', [TeacherController::class, 'data'])->name('teachers.data');
        Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    });
    Route::group(['middleware' => ['permission:teacher.create']], function () {
        Route::get('/teachers/download-template', [TeacherController::class, 'downloadTemplate'])->name('teachers.download_template');
        Route::post('/teachers/import-excel', [TeacherController::class, 'importExcel'])->name('teachers.import_excel');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
    });
    Route::group(['middleware' => ['permission:teacher.view']], function () {
        Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
    });
    Route::group(['middleware' => ['permission:teacher.edit']], function () {
        Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
    });
    Route::group(['middleware' => ['permission:teacher.delete']], function () {
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
    });

    // Position Management
    Route::group(['middleware' => ['role_or_permission:Super Admin|Admin']], function () {
        Route::get('/positions/data', [PositionController::class, 'data'])->name('positions.data');
        Route::resource('/positions', PositionController::class);
    });

    // Student Management (Granular Protection)
    Route::group(['middleware' => ['permission:student.view']], function () {
        Route::get('/academic/students/data', [StudentController::class, 'data'])->name('students.data');
        Route::get('/academic/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/academic/students/{id}', [StudentController::class, 'show'])->name('students.show');
        Route::get('/academic/students/export-excel', [StudentController::class, 'exportExcel'])->name('students.export_excel');
        Route::get('/academic/students/export-pdf', [StudentController::class, 'exportPDF'])->name('students.export_pdf');
    });
    Route::group(['middleware' => ['permission:student.create']], function () {
        Route::get('/academic/students/download-template', [StudentController::class, 'downloadTemplate'])->name('students.download_template');
        Route::post('/academic/students', [StudentController::class, 'store'])->name('students.store');
        Route::post('/academic/students/import-excel', [StudentController::class, 'importEXCEL'])->name('students.import_excel');
    });
    Route::group(['middleware' => ['permission:student.edit']], function () {
        Route::put('/academic/students/{id}', [StudentController::class, 'update'])->name('students.update');
    });
    Route::group(['middleware' => ['permission:student.delete']], function () {
        Route::delete('/academic/students/{id}/destroy', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::post('/academic/students/delete-selected', [StudentController::class, 'deleteSelected'])->name('students.deleteSelected');
    });

    // Mutabaah & Tahfidz (Admin)
    Route::group(['middleware' => ['role_or_permission:Super Admin|Admin']], function () {
        Route::prefix('academic/mutabaah-tahfidz')->name('mutabaah-tahfidz.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\MutabaahTahfidzController::class, 'index'])->name('index');
            Route::get('/mutabaah-data', [\App\Http\Controllers\Admin\MutabaahTahfidzController::class, 'mutabaahData'])->name('mutabaah_data');
            Route::get('/tahfidz-data', [\App\Http\Controllers\Admin\MutabaahTahfidzController::class, 'tahfidzData'])->name('tahfidz_data');
            Route::get('/students', [\App\Http\Controllers\Admin\MutabaahTahfidzController::class, 'getStudents'])->name('students');
            Route::post('/mutabaah', [\App\Http\Controllers\Admin\MutabaahTahfidzController::class, 'storeMutabaah'])->name('store_mutabaah');
            Route::post('/tahfidz', [\App\Http\Controllers\Admin\MutabaahTahfidzController::class, 'storeTahfidz'])->name('store_tahfidz');
            Route::delete('/{id}/{type}', [\App\Http\Controllers\Admin\MutabaahTahfidzController::class, 'destroy'])->name('destroy');
        });
    });

    // Student ID Cards
    Route::get('/academic/students/{id}/card', [StudentCardController::class, 'print'])->name('students.card');
    Route::get('/academic/students/{id}/card-pdf', [StudentCardController::class, 'downloadPdf'])->name('students.card_pdf');
    Route::get('/academic/students/class/{class_id}/cards', [StudentCardController::class, 'printByClass'])->name('students.class_cards');

    // PPDB Student Area
    Route::group(['middleware' => ['role_or_permission:dashboard.ppdb|ppdb'], 'prefix' => 'ppdb'], function () {
        Route::get('/dashboard', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'index'])->name('ppdb.dashboard');
        Route::get('/print-registration', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'printRegistration'])->name('ppdb.print_registration');
        Route::get('/print-verification', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'printVerification'])->name('ppdb.print_verification');
        Route::post('/biodata', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'storeBiodata'])->name('ppdb.store_biodata');
        Route::put('/biodata', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'updateBiodata'])->name('ppdb.update_biodata');
        Route::post('/upload-document', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'uploadDocument'])->name('ppdb.upload_document');
        Route::get('/print-re-registration', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'printReRegistration'])->name('ppdb.print_re_registration');
        Route::get('/print-payment', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'printPayment'])->name('ppdb.print_payment');
        Route::post('/confirm-re-registration', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'confirmReRegistration'])->name('ppdb.confirm_re_registration');
        Route::post('/verify-midtrans', [\App\Http\Controllers\Ppdb\PpdbDashboardController::class, 'verifyMidtrans'])->name('ppdb.verify_midtrans');
        // Chat routes (student side)
        Route::get('/chat/room', [\App\Http\Controllers\Ppdb\PpdbChatController::class, 'studentGetRoom'])->name('ppdb.chat.student_room');
        Route::get('/chat/{roomId}/messages', [\App\Http\Controllers\Ppdb\PpdbChatController::class, 'getMessages'])->name('ppdb.chat.student_get');
        Route::post('/chat/send', [\App\Http\Controllers\Ppdb\PpdbChatController::class, 'sendStudentMessage'])->name('ppdb.chat.send_student');
    });



    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if ($user->can('dashboard.admin')) {
            return redirect()->route('admin.dashboard');
        }
        
        if ($user->can('dashboard.guru')) {
            return redirect()->route('guru.dashboard');
        }
        
        if ($user->can('dashboard.siswa')) {
            return redirect()->route('siswa.dashboard');
        }
        
        if ($user->can('dashboard.ppdb')) {
            return redirect()->route('ppdb.dashboard');
        }
        
        if ($user->can('ppdb.scanner.view')) {
            return redirect()->route('ppdb.scanner');
        }

        // Fallback for roles if permissions are not explicitly set yet
        if ($user->hasAnyRole(['Super Admin', 'Admin'])) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->hasRole('Guru')) {
            return redirect()->route('guru.dashboard');
        }
        if ($user->hasRole('Siswa')) {
            return redirect()->route('siswa.dashboard');
        }
        if ($user->hasRole('ppdb')) {
            return redirect()->route('ppdb.dashboard');
        }

        return redirect('/');
    })->name('dashboard');

    // Persuratan
    Route::prefix('mail')->group(function () {
        // Mail Settings (Kop Surat)
        Route::get('/settings', [MailSettingController::class, 'index'])->name('mail-settings.index');
        Route::post('/settings', [MailSettingController::class, 'update'])->name('mail-settings.update');

        // Outgoing Mail
        Route::controller(OutgoingMailController::class)->group(function () {
            Route::get('/outgoing/data', 'data')->name('outgoing-mails.data');
            Route::get('/outgoing', 'index')->name('outgoing-mails.index');
            Route::get('/outgoing/{id}/show', 'show')->name('outgoing-mails.show');
            Route::get('/outgoing/{id}/print', 'print')->name('outgoing-mails.print');
            Route::post('/outgoing', 'store')->name('outgoing-mails.store');
            Route::put('/outgoing/{id}', 'update')->name('outgoing-mails.update');
            Route::delete('/outgoing/{id}/destroy', 'destroy')->name('outgoing-mails.destroy');
        });

        // Student Certificates
        Route::controller(StudentCertificateController::class)->group(function () {
            Route::get('/certificates/data', 'data')->name('student-certificates.data');
            Route::get('/certificates', 'index')->name('student-certificates.index');
            Route::get('/certificates/{id}/show', 'show')->name('student-certificates.show');
            Route::get('/certificates/{id}/print', 'print')->name('student-certificates.print');
            Route::post('/certificates', 'store')->name('student-certificates.store');
            Route::put('/certificates/{id}', 'update')->name('student-certificates.update');
            Route::delete('/certificates/{id}/destroy', 'destroy')->name('student-certificates.destroy');
        });

        // Student Active Statements
        Route::controller(StudentActiveStatementController::class)->group(function () {
            Route::get('/active-statements/data', 'data')->name('active-statements.data');
            Route::get('/active-statements', 'index')->name('active-statements.index');
            Route::get('/active-statements/{id}/show', 'show')->name('active-statements.show');
            Route::get('/active-statements/{id}/print', 'print')->name('active-statements.print');
            Route::post('/active-statements', 'store')->name('active-statements.store');
            Route::put('/active-statements/{id}', 'update')->name('active-statements.update');
            Route::delete('/active-statements/{id}/destroy', 'destroy')->name('active-statements.destroy');
        });

        // Student Transfers (Mutasi)
        Route::controller(StudentTransferController::class)->group(function () {
            Route::get('/transfers/data', 'data')->name('student-transfers.data');
            Route::get('/transfers', 'index')->name('student-transfers.index');
            Route::get('/transfers/{id}/show', 'show')->name('student-transfers.show');
            Route::get('/transfers/{id}/print', 'print')->name('student-transfers.print');
            Route::post('/transfers', 'store')->name('student-transfers.store');
            Route::put('/transfers/{id}', 'update')->name('student-transfers.update');
            Route::delete('/transfers/{id}/destroy', 'destroy')->name('student-transfers.destroy');
        });

        // School Meetings (Undangan Rapat)
        Route::controller(SchoolMeetingController::class)->group(function () {
            Route::get('/meetings/data', 'data')->name('school-meetings.data');
            Route::get('/meetings', 'index')->name('school-meetings.index');
            Route::get('/meetings/{id}/show', 'show')->name('school-meetings.show');
            Route::get('/meetings/{id}/print', 'print')->name('school-meetings.print');
            Route::post('/meetings', 'store')->name('school-meetings.store');
            Route::put('/meetings/{id}', 'update')->name('school-meetings.update');
            Route::delete('/meetings/{id}/destroy', 'destroy')->name('school-meetings.destroy');
        });
    });



    // Payroll Management
    Route::group(['middleware' => ['role:Admin|Super Admin|Bendahara']], function () {
        Route::get('/payrolls', [\App\Http\Controllers\PayrollController::class, 'index'])->name('payrolls.index');
        Route::get('/payrolls/data', [\App\Http\Controllers\PayrollController::class, 'data'])->name('payrolls.data');
        Route::post('/payrolls/generate', [\App\Http\Controllers\PayrollController::class, 'generate'])->name('payrolls.generate');
        Route::get('/payrolls/{id}', [\App\Http\Controllers\PayrollController::class, 'show'])->name('payrolls.show');
        Route::post('/payrolls/{id}/detail', [\App\Http\Controllers\PayrollController::class, 'storeDetail'])->name('payrolls.storeDetail');
        Route::delete('/payrolls/detail/{id}', [\App\Http\Controllers\PayrollController::class, 'destroyDetail'])->name('payrolls.destroyDetail');
        Route::post('/payrolls/{id}/pay', [\App\Http\Controllers\PayrollController::class, 'pay'])->name('payrolls.pay');
        Route::get('/payrolls/{id}/print', [\App\Http\Controllers\PayrollController::class, 'print'])->name('payrolls.print');
        Route::get('/payrolls/{id}/pdf', [\App\Http\Controllers\PayrollController::class, 'downloadPdf'])->name('payrolls.download_pdf');
    });

    // Duty Letters (Surat Tugas & SPPD)
    Route::get('/duty-letters/data', [DutyLetterController::class, 'data'])->name('duty-letters.data');
    Route::get('/duty-letters/{id}/print-st', [DutyLetterController::class, 'printST'])->name('duty-letters.print-st');
    Route::get('/duty-letters/{id}/print-sppd', [DutyLetterController::class, 'printSPPD'])->name('duty-letters.print-sppd');
    Route::resource('/duty-letters', DutyLetterController::class);

    // Student Promotions (Kenaikan Kelas / Rombel)
    Route::get('/promotions/data', [StudentPromotionController::class, 'data'])->name('promotions.data');
    Route::post('/promotions/promote', [StudentPromotionController::class, 'promote'])->name('promotions.promote');
    Route::post('/promotions/undo', [StudentPromotionController::class, 'undo'])->name('promotions.undo');
    Route::resource('/promotions', StudentPromotionController::class);

    // Student Class Transfers (Mutasi Rombel Internal)
    Route::get('/class-transfers/data', [\App\Http\Controllers\ClassTransferController::class, 'data'])->name('class-transfers.data');
    Route::post('/class-transfers/transfer', [\App\Http\Controllers\ClassTransferController::class, 'transfer'])->name('class-transfers.transfer');
    Route::resource('/class-transfers', \App\Http\Controllers\ClassTransferController::class);

    // Student Graduations (Kelulusan)
    Route::get('/graduations/settings', [StudentGraduationController::class, 'settings'])->name('graduations.settings');
    Route::post('/graduations/settings/update', [StudentGraduationController::class, 'updateSettings'])->name('graduations.update-settings');
    Route::get('/graduations/data', [StudentGraduationController::class, 'data'])->name('graduations.data');
    Route::get('/graduations/get-classes', [StudentGraduationController::class, 'getClassesByYear'])->name('graduations.get-classes');
    Route::post('/graduations/graduate', [StudentGraduationController::class, 'graduate'])->name('graduations.graduate');
    Route::post('/graduations/undo', [StudentGraduationController::class, 'undo'])->name('graduations.undo');
    Route::get('/graduations/{id}/print-skl', [StudentGraduationController::class, 'printSKL'])->name('graduations.print-skl');
    Route::post('/graduations/print-skl-mass', [StudentGraduationController::class, 'printSKLMass'])->name('graduations.print-skl-mass');
    Route::resource('/graduations', StudentGraduationController::class);

    // Student Transfers (Mutasi Siswa)
    Route::get('/transfers/data', [\App\Http\Controllers\StudentTransferController::class, 'data'])->name('transfers.data');
    Route::post('/transfers/out', [\App\Http\Controllers\StudentTransferController::class, 'storeOut'])->name('transfers.out');
    Route::post('/transfers/undo', [\App\Http\Controllers\StudentTransferController::class, 'undo'])->name('transfers.undo');
    Route::get('/transfers/{id}/print', [\App\Http\Controllers\StudentTransferController::class, 'print'])->name('transfers.print');
    Route::resource('/transfers', \App\Http\Controllers\StudentTransferController::class);

    // Alumni Management
    Route::get('/alumni/data', [\App\Http\Controllers\AlumniController::class, 'data'])->name('alumni.data');
    Route::get('/alumni', [\App\Http\Controllers\AlumniController::class, 'index'])->name('alumni.index');

    // Letter Number Generator
    Route::get('/mail/generate-letter-number', [\App\Http\Controllers\LetterNumberController::class, 'generate'])->name('letter-number.generate');

    // Student Acceptances (Bersedia Menerima)
    Route::get('admin/mail/student-acceptances/data', [StudentAcceptanceController::class, 'data'])->name('student-acceptances.data');
    Route::get('admin/mail/student-acceptances/{id}/print', [StudentAcceptanceController::class, 'print'])->name('student-acceptances.print');
    Route::resource('admin/mail/student-acceptances', StudentAcceptanceController::class)->names('student-acceptances');

    // Teacher Attendance & Face Recognition (Granular Protection)
    Route::group(['middleware' => ['permission:teacher-attendance.view']], function () {
        Route::get('/teacher/attendance', [TeacherAttendanceController::class, 'dashboard'])->name('teacher.attendance.dashboard');
        Route::get('/teacher/attendance/manual', [TeacherAttendanceController::class, 'manual'])->name('teacher.attendance.manual');
        Route::post('/teacher/attendance/check-in', [TeacherAttendanceController::class, 'checkIn'])->name('teacher.attendance.check-in');
        Route::post('/teacher/attendance/check-out', [TeacherAttendanceController::class, 'checkOut'])->name('teacher.attendance.check-out');
        
        // Face Recognition Registration
        Route::get('/teacher/face-registration', [FaceRecognitionController::class, 'registerView'])->name('teacher.face.registration');
        Route::post('/teacher/face-registration', [FaceRecognitionController::class, 'saveDescriptor'])->name('teacher.face.save');
    });

    // Teacher Permits (Pengajuan Izin)
    Route::get('/teacher/permits', [TeacherPermitController::class, 'index'])->name('teacher.permits.index');
    Route::post('/teacher/permits', [TeacherPermitController::class, 'store'])->name('teacher.permits.store');
    Route::get('/admin/teacher/permits', [TeacherPermitController::class, 'adminIndex'])->name('teacher.permits.admin');
    Route::get('/admin/teacher/permits/data', [TeacherPermitController::class, 'adminData'])->name('teacher.permits.data');
    Route::post('/admin/teacher/permits/{id}/approve', [TeacherPermitController::class, 'approve'])->name('teacher.permits.approve');

    // Student Permits (Verifikasi Izin Siswa)
    Route::get('/admin/student-permits', [StudentPermitController::class, 'index'])->name('student.permits.admin');
    Route::get('/admin/student-permits/data', [StudentPermitController::class, 'data'])->name('student.permits.data');
    Route::post('/admin/student-permits/{id}/approve', [StudentPermitController::class, 'approve'])->name('student.permits.approve');

    // Admin Attendance Management
    Route::prefix('attendance')->group(function () {
        Route::get('/settings', [AttendanceSettingController::class, 'index'])->name('attendance-settings.index');
        Route::post('/settings', [AttendanceSettingController::class, 'update'])->name('attendance-settings.update');

        Route::get('/holidays/data', [HolidayController::class, 'data'])->name('holidays.data');
        Route::post('/holidays/sync', [HolidayController::class, 'syncHolidays'])->name('holidays.sync');
        Route::resource('/holidays', HolidayController::class);

        Route::get('/reports/data', [AttendanceReportController::class, 'data'])->name('attendance-reports.data');
        Route::get('/reports', [AttendanceReportController::class, 'index'])->name('attendance-reports.index');

        // Student Savings
        Route::prefix('savings')->name('admin.savings.')->group(function () {
            Route::get('/', [\App\Http\Controllers\StudentSavingController::class, 'index'])->name('index');
            Route::get('/data', [\App\Http\Controllers\StudentSavingController::class, 'data'])->name('data');
            Route::post('/store', [\App\Http\Controllers\StudentSavingController::class, 'store'])->name('store');
            Route::get('/history/{id}', [\App\Http\Controllers\StudentSavingController::class, 'history'])->name('history');
            Route::get('/print/{id}', [\App\Http\Controllers\StudentSavingController::class, 'print'])->name('print');
        });
        Route::get('/live', [TeacherAttendanceController::class, 'liveMonitoring'])->name('admin.attendance.live');
        Route::resource('/reports', AttendanceReportController::class)->names('attendance-reports');
    });

    Route::get('/study-periods/data', [StudyPeriodController::class, 'data'])->name('study-periods.data');
    Route::resource('/study-periods', StudyPeriodController::class);

    // Subjects & Schedules
    Route::get('/subjects/download-template', [SubjectController::class, 'downloadTemplate'])->name('subjects.download_template');
    Route::post('/subjects/import-excel', [SubjectController::class, 'importExcel'])->name('subjects.import_excel');
    Route::get('/subjects/data', [SubjectController::class, 'data'])->name('subjects.data');
    Route::resource('/subjects', SubjectController::class);

    Route::get('/class-schedules/download-template', [ClassScheduleController::class, 'downloadTemplate'])->name('class-schedules.download_template');
    Route::post('/class-schedules/import-excel', [ClassScheduleController::class, 'importExcel'])->name('class-schedules.import_excel');
    Route::get('/class-schedules/matrix', [ClassScheduleController::class, 'matrix'])->name('class-schedules.matrix');
    Route::get('/class-schedules/data', [ClassScheduleController::class, 'data'])->name('class-schedules.data');
    Route::resource('/class-schedules', ClassScheduleController::class);

    // Student Attendance (QR Scan)
    Route::prefix('student-attendances')->group(function () {
        Route::get('/data', [StudentAttendanceController::class, 'data'])->name('student-attendances.data');
        Route::get('/scanner', [StudentAttendanceController::class, 'scanner'])->name('student-attendances.scanner');
        Route::post('/scan', [StudentAttendanceController::class, 'scan'])->name('student-attendances.scan');
        Route::get('/cards', [StudentAttendanceController::class, 'printCards'])->name('student-attendances.cards');
        Route::get('/pdf', [StudentAttendanceController::class, 'pdf'])->name('student-attendances.pdf');
        Route::get('/monthly', [StudentAttendanceController::class, 'monthlyReport'])->name('student-attendances.monthly');
        Route::get('/monthly-excel', [StudentAttendanceController::class, 'exportExcel'])->name('student-attendances.monthly_excel');
    });
    Route::resource('/student-attendances', StudentAttendanceController::class);

    // Grade Management
    Route::prefix('grades')->group(function () {
        // Settings
        Route::controller(GradeSettingController::class)->group(function () {
            Route::get('/settings', 'index')->name('grade-settings.index');
            Route::get('/settings/data', 'data')->name('grade-settings.data');
            Route::post('/settings', 'store')->name('grade-settings.store');
            Route::post('/settings/weights', 'updateWeights')->name('grade-settings.update_weights');
            Route::post('/settings/bulk-delete', 'bulkDelete')->name('grade-settings.bulk_delete');
            Route::post('/settings/reset-order', 'resetOrder')->name('grade-settings.reset_order');
            Route::delete('/settings/{id}', 'destroy')->name('grade-settings.destroy');
        });

        // Input Grades
        Route::controller(StudentGradeController::class)->group(function () {
            Route::get('/raport', 'raportIndex')->name('student-grades.raport');
            Route::get('/raport/data', 'raportData')->name('student-grades.raport_data');
            Route::post('/raport/save', 'saveRaport')->name('student-grades.save_raport');
            Route::get('/raport/export', 'exportRaport')->name('student-grades.export_raport');
            Route::post('/raport/import', 'importRaport')->name('student-grades.import_raport');

            Route::get('/exam', 'examIndex')->name('student-grades.exam');
            Route::get('/exam/data', 'examData')->name('student-grades.exam_data');
            Route::post('/exam/save', 'saveExam')->name('student-grades.save_exam');
            Route::get('/exam/export', 'exportExam')->name('student-grades.export_exam');
            Route::post('/exam/import', 'importExam')->name('student-grades.import_exam');

            // Certificates
            Route::get('/{student_id}/certificate/raport', 'printRaport')->name('student-grades.print_raport');
            Route::get('/{student_id}/certificate/skl', 'printSKL')->name('student-grades.print_skl');
            Route::get('/{student_id}/certificate/pdum', 'printPDUM')->name('student-grades.print_pdum');
            Route::get('/{student_id}/certificate/sknr/{target}', 'certificate')->name('student-grades.certificate');
        });
    });

    // Guru Student Savings (Wali Kelas)
    Route::middleware(['role:Guru'])->prefix('guru/savings')->name('guru.savings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\StudentSavingController::class, 'index'])->name('index');
        Route::get('/data', [\App\Http\Controllers\StudentSavingController::class, 'data'])->name('data');
        Route::post('/store', [\App\Http\Controllers\StudentSavingController::class, 'store'])->name('store');
        Route::get('/history/{id}', [\App\Http\Controllers\StudentSavingController::class, 'history'])->name('history');
        Route::get('/print/{id}', [\App\Http\Controllers\StudentSavingController::class, 'print'])->name('print');
    });
});

/*
|--------------------------------------------------------------------------
| MIDTRANS CALLBACK
|--------------------------------------------------------------------------
*/
Route::post('/api/midtrans/callback', [\App\Http\Controllers\Ppdb\PaymentCallbackController::class, 'callback'])->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

/*
|--------------------------------------------------------------------------
| DEVELOPER & SELLER ROUTES (PORTAL PENJUAL)
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'seller'], function () {
    Route::get('/login', [\App\Http\Controllers\SellerController::class, 'loginForm'])->name('seller.login');
    Route::post('/login', [\App\Http\Controllers\SellerController::class, 'login']);
    Route::post('/logout', [\App\Http\Controllers\SellerController::class, 'logout'])->name('seller.logout');
    Route::get('/dashboard', [\App\Http\Controllers\SellerController::class, 'dashboard'])->name('seller.dashboard');
    Route::post('/toggle-license', [\App\Http\Controllers\SellerController::class, 'toggleLicense'])->name('seller.toggle_license');
    Route::post('/simulate-payment', [\App\Http\Controllers\SellerController::class, 'simulatePayment'])->name('seller.simulate_payment');
    Route::post('/update-prices', [\App\Http\Controllers\SellerController::class, 'updatePrices'])->name('seller.update_prices');
    Route::post('/update-bank-settings', [\App\Http\Controllers\SellerController::class, 'updateBankSettings'])->name('seller.update_bank_settings');
    Route::post('/quick-action', [\App\Http\Controllers\SellerController::class, 'quickAction'])->name('seller.quick_action');
    Route::post('/record-manual-payment', [\App\Http\Controllers\SellerController::class, 'recordManualPayment'])->name('seller.record_manual_payment');
    
    // Remote Diagnostics & One-Click Backup
    Route::post('/remote-diagnostics', [\App\Http\Controllers\SellerController::class, 'remoteDiagnostics'])->name('seller.remote_diagnostics');
    Route::post('/remote-backup', [\App\Http\Controllers\SellerController::class, 'remoteBackup'])->name('seller.remote_backup');
    Route::get('/remote-backup/download/{filename}', [\App\Http\Controllers\SellerController::class, 'downloadBackup'])->name('seller.download_backup');
    Route::delete('/remote-backup/delete/{filename}', [\App\Http\Controllers\SellerController::class, 'destroyBackup'])->name('seller.delete_backup');

    // Coupon & Diskon Management
    Route::post('/coupons', [\App\Http\Controllers\SellerController::class, 'createCoupon'])->name('seller.coupon.create');
    Route::post('/coupons/{id}/toggle', [\App\Http\Controllers\SellerController::class, 'toggleCouponStatus'])->name('seller.coupon.toggle');
    Route::delete('/coupons/{id}', [\App\Http\Controllers\SellerController::class, 'deleteCoupon'])->name('seller.coupon.delete');
    Route::post('/coupons/validate', [\App\Http\Controllers\SellerController::class, 'validateCoupon'])->name('seller.coupon.validate');

    // Manual Verification Transactions Management
    Route::post('/transactions/{id}/approve', [\App\Http\Controllers\SellerController::class, 'approveActivation'])->name('seller.transaction.approve');
    Route::post('/transactions/{id}/reject', [\App\Http\Controllers\SellerController::class, 'rejectActivation'])->name('seller.transaction.reject');
});

/*
|--------------------------------------------------------------------------
| DYNAMIC FRONTEND SLUG (WAJIB PALING BAWAH)
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', [FrontController::class, 'handle'])
    ->where('slug', '^(?!(admin|users|user|role|permissions|permissiongroups|setting|academic|admission|blog|media|configuration|post|home|dashboard|api|siswa|guru)$)[A-Za-z0-9\-]+')
    ->name('front.handle');


Route::get('/fix-path', function () {
    // Menghapus cache bootstrap/cache/config.php dan services.php
    \Artisan::call('optimize:clear');

    // Mencoba menjalankan dump-autoload jika fungsi shell diizinkan hosting
    if (function_exists('shell_exec')) {
        shell_exec('composer dump-autoload');
        return "Cache dibersihkan dan Autoload diperbarui.";
    }

    return "Cache dibersihkan. Jika masih error, Anda harus hapus folder 'vendor' dan upload ulang folder 'vendor' yang baru di-generate dari lokal.";
});
