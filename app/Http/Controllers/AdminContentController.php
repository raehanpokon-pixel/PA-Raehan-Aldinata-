<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\PpdbRegistration;
use App\Models\Student;
use App\Models\TeacherProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminContentController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'students' => Student::where('status', 'Aktif')->count(),
                'teachers' => TeacherProfile::where('status', 'Aktif')->count(),
                'news' => NewsPost::where('status', 'published')->count(),
                'registrations' => PpdbRegistration::count(),
            ],
            'latestPosts' => NewsPost::latest()->take(5)->get(),
            'pendingRegistrations' => PpdbRegistration::where('status', 'Menunggu')->count(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $posts = NewsPost::query()
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%' . $request->string('q') . '%'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.berita', compact('posts'));
    }

    public function storeNews(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'min:10'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $request->file('image')?->store('news', 'public');

        NewsPost::create([
            ...collect($validated)->except('image')->all(),
            'user_id' => $request->user()->id,
            'slug' => $this->uniqueSlug($validated['title']),
            'image_path' => $imagePath,
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        return back()->with('success', 'Berita berhasil disimpan.');
    }

    public function updateNews(Request $request, NewsPost $post): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'min:10'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = collect($validated)->except('image')->all();
        $data['slug'] = $post->title === $validated['title'] ? $post->slug : $this->uniqueSlug($validated['title'], $post->id);
        $data['published_at'] = $validated['status'] === 'published' ? ($post->published_at ?? now()) : null;

        if ($request->hasFile('image')) {
            if ($post->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($post->image_path);
            }
            $data['image_path'] = $request->file('image')->store('news', 'public');
        }

        $post->update($data);

        return back()->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroyNews(NewsPost $post): RedirectResponse
    {
        if ($post->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($post->image_path);
        }
        $post->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    public function announcementsIndex(): View
    {
        return view('admin.pengumuman', [
            'announcements' => Announcement::latest('published_at')->latest()->paginate(12),
        ]);
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:5'],
            'published_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        Announcement::create([...$validated, 'user_id' => $request->user()->id]);

        return back()->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function updateAnnouncement(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:5'],
            'published_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $announcement->update($validated);

        return back()->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroyAnnouncement(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function agendasIndex(): View
    {
        return view('admin.agenda', [
            'agendas' => Agenda::orderBy('event_date')->paginate(12),
        ]);
    }

    public function storeAgenda(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        Agenda::create([...$validated, 'user_id' => $request->user()->id]);

        return back()->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function updateAgenda(Request $request, Agenda $agenda): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'location' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $agenda->update($validated);

        return back()->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroyAgenda(Agenda $agenda): RedirectResponse
    {
        $agenda->delete();

        return back()->with('success', 'Agenda berhasil dihapus.');
    }

    public function galleryIndex(): View
    {
        return view('admin.galeri', [
            'galleryItems' => GalleryItem::latest()->paginate(15),
        ]);
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(['Kegiatan', 'Fasilitas', 'Prestasi'])],
            'caption' => ['nullable', 'string', 'max:1000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        GalleryItem::create([
            ...collect($validated)->except('image')->all(),
            'user_id' => $request->user()->id,
            'image_path' => $request->file('image')->store('gallery', 'public'),
        ]);

        return back()->with('success', 'Foto berhasil ditambahkan ke galeri.');
    }

    public function destroyGallery(GalleryItem $galleryItem): RedirectResponse
    {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($galleryItem->image_path);
        $galleryItem->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $counter = 2;

        while (NewsPost::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
