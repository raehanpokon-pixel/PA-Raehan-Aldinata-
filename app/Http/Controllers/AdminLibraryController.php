<?php

namespace App\Http\Controllers;

use App\Models\LibraryBook;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminLibraryController extends Controller
{
    public function index(): View
    {
        return view('admin.perpustakaan', [
            'books' => LibraryBook::latest()->paginate(15),
            'publishedCount' => LibraryBook::where('status', 'published')->count(),
            'draftCount' => LibraryBook::where('status', 'draft')->count(),
            'downloadCount' => LibraryBook::sum('downloads'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request, true);

        $coverPath = $request->file('cover')?->store('library/covers', 'public');
        $filePath = $request->file('book_file')->store('library/books', 'local');

        LibraryBook::create([
            ...collect($validated)->except(['cover', 'book_file'])->all(),
            'user_id' => $request->user()->id,
            'cover_path' => $coverPath,
            'file_path' => $filePath,
            'downloads' => 0,
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke perpustakaan digital.');
    }

    public function update(Request $request, LibraryBook $book): RedirectResponse
    {
        $validated = $this->validatedData($request, false);
        $data = collect($validated)->except(['cover', 'book_file'])->all();

        if ($request->hasFile('cover')) {
            if ($book->cover_path) {
                Storage::disk('public')->delete($book->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('library/covers', 'public');
        }

        if ($request->hasFile('book_file')) {
            Storage::disk('local')->delete($book->file_path);
            $data['file_path'] = $request->file('book_file')->store('library/books', 'local');
        }

        $book->update($data);

        return back()->with('success', 'Informasi buku berhasil diperbarui.');
    }

    public function destroy(LibraryBook $book): RedirectResponse
    {
        if ($book->cover_path) {
            Storage::disk('public')->delete($book->cover_path);
        }
        Storage::disk('local')->delete($book->file_path);
        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus dari katalog.');
    }

    private function validatedData(Request $request, bool $creating): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'author' => ['nullable', 'string', 'max:150'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'category' => ['required', Rule::in(['bse', 'fiksi', 'referensi', 'modul'])],
            'class_level' => ['nullable', Rule::in(['VII', 'VIII', 'IX', 'Umum'])],
            'pages' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'cover' => [$creating ? 'nullable' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'book_file' => [$creating ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:51200'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'is_featured' => ['nullable', 'boolean'],
        ]);
    }
}