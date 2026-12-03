<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PostController;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ImageSlider;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Post;
use App\Models\Quotes;
use App\Models\SchoolAgenda;
use App\Models\Tag;
use App\Models\AcademicYear;
use App\Models\StudentAdmission;
use App\Models\Album;
use App\Models\Setting;
use App\Models\Extracurricular;
use App\Models\Achievement;
use App\Models\PpdbRegistrant;
use App\Models\AdmissionQuotas;
use App\Models\AdmissionPhase;
use App\Models\Faq;
use App\Models\WelcomeMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(6); // Semua post untuk halaman utama
        $quetes = Quotes::all(); // Semua quotes
        $sliders = ImageSlider::all();

        $breakingNews = Post::orderBy('created_at', 'desc')->limit(5)->get(); // 5 post terbaru

        // 👉 Ambil agenda aktif
        $agendas = SchoolAgenda::where('status', 'active')
            ->orderBy('start_date', 'asc')
            ->limit(5)
            ->get();

        // 👉 Cek Status PPDB
        $academicYear = AcademicYear::where('admission_semester', 1)->first();
        $ppdbOpen = false;
        $ppdbRegistrants = collect();
        $activePhase = null;
        $totalQuota = 0;
        
        if ($academicYear) {
            $admission = StudentAdmission::where('academic_year_id', $academicYear->id)->first();
            if ($admission && $admission->admission_status === 'open') {
                $ppdbOpen = true;
            }

            $activePhase = AdmissionPhase::where('academic_year_id', $academicYear->id)
                ->where('phase_start_date', '<=', now())
                ->where('phase_end_date', '>=', now())
                ->first();

            if (!$activePhase) {
                $activePhase = AdmissionPhase::where('academic_year_id', $academicYear->id)
                    ->orderBy('phase_end_date', 'desc')
                    ->first();
            }

            if ($activePhase) {
                $totalQuota = (int) AdmissionQuotas::where('admission_phase_id', $activePhase->id)->sum('quota');
            }
            
            // Ambil data pendaftar terbaru untuk ditampilkan dengan nama disamarkan
            if ($admission) {
                $ppdbRegistrants = PpdbRegistrant::where('student_admission_id', $admission->id)
                    ->latest()
                    ->take(6)
                    ->get()
                    ->map(function ($registrant) {
                        $nameParts = explode(' ', trim($registrant->nama_lengkap));
                        $maskedName = '';
                        foreach ($nameParts as $index => $part) {
                            if ($part === '') continue;
                            if ($index == 0) {
                                $maskedName .= $part . ' ';
                            } else {
                                $maskedName .= substr($part, 0, 1) . str_repeat('*', max(1, mb_strlen($part) - 1)) . ' ';
                            }
                        }
                        $registrant->masked_name = trim($maskedName);
                        return $registrant;
                    });
            }
        }

        // 👉 Ambil Data Galeri & Setting
        $albums = Album::latest()->take(6)->get();
        $site_setting = Setting::first(); // get site setting for youtube_link
        $extracurriculars = Extracurricular::all();
        $achievements = Achievement::latest()->take(6)->get();

        $stats = [
            'teacher_count' => \App\Models\Teacher::count(),
            'student_count' => \App\Models\Student::where('is_active', true)->count(),
            'extracurricular_count' => $extracurriculars->count(),
            'achievement_count' => Achievement::count(),
        ];

        // 👉 Ambil FAQ
        $faqs = Faq::where('is_active', true)->orderBy('position', 'asc')->orderBy('id', 'desc')->get();

        // 👉 Ambil Sambutan Kepala Madrasah
        $welcomeMessage = WelcomeMessage::first();

        return view('welcome', compact('posts', 'quetes', 'breakingNews', 'sliders', 'agendas', 'ppdbOpen', 'academicYear', 'activePhase', 'totalQuota', 'albums', 'site_setting', 'extracurriculars', 'achievements', 'stats', 'ppdbRegistrants', 'faqs', 'welcomeMessage'));
    }

    public function ppdbMonitoring()
    {
        // 1. Dapatkan Tahun Akademik Aktif untuk PPDB
        $academicYear = AcademicYear::where('admission_semester', 1)->first();
        if (!$academicYear) {
            return redirect()->route('front.index')->with('error', 'Tahun akademik pendaftaran belum diatur.');
        }

        // 2. Dapatkan Gelombang/Phase Aktif
        $activePhase = AdmissionPhase::where('academic_year_id', $academicYear->id)
            ->where('phase_start_date', '<=', now())
            ->where('phase_end_date', '>=', now())
            ->first();

        if (!$activePhase) {
            // Jika tidak ada gelombang aktif saat ini, ambil gelombang terakhir yang baru saja selesai
            $activePhase = AdmissionPhase::where('academic_year_id', $academicYear->id)
                ->orderBy('phase_end_date', 'desc')
                ->first();
        }

        if (!$activePhase) {
            return redirect()->route('front.index')->with('error', 'Gelombang pendaftaran belum tersedia.');
        }

        // 3. Ambil Kuota per Jenis Pendaftaran untuk Gelombang ini
        $quotas = AdmissionQuotas::where('admission_phase_id', $activePhase->id)
            ->with('admissionTypes')
            ->get()
            ->pluck('quota', 'admission_types_id');

        // 4. Ambil Semua Pendaftar Terverifikasi, diurutkan berdasarkan skor seleksi
        // Kita kelompokkan berdasarkan jenis pendaftaran
        $registrants = PpdbRegistrant::where('admission_phase_id', $activePhase->id)
            ->whereIn('status', [
                PpdbRegistrant::STATUS_BERKAS_LENGKAP,
                PpdbRegistrant::STATUS_DITERIMA,
                PpdbRegistrant::STATUS_DAFTAR_ULANG,
                PpdbRegistrant::STATUS_DAFTAR_ULANG_VERIFIED,
                PpdbRegistrant::STATUS_MOVED,
                PpdbRegistrant::STATUS_CADANGAN
            ])
            ->orderBy('selection_score', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();

        // OTOMATIS: Sinkronkan status ke database jika pengumuman sudah aktif
        foreach ($registrants as $reg) {
            $reg->syncStatus();
        }

        $registrantsGrouped = $registrants->groupBy('admission_type_id');

        $admissionTypes = \App\Models\AdmissionType::whereIn('id', $registrantsGrouped->keys())->get();

        return view('front.ppdb.monitoring', [
            'activePhase' => $activePhase,
            'registrants' => $registrantsGrouped,
            'quotas' => $quotas,
            'admissionTypes' => $admissionTypes
        ]);
    }

    public function berita(Request $request)
    {
        $query = Post::with(['categories', 'user'])->latest();

        $search = trim((string) $request->input('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('post_title', 'LIKE', '%' . $search . '%')
                  ->orWhere('post_content', 'LIKE', '%' . $search . '%');
            });
        }

        $category = null;
        if ($request->filled('category')) {
            $catParam = $request->input('category');
            $category = Category::where('category_slug', $catParam)
                ->orWhere('id', $catParam)
                ->first();

            if ($category) {
                $query->whereHas('categories', function ($q) use ($category) {
                    $q->where('categories.id', $category->id);
                });
            }
        }

        $posts = $query->paginate(9)->withQueryString();
        $categories = Category::withCount('posts')->orderBy('category_name')->get();

        return view('front.berita.index', compact('posts', 'categories', 'category', 'search'));
    }

    public function teachers(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $group = $request->input('group', 'all');

        $query = \App\Models\Teacher::with('user');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('position', 'LIKE', '%' . $search . '%')
                  ->orWhere('additional_duty', 'LIKE', '%' . $search . '%')
                  ->orWhere('major', 'LIKE', '%' . $search . '%');
            });
        }

        if ($group === 'struktural') {
            $query->whereNotNull('additional_duty')->where('additional_duty', '!=', '');
        } elseif ($group === 'tendik') {
            $query->where(function ($q) {
                $q->where('position', 'LIKE', '%TU%')
                  ->orWhere('position', 'LIKE', '%Tata Usaha%')
                  ->orWhere('position', 'LIKE', '%Staf%')
                  ->orWhere('position', 'LIKE', '%Operator%')
                  ->orWhere('position', 'LIKE', '%Bendahara%')
                  ->orWhere('position', 'LIKE', '%Perpustakaan%');
            });
        } elseif ($group === 'pendidik') {
            $query->where(function ($q) {
                $q->whereNull('position')
                  ->orWhere(function ($sub) {
                      $sub->where('position', 'NOT LIKE', '%TU%')
                          ->where('position', 'NOT LIKE', '%Tata Usaha%')
                          ->where('position', 'NOT LIKE', '%Staf%')
                          ->where('position', 'NOT LIKE', '%Operator%');
                  });
            });
        }

        $teachers = $query
            ->orderByRaw("CASE
                WHEN additional_duty LIKE '%Kepala Madrasah%' THEN 1
                WHEN additional_duty LIKE '%Waka%' THEN 2
                WHEN additional_duty IS NOT NULL AND additional_duty != '' THEN 3
                ELSE 4
            END")
            ->orderBy('name', 'asc')
            ->paginate(12)
            ->withQueryString();

        $summary = [
            'total' => \App\Models\Teacher::count(),
            'certified' => \App\Models\Teacher::where('certification_status', true)->count(),
            'structural' => \App\Models\Teacher::whereNotNull('additional_duty')->where('additional_duty', '!=', '')->count(),
        ];

        return view('front.teachers', compact('teachers', 'summary', 'search', 'group'));
    }

    public function gallery(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $query = Album::latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('album_title', 'LIKE', '%' . $search . '%')
                  ->orWhere('album_description', 'LIKE', '%' . $search . '%');
            });
        }

        $albums = $query->paginate(12)->withQueryString();
        $totalAlbums = Album::count();
        $site_setting = Setting::first();

        return view('front.gallery', compact('albums', 'totalAlbums', 'site_setting', 'search'));
    }

    // Method untuk detail berita
    public function show($slug)
    {
        $post = Post::where('post_slug', $slug)->firstOrFail();

        // Ambil semua ID kategori dari post saat ini
        $categoryIds = $post->categories->pluck('id');

        // Ambil post lain yang memiliki kategori sama
        $related = Post::whereHas('categories', function ($query) use ($categoryIds) {
            $query->whereIn('category_id', $categoryIds);
        })
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(5)
            ->get();

        return view('front.berita.detail', compact('post', 'related'));
    }

    // Method untuk menyimpan komentar
    public function postComment(Request $request, $postId)
    {
        // Validasi input komentar
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $post = Post::findOrFail($postId);

        // Buat komentar baru
        $comment = new Comment();
        $comment->post_id = $post->id;
        $comment->user_id = Auth::id(); // jika user login, atau bisa null untuk guest
        $comment->comment = $request->comment;
        $comment->save();

        return redirect()->back()->with('success', 'Komentar berhasil dikirim!');
    }

    public function showComments($id)
    {
        $post = Post::with(['comments'])->findOrFail($id);

        // Ambil semua komentar, terbaru di atas
        $comments = $post->comments()->orderBy('created_at', 'desc')->paginate(2);

        return view('front.berita.detail', compact('post', 'comments'));
    }

    public function achievements(Request $request)
    {
        $query = Achievement::where('status', 'approved')
            ->with(['student.classGroup', 'academicYear']);

        if ($request->filled('academic_year')) {
            $query->where('academic_year_id', $request->academic_year);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $achievements = $query->latest('date')
            ->paginate(12)
            ->withQueryString();

        $academicYears = AcademicYear::orderBy('academic_year', 'desc')->get();
        
        return view('front.achievements', compact('achievements', 'academicYears'));
    }

    public function handle($slug)
    {
        if ($slug === 'galeri' || $slug === 'albums') {
            return redirect()->route('front.gallery');
        }

        if ($slug === 'monitoring-ppdb') {
            return redirect('/ppdb/monitoring');
        }

        if ($slug === 'form-pendaftaran') {
            return redirect('/ppdb/check');
        }

        if ($slug === 'ppdb-online') {
            return redirect('/ppdb/monitoring');
        }

        $menu = Menu::where('menu_slug', $slug)->firstOrFail();

        switch ($menu->menu_type) {

            // =====================
            // HALAMAN (Page)
            // =====================
            case 'pages':
                $page = Page::where('slug', $menu->menu_url)->firstOrFail();
                return view('front.page.show', compact('page'));

                // =====================
                // KATEGORI
                // =====================
            case 'links':
                $category = Category::where('category_slug', $menu->menu_url)
                    ->firstOrFail();

                $posts = $category->posts()
                    ->latest()
                    ->paginate(10);

                // Recent Post (tidak termasuk post yang ada di halaman ini jika mau)
                $recentPosts = Post::latest()
                    ->take(4)
                    ->get();

                // Sidebar
                $recentPosts = Post::latest()->take(5)->get();
                $categories = Category::withCount('posts')->orderBy('category_name')->get();
                $tags = Tag::withCount('posts')->get();
                $search = '';

                return view('front.berita.index', compact('category', 'posts', 'recentPosts', 'categories', 'search'));

                // =====================
                // MODULE / SYSTEM
                // =====================
            case 'modules':
                if ($menu->menu_url === 'berita') {
                    return app(PostController::class)->index();
                }

                if ($menu->menu_url === 'ppdb') {
                    // return app(PpdbController::class)->index();
                }

                abort(404);

            default:
                abort(404);
        }
    }

    public function handle1($slug)
    {
        if ($slug === 'dashboard') {
            return redirect()->route('dashboard');
        }

        $menu = Menu::where('menu_slug', $slug)->firstOrFail();

        switch ($menu->menu_type) {

            case 'pages':
                $page = Page::where('slug', $slug)->firstOrFail();
                return view('front.page.show', compact('page'));

            case 'modul':
                if ($menu->menu_url === 'berita') {
                    return app(PostController::class)->index();
                }
                abort(404);

            case 'link':
                return redirect()->away($menu->menu_url);

            default:
                abort(404);
        }
    }

    public function showPpdbCheck()
    {
        return view('front.ppdb.check');
    }

    public function checkPpdbStatus(Request $request)
    {
        $request->validate([
            'registration_number' => 'required|string',
        ]);

        $registrant = PpdbRegistrant::with(['admissionPhase', 'admissionType'])
            ->where('registration_number', $request->registration_number)
            ->first();

        if (!$registrant) {
            return redirect()->back()->with('error', 'Nomor pendaftaran tidak ditemukan.');
        }

        // OTOMATIS: Sinkronkan status ke database jika pengumuman sudah aktif
        $registrant->syncStatus();

        return view('front.ppdb.result', compact('registrant'));
    }

    public function manifest()
    {
        $setting = Setting::first();
        
        $v = $setting->pwa_version ?? time();
        $manifest = [
            "name" => $setting->pwa_name ?? "Madrasah Digital MTs Bustanul Huda",
            "short_name" => $setting->pwa_short_name ?? "Madrasah",
            "description" => $setting->short_description ?? "Sistem Informasi Akademik dan PPDB",
            "start_url" => "/",
            "display" => "standalone",
            "background_color" => $setting->pwa_background_color ?? "#ffffff",
            "theme_color" => $setting->pwa_theme_color ?? "#10b981",
            "icons" => [
                [
                    "src" => "/storage/pwa/icons/icon-192x192.png?v=" . $v,
                    "sizes" => "192x192",
                    "type" => "image/png"
                ],
                [
                    "src" => "/storage/pwa/icons/icon-512x512.png?v=" . $v,
                    "sizes" => "512x512",
                    "type" => "image/png"
                ],
                [
                    "src" => "/storage/pwa/icons/icon-192x192-maskable.png?v=" . $v,
                    "sizes" => "192x192",
                    "type" => "image/png",
                    "purpose" => "maskable"
                ]
            ]
        ];

        return response()->json($manifest)
            ->header('Content-Type', 'application/manifest+json')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
