<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'latestPosts' => NewsPost::where('status', 'published')->latest('published_at')->take(3)->get(),
            'latestAnnouncements' => Announcement::where('status', 'published')->latest('published_at')->take(3)->get(),
            'upcomingAgendas' => Agenda::where('status', 'published')->whereDate('event_date', '>=', today())->orderBy('event_date')->take(4)->get(),
        ]);
    }

    public function news(Request $request): View
    {
        $posts = NewsPost::where('status', 'published')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($sub) use ($request) {
                $term = $request->string('q');
                $sub->where('title', 'like', '%' . $term . '%')
                    ->orWhere('body', 'like', '%' . $term . '%')
                    ->orWhere('category', 'like', '%' . $term . '%');
            }))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('informasi.berita', compact('posts'));
    }

    public function announcements(Request $request): View
    {
        $announcements = Announcement::where('status', 'published')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($sub) use ($request) {
                $term = $request->string('q');
                $sub->where('title', 'like', '%' . $term . '%')
                    ->orWhere('body', 'like', '%' . $term . '%');
            }))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('informasi.pengumuman', compact('announcements'));
    }

    public function agendas(Request $request): View
    {
        $agendas = Agenda::where('status', 'published')
            ->when($request->filled('q'), fn ($query) => $query->where(function ($sub) use ($request) {
                $term = $request->string('q');
                $sub->where('title', 'like', '%' . $term . '%')
                    ->orWhere('location', 'like', '%' . $term . '%');
            }))
            ->when($request->filled('bulan'), fn ($query) => $query->whereMonth('event_date', $request->integer('bulan')))
            ->orderBy('event_date')
            ->paginate(12)
            ->withQueryString();

        return view('informasi.agenda', compact('agendas'));
    }

    public function gallery(Request $request): View
    {
        $galleryItems = GalleryItem::query()
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%' . $request->string('q') . '%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('informasi.galeri', compact('galleryItems'));
    }

    public function directory(Request $request): View
    {
        $teachers = TeacherProfile::where('status', 'Aktif')
            ->when($request->filled('keyword'), fn ($query) => $query->where(function ($sub) use ($request) {
                $term = $request->string('keyword');
                $sub->where('full_name', 'like', '%' . $term . '%')
                    ->orWhere('nip', 'like', '%' . $term . '%')
                    ->orWhere('position', 'like', '%' . $term . '%')
                    ->orWhere('subject', 'like', '%' . $term . '%');
            }))
            ->orderBy('position')
            ->orderBy('full_name')
            ->paginate(20)
            ->withQueryString();

        return view('informasi.direktori', compact('teachers'));
    }
}
