<?php

namespace App\Http\Controllers;

use App\Models\SchoolDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolDocumentController extends Controller
{
    public function index(): View
    {
        return view('admin.dokumen', [
            'documents' => SchoolDocument::latest()->paginate(15),
            'publishedCount' => SchoolDocument::where('status', 'published')->count(),
            'downloadCount' => SchoolDocument::sum('downloads'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'alpha_dash', 'max:100', 'unique:school_documents,slug'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:51200'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $path = $request->file('file')->store('school-documents', 'local');

        SchoolDocument::create([
            ...collect($validated)->except('file')->all(),
            'user_id' => $request->user()->id,
            'file_path' => $path,
            'downloads' => 0,
        ]);

        return back()->with('success', 'Dokumen sekolah berhasil disimpan.');
    }

    public function update(Request $request, SchoolDocument $document): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'alpha_dash', 'max:100', Rule::unique('school_documents', 'slug')->ignore($document->id)],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $data = collect($validated)->except('file')->all();

        if ($request->hasFile('file')) {
            $newPath = $request->file('file')->store('school-documents', 'local');
            Storage::disk('local')->delete($document->file_path);
            $data['file_path'] = $newPath;
        }

        $document->update($data);

        return back()->with('success', 'Dokumen sekolah berhasil diperbarui.');
    }

    public function destroy(SchoolDocument $document): RedirectResponse
    {
        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Dokumen sekolah berhasil dihapus.');
    }

    public function download(string $slug)
    {
        $document = SchoolDocument::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        $document->increment('downloads');

        return Storage::disk('local')->download(
            $document->file_path,
            Str::slug($document->title) . '.pdf',
            ['Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff']
        );
    }
}