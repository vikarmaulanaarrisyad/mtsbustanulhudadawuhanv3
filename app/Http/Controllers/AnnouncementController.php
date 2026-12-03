<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AnnouncementRead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{
    public function index()
    {
        return $this->adminIndex();
    }

    public function teacherIndex()
    {
        $announcements = Announcement::where('is_active', true)
            ->whereIn('type', ['Umum', 'Guru'])
            ->latest()
            ->get();

        return view('admin.announcement.teacher_index', compact('announcements'));
    }

    public function show($id)
    {
        $announcement = Announcement::with('user:id,name')
            ->withCount('reads')
            ->findOrFail($id);

        if (request()->ajax()) {
            return response()->json(['data' => $announcement]);
        }

        // Mark as read only when viewed directly
        AnnouncementRead::firstOrCreate([
            'announcement_id' => $announcement->id,
            'user_id' => Auth::id(),
        ]);

        return view('admin.announcement.show', compact('announcement'));
    }

    // Admin Page
    public function adminIndex()
    {
        $stats = $this->getSummaryStats();

        return view('admin.announcement.admin_index', compact('stats'));
    }

    /**
     * High-performance Server-Side DataTables endpoint for thousands of announcements.
     */
    public function data(Request $request)
    {
        $query = Announcement::query()
            ->select([
                'announcements.id',
                'announcements.title',
                'announcements.type',
                'announcements.is_active',
                'announcements.user_id',
                'announcements.created_at',
                DB::raw('LEFT(announcements.content, 160) as content_excerpt'),
            ])
            ->with(['user:id,name'])
            ->withCount('reads');

        if ($request->filled('type')) {
            $query->where('announcements.type', $request->input('type'));
        }

        if ($request->filled('is_active') && $request->input('is_active') !== '') {
            $query->where('announcements.is_active', (bool) ((int) $request->input('is_active')));
        }

        $query->orderByDesc('announcements.created_at')
              ->orderByDesc('announcements.id');

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->filterColumn('title', function ($q, $keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('announcements.title', 'LIKE', "%{$keyword}%")
                        ->orWhere('announcements.content', 'LIKE', "%{$keyword}%")
                        ->orWhere('announcements.type', 'LIKE', "%{$keyword}%");
                });
            })
            ->editColumn('title', function ($q) {
                $excerpt = Str::limit(trim(strip_tags((string) ($q->content_excerpt ?? ''))), 95);
                $author = $q->user->name ?? 'Admin';
                return '<div class="font-weight-bold text-dark mb-1" style="font-size: 0.93rem;">' . e($q->title) . '</div>'
                    . ($excerpt !== '' ? '<div class="text-muted small mb-1" style="line-height: 1.45;">' . e($excerpt) . '</div>' : '')
                    . '<small class="text-muted"><i class="fas fa-user-edit mr-1" style="color: var(--adm-primary);"></i>' . e($author) . '</small>';
            })
            ->editColumn('type', function ($q) {
                $icon = 'fa-globe';
                $style = 'background: #e0f2fe; color: #0369a1;';
                if ($q->type === 'Guru') {
                    $icon = 'fa-chalkboard-teacher';
                    $style = 'background: #fef3c7; color: #92400e;';
                } elseif ($q->type === 'Siswa') {
                    $icon = 'fa-user-graduate';
                    $style = 'background: #e6f4f1; color: #0b6e5e;';
                }
                return '<span class="badge badge-pill px-3 py-1 font-weight-bold" style="' . $style . ' font-size: 0.76rem;">'
                    . '<i class="fas ' . $icon . ' mr-1"></i> ' . e($q->type) . '</span>';
            })
            ->editColumn('is_active', function ($q) {
                if ($q->is_active) {
                    return '<span class="badge badge-pill px-3 py-1 font-weight-bold" style="background: #dcfce7; color: #166534; font-size: 0.76rem;">'
                        . '<i class="fas fa-check-circle mr-1"></i> Aktif</span>';
                }
                return '<span class="badge badge-pill px-3 py-1 font-weight-bold" style="background: #f1f5f9; color: #475569; font-size: 0.76rem;">'
                    . '<i class="fas fa-pause-circle mr-1"></i> Draf</span>';
            })
            ->addColumn('reads_badge', function ($q) {
                $count = (int) ($q->reads_count ?? 0);
                return '<span class="badge badge-light border px-2 py-1 font-weight-bold text-dark">'
                    . '<i class="far fa-eye mr-1 text-muted"></i> ' . number_format($count) . '</span>';
            })
            ->editColumn('created_at', function ($q) {
                if (!$q->created_at) {
                    return '<span class="text-muted">-</span>';
                }
                return '<div class="font-weight-semibold text-dark small">' . e($q->created_at->translatedFormat('d M Y')) . '</div>'
                    . '<small class="text-muted">' . e($q->created_at->format('H:i')) . ' WIB</small>';
            })
            ->addColumn('action', function ($q) {
                $url = url('admin/announcements/' . $q->id);
                return '<div class="d-inline-flex align-items-center" style="gap: 5px;">'
                    . '<button type="button" onclick="previewItem(`' . $url . '`)" class="btn btn-xs btn-light border rounded-lg px-2 py-1 text-secondary" title="Pratinjau"><i class="fas fa-eye"></i></button>'
                    . '<button type="button" onclick="editForm(`' . $url . '`)" class="btn btn-xs btn-outline-success rounded-lg px-2 py-1" title="Edit"><i class="fas fa-pencil-alt"></i></button>'
                    . '<button type="button" onclick="deleteData(`' . $url . '`)" class="btn btn-xs btn-outline-danger rounded-lg px-2 py-1" title="Hapus"><i class="fas fa-trash-alt"></i></button>'
                    . '</div>';
            })
            ->rawColumns(['title', 'type', 'is_active', 'reads_badge', 'created_at', 'action'])
            ->with('stats', $this->getSummaryStats())
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:Umum,Guru,Siswa',
            'is_active' => 'nullable|boolean',
        ]);

        Announcement::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . random_int(100, 999),
            'content' => $validated['content'],
            'type' => $validated['type'],
            'is_active' => (bool) ($request->input('is_active', 1)),
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Pengumuman berhasil diterbitkan.',
            'stats' => $this->getSummaryStats(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:Umum,Guru,Siswa',
            'is_active' => 'nullable|boolean',
        ]);

        $announcement = Announcement::findOrFail($id);
        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'type' => $validated['type'],
            'is_active' => (bool) ($request->input('is_active', 1)),
        ]);

        return response()->json([
            'message' => 'Pengumuman berhasil diperbarui.',
            'stats' => $this->getSummaryStats(),
        ]);
    }

    public function destroy($id)
    {
        Announcement::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Pengumuman berhasil dihapus.',
            'stats' => $this->getSummaryStats(),
        ]);
    }

    private function getSummaryStats(): array
    {
        $counts = Announcement::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count,
            SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as draft_count
        ")->first();

        return [
            'total' => (int) ($counts->total ?? 0),
            'active' => (int) ($counts->active_count ?? 0),
            'draft' => (int) ($counts->draft_count ?? 0),
            'reads' => (int) AnnouncementRead::count(),
        ];
    }
}
