<?php

namespace App\Http\Controllers;

use App\Models\LibraryBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicLibraryController extends Controller
{
    public function index(Request $request): View
    {
        $books = LibraryBook::query()
            ->where('status', 'published')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q');
                $query->where(function ($search) use ($term) {
                    $search->where('title', 'like', '%' . $term . '%')
                        ->orWhere('author', 'like', '%' . $term . '%')
                        ->orWhere('isbn', 'like', '%' . $term . '%')
                        ->orWhere('description', 'like', '%' . $term . '%');
                });
            })
            ->when($request->filled('kategori'), fn ($query) => $query->where('category', $request->string('kategori')))
            ->when($request->filled('kelas'), fn ($query) => $query->where('class_level', $request->string('kelas')))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $featuredBook = LibraryBook::where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->first();

        return view('informasi.perpustakaan', [
            'books' => $books,
            'featuredBook' => $featuredBook,
            'bookCount' => LibraryBook::where('status', 'published')->count(),
            'downloadCount' => LibraryBook::where('status', 'published')->sum('downloads'),
        ]);
    }

    public function read(LibraryBook $book)
    {
        abort_unless($book->status === 'published', 404);
        abort_unless(Storage::disk('local')->exists($book->file_path), 404);

        $book->increment('downloads');

        $filename = Str::slug($book->title) . '.pdf';

        return response()->file(
            Storage::disk('local')->path($book->file_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function download(LibraryBook $book)
    {
        abort_unless($book->status === 'published', 404);
        abort_unless(Storage::disk('local')->exists($book->file_path), 404);

        $book->increment('downloads');

        return Storage::disk('local')->download(
            $book->file_path,
            Str::slug($book->title) . '.pdf',
            ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff']
        );
    }
}