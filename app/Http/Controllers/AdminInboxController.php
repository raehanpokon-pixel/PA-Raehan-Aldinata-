<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\ExtracurricularRegistration;
use App\Models\StudentSuggestion;
use App\Models\TahfizRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminInboxController extends Controller
{
    public function index(): View
    {
        return view('admin.masukan', [
            'messages' => ContactMessage::latest()->take(50)->get(),
            'extracurriculars' => ExtracurricularRegistration::latest()->take(50)->get(),
            'suggestions' => StudentSuggestion::latest()->take(50)->get(),
            'tahfizRegistrations' => TahfizRegistration::latest()->take(50)->get(),
        ]);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $allowed = [
            'pesan' => [ContactMessage::class, ['Baru', 'Diproses', 'Selesai']],
            'ekstrakurikuler' => [ExtracurricularRegistration::class, ['Menunggu', 'Diterima', 'Ditolak']],
            'aspirasi' => [StudentSuggestion::class, ['Baru', 'Diproses', 'Selesai']],
            'tahfiz' => [TahfizRegistration::class, ['Menunggu', 'Diterima', 'Ditolak']],
        ];

        abort_unless(isset($allowed[$type]), 404);
        [$model, $statuses] = $allowed[$type];
        $validated = $request->validate([
            'status' => ['required', Rule::in($statuses)],
        ]);

        $record = $model::findOrFail($id);
        $record->update(['status' => $validated['status']]);

        return back()->with('success', 'Status kiriman berhasil diperbarui.');
    }
}